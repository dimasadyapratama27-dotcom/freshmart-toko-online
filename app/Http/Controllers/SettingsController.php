<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SettingsController extends DashBase
{
    public function edit(Request $r)
    {
        $u = Auth::user();
        $blocks = [
            ['type' => 'photo', 'user' => $u],
            ['type' => 'form', 'title' => 'Informasi Akun', 'action' => route('dash.settings.profile'), 'method' => 'PUT', 'submit' => 'Simpan', 'fields' => [
                ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'value' => $u->name, 'required' => true],
                ['name' => 'phone', 'label' => 'Telepon', 'type' => 'text', 'value' => $u->phone],
                ['name' => 'email_view', 'label' => 'Email (tidak bisa diubah)', 'type' => 'text', 'value' => $u->email, 'readonly' => true],
                ['name' => 'role_view', 'label' => 'Peran', 'type' => 'text', 'value' => $u->role_label, 'readonly' => true],
            ]],
            ['type' => 'form', 'title' => 'Ganti Password', 'action' => route('dash.settings.password'), 'method' => 'PUT', 'submit' => 'Ubah Password', 'fields' => [
                ['name' => 'current_password', 'label' => 'Password saat ini', 'type' => 'password', 'required' => true],
                ['name' => 'password', 'label' => 'Password baru (min. 6 karakter)', 'type' => 'password', 'required' => true],
                ['name' => 'password_confirmation', 'label' => 'Ulangi password baru', 'type' => 'password', 'required' => true],
            ]],
        ];

        return $this->page('Pengaturan', $blocks, 'Atur foto profil, data akun, dan password Anda.');
    }

    public function profile(Request $r)
    {
        $d = $r->validate(['name' => 'required|string|max:100', 'phone' => 'nullable|string|max:32']);
        Auth::user()->update($d);

        return back()->with('ok', 'Data akun disimpan');
    }

    public function photo(Request $r)
    {
        $r->validate(['photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048'], [
            'photo.image' => 'File harus berupa gambar.', 'photo.max' => 'Ukuran foto maksimal 2 MB.', 'photo.mimes' => 'Format foto: jpg, png, atau webp.',
            'photo.required' => 'Pilih foto terlebih dahulu.',
        ]);
        $u = Auth::user();
        delete_upload($u->photo);
        $u->update(['photo' => store_upload($r->file('photo'), 'avatars')]);

        return back()->with('ok', 'Foto profil diperbarui');
    }

    public function deletePhoto(Request $r)
    {
        $u = Auth::user();
        if (! empty($u->photo)) {
            delete_upload($u->photo);
            $u->update(['photo' => null]);
        }

        return back()->with('ok', 'Foto profil dihapus');
    }

    public function password(Request $r)
    {
        $d = $r->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:6|confirmed',
        ], ['password.confirmed' => 'Konfirmasi password tidak sama.', 'password.min' => 'Password baru minimal 6 karakter.']);
        $u = Auth::user();
        if (! Hash::check($d['current_password'], (string) $u->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini salah.']);
        }
        $u->update(['password' => $d['password']]);

        return back()->with('ok', 'Password berhasil diubah');
    }
}
