<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\User;
use App\Support\Kas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index()
    {
        $dashboard = Kas::dashboard();

        return view('members.index', [
            'members' => $dashboard['members'],
            'period' => $dashboard['period'],
            'viewerId' => auth()->id(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'password' => ['required', 'string', 'min:5'],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['nullable', Rule::in(['admin', 'member'])],
        ]);

        User::query()->create([
            'name' => trim($data['name']),
            'username' => trim($data['username']),
            'password' => $data['password'],
            'phone' => trim((string) ($data['phone'] ?? '')),
            'role' => $data['role'] ?? 'member',
        ]);

        return back()->with('status', 'Anggota berhasil ditambahkan.');
    }

    public function show(User $user)
    {
        return view('members.show', array_merge(Kas::memberDetail($user), [
            'viewer' => auth()->user(),
        ]));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['nullable', Rule::in(['admin', 'member'])],
            'password' => ['nullable', 'string', 'min:5'],
        ]);

        $newRole = $data['role'] ?? $user->role;

        if ($user->role === 'admin' && $newRole !== 'admin') {
            $admins = User::query()->where('role', 'admin')->count();
            if ($admins <= 1) {
                return back()->withErrors(['role' => 'Minimal harus ada satu admin']);
            }
        }

        $user->name = trim($data['name']);
        $user->username = trim($data['username']);
        $user->phone = trim((string) ($data['phone'] ?? ''));
        $user->role = $newRole;
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();

        return back()->with('status', 'Data anggota tersimpan.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['member' => 'Kamu tidak bisa menghapus akun sendiri']);
        }

        if ($user->role === 'admin' && User::query()->where('role', 'admin')->count() <= 1) {
            return back()->withErrors(['member' => 'Tidak bisa menghapus admin terakhir']);
        }

        $proofs = Payment::query()->where('user_id', $user->id)->pluck('proof_file')->all();

        $user->delete();

        foreach ($proofs as $file) {
            Storage::disk('local')->delete('proofs/'.basename($file));
        }

        return redirect()->route('members.index')->with('status', 'Anggota dihapus.');
    }
}
