<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserAddress;

class UserAddressController extends Controller
{
    public function index()
    {
        $addresses = auth()->user()
            ->addresses()
            ->latest()
            ->get();

        return view(
            'user.address.index',
            compact('addresses')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'label'=>'required',
            'nama_penerima'=>'required',
            'phone'=>'required',
            'alamat'=>'required',
        ]);

        $isDefault = auth()->user()
            ->addresses()
            ->count() == 0;

        auth()->user()->addresses()->create([
            'label'=>$request->label,
            'nama_penerima'=>$request->nama_penerima,
            'phone'=>$request->phone,
            'alamat'=>$request->alamat,
            'is_default'=>$isDefault
        ]);

        return back()->with(
            'success',
            'Alamat berhasil ditambahkan.'
        );
    }

    public function destroy(UserAddress $address)
    {
        if ($address->user_id != auth()->id()) {
            abort(403);
        }

        $address->delete();

        return back()->with(
            'success',
            'Alamat berhasil dihapus.'
        );
    }

    public function setDefault(UserAddress $address)
    {
        if ($address->user_id != auth()->id()) {
            abort(403);
        }

        // Hilangkan default lama
        auth()->user()->addresses()->update([
            'is_default' => false
        ]);

        // Jadikan alamat ini default
        $address->update([
            'is_default' => true
        ]);

        return back()->with(
            'success',
            'Alamat utama berhasil diubah.'
        );
    }
}
