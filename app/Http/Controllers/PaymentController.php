<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use Midtrans\Config;
use Midtrans\Notification;

class PaymentController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.serverKey');
        Config::$isProduction = config('midtrans.isProduction');
        Config::$isSanitized = config('midtrans.isSanitized');
        Config::$is3ds = config('midtrans.is3ds');
    }

    public function notification(Request $request)
    {
        Log::info('WEBHOOK MASUK');
        Log::info('===== MIDTRANS CALLBACK TERIMA =====', $request->all());

        try {
            $notification = new Notification();

            $order = Order::with(['items.varianProduk'])
                ->where('order_code', $notification->order_id)
                ->first();

            if (!$order) {
                Log::warning('Midtrans Webhook: Order tidak ditemukan - ' . $notification->order_id);
                return response()->json(['message' => 'Order tidak ditemukan.'], 404);
            }

            // Validasi Keamanan: Signature Key Validation
            $signatureKey = hash('sha512', $notification->order_id . $notification->status_code . $notification->gross_amount . config('midtrans.serverKey'));
            if ($signatureKey !== $notification->signature_key) {
                Log::warning('Midtrans Webhook: Invalid Signature Key untuk Order - ' . $notification->order_id);
                return response()->json(['message' => 'Invalid signature'], 403);
            }

            // IDEMPOTENCY CHECK: Cegah proses ganda
            if (in_array($order->payment_status, ['paid', 'settled', 'success'])) {
                Log::info('Midtrans Webhook: Order sudah berstatus paid sebelumnya - ' . $order->order_code);
                return response()->json(['message' => 'Order sudah diproses sebelumnya.'], 200);
            }

            DB::transaction(function () use ($order, $notification) {
                $order->transaction_id = $notification->transaction_id;
                $order->payment_type = $notification->payment_type;
                $order->fraud_status = $notification->fraud_status;
                $order->transaction_time = $notification->transaction_time;
                $order->settlement_time = $notification->settlement_time ?? null;

                $transactionStatus = $notification->transaction_status;
                $fraudStatus = $notification->fraud_status;

                $isPaid = false;

                if ($transactionStatus == 'capture') {
                    if ($fraudStatus == 'accept') {
                        $isPaid = true;
                    }
                } else if ($transactionStatus == 'settlement') {
                    $isPaid = true;
                } else if (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
                    $order->payment_status = 'failed';
                    $order->status = 'cancelled';
                } else if ($transactionStatus == 'pending') {
                    $order->payment_status = 'pending';
                }

                // Jika status lunas (Satu kali eksekusi berkat pengecekan Idempotency di atas)
                if ($isPaid) {
                    $order->payment_status = 'paid';
                    $order->status = 'processing';

                    // 1. Kurangi Stok
                    foreach ($order->items as $item) {
                        if ($item->varianProduk) {
                            $item->varianProduk->decrement('stok', $item->qty);
                        }
                    }

                    // Catatan: Penghapusan cart dipindah ke method finish() agar bisa membaca session_id

                    Log::info('Midtrans Webhook: Pembayaran sukses, stok dikurangi - ' . $order->order_code);
                }

                $order->save();
            });

            return response()->json(['message' => 'Notifikasi berhasil diproses.']);

        } catch (\Exception $e) {
            Log::error('Midtrans Webhook Error: ' . $e->getMessage());
            return response()->json(['message' => 'Internal Server Error'], 500);
        }
    }

    public function finish(Request $request)
    {
        if (!$request->filled('order_id')) {
            return redirect()->route('orders.index')->with('error', 'Pesanan tidak valid.');
        }

        // Tambahkan relasi items.varianProduk untuk persiapan mengurangi stok
        $order = Order::with(['items.varianProduk'])->where('order_code', $request->order_id)->first();

        if (!$order) {
            return redirect()->route('orders.index')->with('error', 'Pesanan tidak ditemukan.');
        }

        // 1. CEK DATABASE (Jika webhook sudah berhasil duluan)
        if ($order->payment_status === 'paid') {
            DB::table('carts')->where('session_id', session()->getId())->delete();
            return redirect()->route('orders.show', $order)
                ->with('success', 'Pembayaran berhasil. Pesanan Anda sedang diproses.');
        }

        // 2. JIKA DATABASE MASIH PENDING, KITA JEMPUT BOLA (Hit API Midtrans)
        try {
            $response = \Illuminate\Support\Facades\Http::withBasicAuth(config('midtrans.serverKey'), '')
                ->get('https://api.sandbox.midtrans.com/v2/' . $request->order_id . '/status');

            if ($response->successful()) {
                $midtrans = $response->json();
                
                // ======== DEBUGGING ========
                // Jika ingin melihat respon Midtrans, hilangkan tanda // di bawah ini.
                // Jika sudah normal, biarkan diberi tanda // agar user tidak melihat layar hitam.
                // dd('Respon API Cadangan Midtrans:', $midtrans);
                // ===========================

                $transactionStatus = $midtrans['transaction_status'] ?? '';
                $fraudStatus = $midtrans['fraud_status'] ?? '';

                $isPaid = false;

                if ($transactionStatus == 'capture') {
                    if ($fraudStatus == 'accept') {
                        $isPaid = true;
                    }
                } else if ($transactionStatus == 'settlement') {
                    $isPaid = true;
                }

                // Jika dari API statusnya BENAR-BENAR LUNAS, update database sekarang juga
                if ($isPaid) {
                    DB::transaction(function () use ($order, $midtrans) {
                        $order->payment_status = 'paid';
                        $order->status = 'processing';
                        
                        $order->transaction_id = $midtrans['transaction_id'] ?? null;
                        $order->payment_type = $midtrans['payment_type'] ?? null;
                        $order->transaction_time = $midtrans['transaction_time'] ?? null;
                        $order->settlement_time = $midtrans['settlement_time'] ?? null;

                        // Kurangi Stok
                        foreach ($order->items as $item) {

                            Log::info('ORDER ITEM', [
                                'order_item_id' => $item->id,
                                'varian_produk_id' => $item->varian_produk_id,
                                'qty' => $item->qty,
                            ]);

                            $varian = $item->varianProduk;

                            if (!$varian) {
                                Log::error('VARIAN TIDAK DITEMUKAN');
                                continue;
                            }

                            Log::info('STOK SEBELUM', [
                                'stok' => $varian->stok,
                            ]);

                            $varian->stok = $varian->stok - $item->qty;
                            $varian->save();

                            $varian->refresh();

                            Log::info('STOK SESUDAH', [
                                'stok' => $varian->stok,
                            ]);
                        }

                        $order->save();
                    });

                    // Hapus cart
                    DB::table('carts')->where('session_id', session()->getId())->delete();

                    Log::info('Midtrans API Pull: Pembayaran sukses ditarik manual - ' . $order->order_code);

                    return redirect()->route('orders.show', $order)
                        ->with('success', 'Pembayaran berhasil. Pesanan Anda sedang diproses.');
                }
            }
        } catch (\Exception $e) {
            Log::error('Midtrans API Check Error: ' . $e->getMessage());
        }

        // 3. RETURN WARNING (Hanya dieksekusi jika proses di atas gagal atau status belum settlement)
        return redirect()->route('orders.show', $order)
            ->with('warning', 'Pembayaran Anda sedang kami verifikasi atau masih menunggu pelunasan.');
    }
    public function unfinish(Request $request)
    {
        if ($request->filled('order_id')) {
            $order = Order::where('order_code', $request->order_id)->first();
            if ($order) {
                return redirect()->route('orders.show', $order)
                    ->with('warning', 'Pembayaran belum diselesaikan. Silakan lanjutkan pembayaran.');
            }
        }
        return redirect()->route('orders.index')->with('warning', 'Pembayaran belum diselesaikan.');
    }

    public function error(Request $request)
    {
        if ($request->filled('order_id')) {
            $order = Order::where('order_code', $request->order_id)->first();
            if ($order) {
                return redirect()->route('orders.show', $order)
                    ->with('error', 'Transaksi pembayaran Anda ditolak atau gagal.');
            }
        }
        return redirect()->route('orders.index')->with('error', 'Pembayaran gagal.');
    }
}