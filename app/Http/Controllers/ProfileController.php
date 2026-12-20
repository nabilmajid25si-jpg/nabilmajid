<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * SINGLE FILE UPLOAD - update foto profil user yang sedang login.
 */
class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('admin.profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        
        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'photo.required' => 'Pilih foto terlebih dahulu.',
            'photo.image'    => 'File harus berupa gambar.',
            'photo.mimes'    => 'Format foto harus jpg, jpeg, png, atau webp.',
            'photo.max'      => 'Ukuran foto maksimal 2 MB.',
        ]);

        $user = $request->user();

       
        if ($user->photo) {
            Storage::disk('public')->delete($user->photo);
        }

     
        $path = $request->file('photo')->store('profile-photos', 'public');

       
        $user->update(['photo' => $path]);

        return back()->with('success', 'Foto profil berhasil diperbarui!');
    }

    public function destroy(Request $request)
    {
        $user = $request->user();

        if ($user->photo) {
            Storage::disk('public')->delete($user->photo);
            $user->update(['photo' => null]);
        }

        return back()->with('success', 'Foto profil berhasil dihapus!');
    }
}
