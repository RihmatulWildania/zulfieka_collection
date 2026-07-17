<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    public static function init()
    {
        Config::$serverKey = config('midtrans.serverKey');
        Config::$clientKey = config('midtrans.clientKey');
        Config::$isProduction = config('midtrans.isProduction');
        Config::$isSanitized = config('midtrans.isSanitized');
        Config::$is3ds = config('midtrans.is3ds');
    }

    public static function createTransaction($order)
    {
        self::init();

        $items = [];

        foreach ($order->items as $item) {

            $items[] = [

                'id' => 'VARIAN-' . $item->varian_produk_id,
                'price' => (int) $item->harga,
                'quantity' => (int) $item->qty,
                'name' => $item->nama_produk,

            ];

        }

        if ($order->ongkir > 0) {

            $items[] = [

                'id' => 'ONGKIR',
                'price' => (int) $order->ongkir,
                'quantity' => 1,
                'name' => 'Ongkos Kirim',

            ];

        }

        $params = [

            'transaction_details' => [

                'order_id' => $order->order_code,
                'gross_amount' => (int) $order->total,

            ],

            'customer_details' => [

                'first_name' => $order->nama_pembeli,
                'last_name' => '',
                'email' => $order->email,
                'phone' => $order->phone,

            ],

            'item_details' => $items,

            'enabled_payments' => [

                'gopay',
                'bank_transfer',
                'qris',
                'credit_card',

            ],

            'custom_expiry' => [

                'expiry_duration' => 24,
                'unit' => 'hour',

            ],

            'callbacks' => [

                'finish'   => route('payment.finish'),

                'error'    => route('payment.error'),

                'unfinish' => route('payment.unfinish'),

            ],

        ];

        try {

            $snapToken = Snap::getSnapToken($params);

            return $snapToken;

        } catch (\Exception $e) {

            throw new \Exception(
                'Midtrans Error: ' . $e->getMessage()
            );

        }
    }
}