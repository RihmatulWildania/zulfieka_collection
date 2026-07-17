<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\VarianProduk;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\Order;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // INVENTORI

        $totalProduk = Produk::count();

        $totalStok = VarianProduk::sum('stok');

        $totalMasukHariIni = BarangMasuk::whereDate(
            'created_at',
            Carbon::today()
        )->sum('jumlah');

        $totalKeluarHariIni = BarangKeluar::whereDate(
            'created_at',
            Carbon::today()
        )->sum('jumlah');

        $stokHabis = VarianProduk::where(
            'stok',
            0
        )->count();

        $stokMenipis = VarianProduk::where(
            'stok',
            '<=',
            5
        )->count();

        $produkMenipis = VarianProduk::with('produk')
            ->where('stok', '<=', 5)
            ->orderBy('stok')
            ->get();

        $nilaiInventori = 0;

        $varians = VarianProduk::with('produk')->get();

        foreach ($varians as $varian) {

            if ($varian->produk) {

                $nilaiInventori +=
                    $varian->stok *
                    $varian->produk->harga;

            }
        }

        // ORDER

        $totalPesanan = Order::count();

        $pendingOrder = Order::where(
            'status',
            'pending'
        )->count();

        $pesananHariIni = Order::whereDate(
            'created_at',
            today()
        )->count();

        $totalOmzet = Order::where(
            'status',
            'completed'
        )->sum('total');

        $latestOrders = Order::latest()
            ->take(5)
            ->get();

        return view(
            'admin.dashboard',
            compact(
                'totalProduk',
                'totalStok',
                'totalMasukHariIni',
                'totalKeluarHariIni',
                'stokHabis',
                'stokMenipis',
                'produkMenipis',
                'nilaiInventori',

                'totalPesanan',
                'pendingOrder',
                'pesananHariIni',
                'totalOmzet',
                'latestOrders'
            )
        );
    }
}