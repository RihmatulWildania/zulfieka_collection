<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File; // Tambahkan ini untuk fungsi hapus file

class ProfileController extends Controller
{
    public function index()
    {
        return view('user.profile', [
            'user' => Auth::user()
        ]);
    }

    public function update(Request $request)
    {
        // Ambil data user yang sedang login
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Validasi input
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'photo'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'password' => 'nullable|confirmed|min:8',
        ]);

        // Update nama dan email
        $user->name = $request->name;
        $user->email = $request->email;

        // Proses unggah foto profil
        if ($request->hasFile('photo')) {
            
            // Hapus foto profil lama jika ada di folder public
            if ($user->photo && File::exists(public_path($user->photo))) {
                File::delete(public_path($user->photo));
            }

            $file = $request->file('photo');
            // Format penamaan file agar unik dan rapi
            $filename = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
            
            // Pindahkan file ke folder public/uploads/profile
            $file->move(public_path('uploads/profile'), $filename);

            // Simpan path ke database
            $user->photo = 'uploads/profile/' . $filename;
        }

        // Proses update password jika form diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // Simpan perubahan ke database
        $user->save();

        // Hapus dd() dan ganti dengan redirect kembali beserta pesan sukses
        return redirect()->back()->with('success', 'Profil Anda berhasil diperbarui!');
    }
}