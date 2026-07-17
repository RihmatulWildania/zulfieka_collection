<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Order extends Model
{
    protected $fillable = 
    [
        'user_id',
        'order_code',
        'nama_pembeli',
        'email',
        'phone',
        'alamat',

        'subtotal',
        'ongkir',
        'total',

        'kurir',
        'layanan_kurir',

        'payment_status',
        'status',

        'midtrans_order_id',

        'snap_token',
        'snap_redirect_url',
        'transaction_id',
        'payment_type',
        'fraud_status',
        'transaction_time',
        'settlement_time',

        'nomor_resi'

    ];

    public function items()
    {
        return $this->hasMany(
            OrderItem::class
        );
    }

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }
}