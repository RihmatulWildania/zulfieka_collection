<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\MidtransService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\UserAddress;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;
class OrderController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | CHECKOUT
    |--------------------------------------------------------------------------
    */

    public function checkout()
    {
        $cart = Cart::with('varianProduk.produk')
            ->where('session_id', session()->getId())
            ->get();

        if ($cart->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $defaultAddress = UserAddress::where('user_id', Auth::id())
            ->where('is_default', true)
            ->first();

        $addresses = UserAddress::where('user_id', Auth::id())
            ->get();

        return view('user.checkout', compact(
            'cart',
            'defaultAddress',
            'addresses'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pembeli' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'required|string|max:20',
            'alamat' => 'required|string',
            'kurir' => 'nullable|string|max:50',
            'layanan_kurir' => 'nullable|string|max:100',
        ]);

        $cart = Cart::with([
                'varianProduk.produk'
            ])
            ->where('session_id', session()->getId()) // KEMBALIKAN KE SINI
            ->get();

        if ($cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        DB::beginTransaction();

        try {
            $subtotal = 0;

            foreach ($cart as $item) {
                $varian = $item->varianProduk;

                if (!$varian) throw new \Exception('Varian produk tidak ditemukan.');
                if (!$varian->produk) throw new \Exception('Produk tidak ditemukan.');
                if ($item->qty > $varian->stok) {
                    throw new \Exception('Stok produk ' . $varian->produk->nama_produk . ' tidak mencukupi.');
                }

                $subtotal += $item->qty * $varian->produk->harga;
            }

            $ongkir = 0;
            $total = $subtotal + $ongkir;

            $orderCode = 'ORD-' . now()->format('YmdHis') . '-' . strtoupper(substr(uniqid(), -4));

            $address = UserAddress::where('user_id', Auth::id())
                ->findOrFail($request->address_id);

            $order = Order::create([
                'user_id' => Auth::id(),

                'order_code' => $orderCode,

                'nama_pembeli' => $address->nama_penerima,

                'email' => Auth::user()->email,

                'phone' => $address->phone,

                'alamat' => $address->alamat,
                'kurir' => $request->kurir,
                'layanan_kurir' => $request->layanan_kurir,
                'subtotal' => $subtotal,
                'ongkir' => $ongkir,
                'total' => $total,
                'payment_status' => 'pending',
                'status' => 'pending',
            ]);

            foreach ($cart as $item) {
                $varian = $item->varianProduk;
                OrderItem::create([
                    'order_id' => $order->id,
                    'varian_produk_id' => $varian->id,
                    'nama_produk' => $varian->produk->nama_produk,
                    'sku' => $varian->sku,
                    'ukuran' => $varian->ukuran,
                    'warna' => $varian->warna,
                    'qty' => $item->qty,
                    'harga' => $varian->produk->harga,
                    'subtotal' => $item->qty * $varian->produk->harga,
                ]);
            }

            $order->load('items');
            $snapToken = \App\Services\MidtransService::createTransaction($order);

            $order->update(['snap_token' => $snapToken]);

            DB::commit();

            return redirect()->route('payment.show', $order->id);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

        /*
    |--------------------------------------------------------------------------
    | HALAMAN PEMBAYARAN
    |--------------------------------------------------------------------------
    */

    public function payment(Order $order)
    {
        abort_if(
            $order->user_id !== Auth::id(),
            403
        );

        return view(
            'user.payment',
            compact('order')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DAFTAR PESANAN
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        if (Auth::user()->role === 'admin') {

        $query = Order::with('user');

        // Search
        if ($request->filled('search')) {

            $query->where(function ($q) use ($request) {

                $q->where('order_code', 'like', '%' . $request->search . '%')
                ->orWhere('nama_pembeli', 'like', '%' . $request->search . '%')
                ->orWhere('phone', 'like', '%' . $request->search . '%');

            });

        }

        // Filter Status Order
        if ($request->filled('status')) {

            $query->where('status', $request->status);

        }

        // Filter Pembayaran
        if ($request->filled('payment')) {

            $query->where('payment_status', $request->payment);

        }

        $orders = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.orders.index',
            compact('orders')
        );
    }

        $query = Order::with('items')
            ->where('user_id', Auth::id());

        if ($request->filled('status')) {

            switch ($request->status) {

                case 'belum-bayar':
                    $query->where('payment_status', 'pending');
                    break;

                case 'diproses':
                    $query->where('status', 'processing');
                    break;

                case 'dikirim':
                    $query->where('status', 'shipped');
                    break;

                case 'selesai':
                    $query->where('status', 'completed');
                    break;

                case 'dibatalkan':
                    $query->where('status', 'cancelled');
                    break;
            }
        }

        $orders = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->filled('periode')) {

        switch ($request->periode) {

            case 'today':
                $query->whereDate('created_at', today());
                break;

            case 'week':
                $query->whereBetween('created_at', [
                    now()->startOfWeek(),
                    now()->endOfWeek()
                ]);
                break;

            case 'month':
                $query->whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year);
                break;

            case 'year':
                $query->whereYear('created_at', now()->year);
                break;
        }

    }

        return view(
            'user.orders.index',
            compact('orders')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL PESANAN
    |--------------------------------------------------------------------------
    */

    public function show(Order $order)
    {
        if (Auth::user()->role === 'admin') {

            $order->load([
                'user',
                'items.varianProduk.produk'
            ]);

            return view(
                'admin.orders.show',
                compact('order')
            );

        }

        abort_if(
            $order->user_id !== Auth::id(),
            403
        );

        $order->load([
            'user',
            'items.varianProduk.produk'
        ]);

        return view(
            'user.orders.show',
            compact('order')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE STATUS PESANAN
    |--------------------------------------------------------------------------
    */

    public function updateStatus(
        Request $request,
        Order $order
    )
    {
        $request->validate([

            'status' =>
                'required|in:pending,processing,shipped,completed',

        ]);

        $order->update([

            'status' => $request->status,

        ]);

        return back()->with(
            'success',
            'Status pesanan berhasil diperbarui.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE NOMOR RESI
    |--------------------------------------------------------------------------
    */

    public function updateResi(
        Request $request,
        Order $order
    )
    {
        $request->validate([

            'nomor_resi' =>
                'required|string|max:255',

        ]);

        $order->update([

            'nomor_resi' => $request->nomor_resi,

        ]);

        return back()->with(
            'success',
            'Nomor resi berhasil diperbarui.'
        );
    }

        /*
    |--------------------------------------------------------------------------
    | INVOICE PDF
    |--------------------------------------------------------------------------
    */

    public function invoice(Order $order)
    {
        $order->load([
            'user',
            'items.varianProduk.produk',
        ]);

        $pdf = Pdf::loadView(
            'admin.invoice_pdf',
            compact('order')
        );

        return $pdf->download(
            'invoice-' .
            $order->order_code .
            '.pdf'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CETAK STRUK USER
    |--------------------------------------------------------------------------
    */

    public function printStruk(Order $order)
    {
        abort_if(
            $order->user_id !== Auth::id()
                && Auth::user()->role !== 'admin',
            403
        );

        $order->load([
            'user',
            'items.varianProduk.produk',
        ]);

        return view(
            'user.print',
            compact('order')
        );
    }

    public function export(Request $request)
    {
        $query = Order::query();

        // Search
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('order_code', 'like', '%' . $request->search . '%')
                ->orWhere('nama_pembeli', 'like', '%' . $request->search . '%')
                ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }

        // Filter Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter Pembayaran
        if ($request->filled('payment')) {
            $query->where('payment_status', $request->payment);
        }

        $orders = $query->latest()->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle('Daftar Pesanan');

        // Header
        $sheet->setCellValue('A1', 'No');
        $sheet->setCellValue('B1', 'Kode Order');
        $sheet->setCellValue('C1', 'Nama Pembeli');
        $sheet->setCellValue('D1', 'Telepon');
        $sheet->setCellValue('E1', 'Total');
        $sheet->setCellValue('F1', 'Pembayaran');
        $sheet->setCellValue('G1', 'Status');
        $sheet->setCellValue('H1', 'Tanggal');

        $row = 2;
        $no = 1;

        foreach ($orders as $order) {

            $sheet->setCellValue('A'.$row, $no++);
            $sheet->setCellValue('B'.$row, $order->order_code);
            $sheet->setCellValue('C'.$row, $order->nama_pembeli);
            $sheet->setCellValue('D'.$row, $order->phone);
            $sheet->setCellValue('E'.$row, $order->total);
            $sheet->setCellValue('F'.$row, ucfirst($order->payment_status));
            $sheet->setCellValue('G'.$row, ucfirst($order->status));
            $sheet->setCellValue('H'.$row, $order->created_at->format('d-m-Y'));

            $row++;
        }

        foreach (range('A','H') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);

        return new StreamedResponse(function () use ($writer) {
            $writer->save('php://output');
        }, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="Laporan_Pesanan.xlsx"',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}