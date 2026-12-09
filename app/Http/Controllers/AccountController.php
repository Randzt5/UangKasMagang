<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        return view('account.index', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $user = $request->user();
        $user->name = trim($data['name']);
        $user->phone = trim((string) ($data['phone'] ?? ''));
        $user->save();

        return back()->with('status', 'Profil tersimpan.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:5', 'confirmed'],
        ], [
            'new_password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $user = $request->user();

        if (! Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini salah']);
        }

        if ($data['new_password'] === $data['current_password']) {
            return back()->withErrors(['new_password' => 'Password baru harus berbeda dari yang lama']);
        }

        $user->password = $data['new_password'];
        $user->save();

        return back()->with('status', 'Password berhasil diubah.');
    }
}
