@extends('layouts.app')

@section('title', 'Akun saya · Kas Anak Magang')

@section('content')
<main class="mx-auto max-w-2xl space-y-5 px-4 py-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Akun saya</h1>
        <p class="mt-0.5 text-sm text-slate-500">Ubah nama, nomor WhatsApp, dan password kamu sendiri.</p>
    </div>

    <section class="card p-5">
        <h2 class="text-base font-bold text-slate-900">Profil</h2>
        <p class="text-xs text-slate-500">Nama tampil dan nomor WhatsApp (dipakai admin untuk fitur tagih).</p>
        <form method="POST" action="{{ route('account.update') }}" class="mt-4 space-y-3">
            @csrf
            @method('PUT')
            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label class="label">Nama</label>
                    <input class="input" name="name" value="{{ $user->name }}" required>
                </div>
                <div>
                    <label class="label">Username</label>
                    <input class="input bg-slate-50 text-slate-500" value="{{ $user->username }}" readonly>
                </div>
                <div>
                    <label class="label">No. WhatsApp</label>
                    <input class="input" name="phone" value="{{ $user->phone }}" placeholder="mis. 08123456789">
                </div>
                <div>
                    <label class="label">Peran</label>
                    <input class="input bg-slate-50 text-slate-500" value="{{ $user->isAdmin() ? 'Admin' : 'Anggota' }}" readonly>
                </div>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="btn-primary btn-sm">Simpan profil</button>
            </div>
        </form>
    </section>

    <section class="card p-5">
        <h2 class="text-base font-bold text-slate-900">Ubah password</h2>
        <p class="text-xs text-slate-500">Masukkan password saat ini untuk alasan keamanan.</p>
        <form method="POST" action="{{ route('account.password') }}" class="mt-4 space-y-3">
            @csrf
            @method('PUT')
            <div>
                <label class="label">Password saat ini</label>
                <input class="input" type="password" name="current_password" required>
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label class="label">Password baru</label>
                    <input class="input" type="password" name="new_password" placeholder="minimal 5 karakter" required>
                </div>
                <div>
                    <label class="label">Ulangi password baru</label>
                    <input class="input" type="password" name="new_password_confirmation" required>
                </div>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="btn-primary btn-sm">Ubah password</button>
            </div>
        </form>
    </section>
</main>
@endsection
