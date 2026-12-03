<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // Menampilkan halaman edit profil
    public function edit()
    {
        $user = Auth::user();

        return view('guest.profile', compact('user'));
    }

    // Memperbarui foto profil
    public function update(Request $request)
    {
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = Auth::user();

        // Menyimpan foto baru
        $path = $request->file('profile_picture')
            ->store('profile_pictures', 'public');

        // Menghapus foto lama jika tersedia
        $fotoLama = $user->profile_picture;

        $user->profile_picture = $path;
        $user->save();

        if ($fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()->route('profile.edit')
            ->with('success', 'Foto profil berhasil diperbarui!');
    }
}
