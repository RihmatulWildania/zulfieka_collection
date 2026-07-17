<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\VarianProduk;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | CART
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $sessionId = session()->getId();

        $cart = Cart::with([
                'varianProduk.produk',
            ])
            ->where('session_id', $sessionId)
            ->get();

        return view(
            'user.cart',
            compact('cart')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ADD TO CART
    |--------------------------------------------------------------------------
    */

    public function add(Request $request)
    {
        $request->validate([
            'varian_produk_id' => 'required|exists:varian_produks,id',
            'qty' => 'required|integer|min:1',
        ]);

        $sessionId = session()->getId();

        $varian = VarianProduk::findOrFail(
            $request->varian_produk_id
        );

        if ($request->qty > $varian->stok) {

            return back()->with(
                'error',
                'Stok tidak mencukupi.'
            );

        }

        $cart = Cart::where(
                'session_id',
                $sessionId
            )
            ->where(
                'varian_produk_id',
                $request->varian_produk_id
            )
            ->first();

        if ($cart) {

            $totalQty = $cart->qty + $request->qty;

            if ($totalQty > $varian->stok) {

                return back()->with(
                    'error',
                    'Jumlah produk melebihi stok tersedia.'
                );

            }

            $cart->increment(
                'qty',
                $request->qty
            );

        } else {

            Cart::create([
                'session_id' => $sessionId,
                'varian_produk_id' => $request->varian_produk_id,
                'qty' => $request->qty,
            ]);

        }

        return redirect()
            ->route('cart.index')
            ->with(
                'success',
                'Produk berhasil ditambahkan ke keranjang.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | REMOVE CART
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $sessionId = session()->getId();

        $cart = Cart::where(
                'session_id',
                $sessionId
            )
            ->findOrFail($id);

        $cart->delete();

        return redirect()
            ->route('cart.index')
            ->with(
                'success',
                'Produk berhasil dihapus dari keranjang.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | INCREASE QTY
    |--------------------------------------------------------------------------
    */

    public function increase($id)
    {
        $sessionId = session()->getId();

        $cart = Cart::with([
                'varianProduk',
            ])
            ->where(
                'session_id',
                $sessionId
            )
            ->findOrFail($id);

        if (!$cart->varianProduk) {

            return back()->with(
                'error',
                'Varian produk tidak ditemukan.'
            );

        }

        if ($cart->qty >= $cart->varianProduk->stok) {

            return back()->with(
                'error',
                'Jumlah produk melebihi stok tersedia.'
            );

        }

        $cart->increment(
            'qty',
            1
        );

        return back();
    }

    /*
    |--------------------------------------------------------------------------
    | DECREASE QTY
    |--------------------------------------------------------------------------
    */

    public function decrease($id)
    {
        $sessionId = session()->getId();

        $cart = Cart::where(
                'session_id',
                $sessionId
            )
            ->findOrFail($id);

        if ($cart->qty > 1) {

            $cart->decrement(
                'qty',
                1
            );

        }

        return back();
    }
}