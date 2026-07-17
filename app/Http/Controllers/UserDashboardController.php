<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\UserAddress;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return view('user.dashboard', [

            'totalOrder' => Order::where('user_id',$user->id)->count(),

            'pendingPayment' => Order::where('user_id',$user->id)
                ->where('payment_status','pending')
                ->count(),

            'shipping' => Order::where('user_id',$user->id)
                ->where('status','shipped')
                ->count(),

            'addressCount' => UserAddress::where('user_id',$user->id)
                ->count(),

            'latestOrders' => Order::where('user_id',$user->id)
                ->latest()
                ->take(3)
                ->get(),

            'defaultAddress' => UserAddress::where('user_id',$user->id)
                ->where('is_default',true)
                ->first(),

        ]);
    }
}