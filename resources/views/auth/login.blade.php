@extends('layouts.guest')

@section('title', 'Masuk · Kas Anak Magang')

@section('content')
<div class="min-h-screen bg-slate-50">
    <div class="mx-auto grid min-h-screen max-w-6xl items-stretch gap-0 lg:grid-cols-2">
        <div class="relative hidden overflow-hidden bg-gradient-to-br from-brand-600 via-brand-700 to-indigo-900 p-10 text-white lg:flex lg:flex-col lg:justify-between">
            <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-white/10 blur-2xl"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-16 h-80 w-80 rounded-full bg-indigo-400/20 blur-3xl"></div>

            <div class="relative flex items-center gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-white/15 text-lg font-bold ring-1 ring-white/25">K</span>
                <div>
                    <p class="text-sm font-semibold">Kas Anak Magang</p>
                    <p class="text-xs text-white/70">{{ $settings->group_name }}</p>
                </div>
            </div>

            <div class="relative max-w-md">
                <h1 class="text-3xl font-bold leading-tight">Kelola uang kas tim dengan rapi &amp; transparan.</h1>
                <p class="mt-3 text-sm text-white/75">
                    Semua setoran, bukti transfer, dan rekap keuangan dalam satu tempat &mdash;
                    bisa diakses dari mana saja.
                </p>
                <ul class="mt-6 space-y-3">
                    <li class="flex items-center gap-3 text-sm text-white/90">
                        <span class="grid h-8 w-8 place-items-center rounded-lg bg-white/10 ring-1 ring-white/20"><x-icon name="check-circle" :w="16" :h="16" /></span>
                        Pantau siapa yang sudah &amp; belum setor
                    </li>
                    <li class="flex items-center gap-3 text-sm text-white/90">
                        <span class="grid h-8 w-8 place-items-center rounded-lg bg-white/10 ring-1 ring-white/20"><x-icon name="trending" :w="16" :h="16" /></span>
                        Statistik kas dan grafik setoran bulanan
                    </li>
                    <li class="flex items-center gap-3 text-sm text-white/90">
                        <span class="grid h-8 w-8 place-items-center rounded-lg bg-white/10 ring-1 ring-white/20"><x-icon name="bank" :w="16" :h="16" /></span>
                        Upload bukti transfer langsung dari HP
                    </li>
                </ul>
            </div>

            <div class="relative text-xs text-white/60">
                Iuran bulanan: <span class="font-semibold text-white">{{ rp($settings->default_amount) }}</span> / orang
            </div>
        </div>

        <div class="flex items-center justify-center px-4 py-10 sm:px-8">
            <div class="w-full max-w-sm">
                <div class="mb-6 flex items-center gap-2 lg:hidden">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 text-sm font-bold text-white">K</span>
                    <div>
                        <p class="text-sm font-bold text-slate-800">Kas Magang</p>
                        <p class="text-xs text-slate-500">{{ $settings->group_name }}</p>
                    </div>
                </div>

                <h2 class="text-2xl font-bold tracking-tight text-slate-900">Selamat datang</h2>
                <p class="mb-6 mt-1 text-sm text-slate-500">Masuk untuk melihat status kas dan mengunggah bukti transfer.</p>

                <div class="card p-5 sm:p-6">
                    <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="label" for="username">Username</label>
                            <input id="username" type="text" name="username" value="{{ old('username') }}" autocomplete="username" class="input" required autofocus>
                        </div>

                        <div>
                            <label class="label" for="password">Password</label>
                            <div class="relative">
                                <input id="password" type="password" name="password" autocomplete="current-password" class="input pr-11" required data-password-input>
                                <button type="button" data-toggle-password="password" class="absolute right-2 top-1/2 grid h-8 w-8 -translate-y-1/2 place-items-center rounded-lg text-slate-400 hover:bg-slate-100" title="Lihat password">
                                    <x-icon name="eye" :w="18" :h="18" />
                                </button>
                            </div>
                        </div>

                        @error('username')
                            <p class="rounded-lg bg-rose-50 px-3 py-2 text-sm text-rose-700 ring-1 ring-rose-100">{{ $message }}</p>
                        @enderror

                        <button type="submit" class="btn-primary w-full">
                            Masuk
                            <x-icon name="wallet" :w="16" :h="16" />
                        </button>
                    </form>
                </div>

                <p class="mt-6 text-center text-xs text-slate-400">Dibuat untuk kelompok magang &middot; {{ date('Y') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
