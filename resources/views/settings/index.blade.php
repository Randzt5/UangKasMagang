@extends('layouts.app')

@section('title', 'Pengaturan · Kas Anak Magang')

@section('content')
@php
    $months = \App\Support\Fmt::MONTHS;
    $now = \Illuminate\Support\Carbon::now();
    $years = [$now->year - 1, $now->year, $now->year + 1];
    $expenseTotal = $expenses->sum('amount');
@endphp
<main class="mx-auto max-w-4xl space-y-5 px-4 py-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Pengaturan</h1>
        <p class="mt-0.5 text-sm text-slate-500">Kelola rekening tujuan, nominal iuran, dan pengeluaran kas.</p>
    </div>

    <section class="card p-5">
        <div class="flex items-start gap-3">
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600"><x-icon name="bank" :w="18" :h="18" /></span>
            <div>
                <h2 class="text-base font-bold text-slate-900">Rekening &amp; grup</h2>
                <p class="text-xs text-slate-500">Info ini tampil ke semua anggota di halaman dashboard.</p>
            </div>
        </div>
        <form method="POST" action="{{ route('settings.update') }}" class="mt-4 space-y-3">
            @csrf
            <div class="grid gap-3 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="label">Nama grup</label>
                    <input class="input" name="group_name" value="{{ $settings->group_name }}" required>
                </div>
                <div>
                    <label class="label">Nama bank</label>
                    <input class="input" name="bank_name" value="{{ $settings->bank_name }}">
                </div>
                <div>
                    <label class="label">Nomor rekening</label>
                    <input class="input font-mono" name="account_number" value="{{ $settings->account_number }}">
                </div>
                <div>
                    <label class="label">Atas nama</label>
                    <input class="input" name="account_holder" value="{{ $settings->account_holder }}">
                </div>
                <div>
                    <label class="label">Iuran bulanan default (Rp)</label>
                    <input class="input" type="number" min="1000" step="1000" name="default_amount" value="{{ $settings->default_amount }}" required>
                </div>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="btn-primary btn-sm">
                    <x-icon name="check" :w="14" :h="14" />
                    Simpan pengaturan
                </button>
            </div>
        </form>
    </section>

    <section class="card p-5">
        <div class="flex items-start gap-3">
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600"><x-icon name="settings" :w="18" :h="18" /></span>
            <div>
                <h2 class="text-base font-bold text-slate-900">Nominal iuran per bulan</h2>
                <p class="text-xs text-slate-500">Atur tagihan tiap bulan. Klik nominal pada daftar untuk mengubahnya.</p>
            </div>
        </div>

        <div class="mt-4 space-y-4">
            <form method="POST" action="{{ route('settings.period') }}" class="space-y-3">
                @csrf
                <div class="grid gap-3 sm:grid-cols-3">
                    <div>
                        <label class="label">Bulan</label>
                        <select class="input" name="month" id="period-month">
                            @foreach ($months as $num => $m)
                                <option value="{{ $num }}" @selected($num === (int) $now->month)>{{ $m }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label">Tahun</label>
                        <select class="input" name="year" id="period-year">
                            @foreach ($years as $y)
                                <option value="{{ $y }}" @selected($y === (int) $now->year)>{{ $y }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label">Nominal (Rp)</label>
                        <input class="input" type="number" min="1000" step="1000" name="amount" id="period-amount" value="{{ $settings->default_amount }}">
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="btn-primary btn-sm">
                        <x-icon name="check" :w="14" :h="14" />
                        Simpan periode
                    </button>
                </div>
            </form>

            @if ($periods->count() > 0)
                <div class="rounded-xl bg-slate-50 p-1 ring-1 ring-slate-100">
                    <ul class="divide-y divide-slate-100">
                        @foreach ($periods as $p)
                            <li class="flex items-center justify-between px-3 py-2">
                                <span class="text-sm text-slate-600">{{ $p->label }}</span>
                                <button type="button" class="text-sm font-semibold text-brand-700 hover:underline"
                                        data-period-fill="{{ $p->year }},{{ $p->month }},{{ $p->amount }}"
                                        title="Klik untuk mengubah nominal">{{ rp($p->amount) }}</button>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </section>

    <section class="card p-5">
        <div class="flex items-start gap-3">
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600"><x-icon name="receipt" :w="18" :h="18" /></span>
            <div>
                <h2 class="text-base font-bold text-slate-900">Pengeluaran kas</h2>
                <p class="text-xs text-slate-500">Catat uang kas yang dipakai. Saldo dihitung dari setoran dikurangi pengeluaran.</p>
            </div>
        </div>

        <div class="mt-4 space-y-4">
            <form method="POST" action="{{ route('settings.expense.store') }}" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div class="grid gap-3 sm:grid-cols-12">
                    <div class="sm:col-span-5">
                        <label class="label">Keterangan</label>
                        <input class="input" name="description" value="{{ old('description') }}" placeholder="mis. beli konsumsi rapat" required>
                    </div>
                    <div class="sm:col-span-3">
                        <label class="label">Nominal (Rp)</label>
                        <input class="input" type="number" min="1000" step="1000" name="amount" value="{{ old('amount') }}" required>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="label">Tanggal</label>
                        <input class="input" type="date" name="date" value="{{ old('date', $now->toDateString()) }}">
                    </div>
                    <div class="flex items-end sm:col-span-2">
                        <button type="submit" class="btn-primary btn-sm w-full">
                            <x-icon name="plus" :w="14" :h="14" />
                            Tambah
                        </button>
                    </div>
                </div>
                <div>
                    <label class="label">Bukti pengeluaran (wajib)</label>
                    <input class="input" type="file" name="proof" accept="image/*,application/pdf" required>
                    <p class="mt-1 text-[11px] text-slate-400">JPG, PNG, WEBP, GIF, HEIC, atau PDF. Maksimal 8 MB.</p>
                    @error('proof')
                        <p class="mt-1 text-[11px] font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </form>

            <div class="rounded-xl ring-1 ring-slate-100">
                <div class="flex items-center justify-between border-b border-slate-100 px-3.5 py-2.5">
                    <span class="text-sm font-semibold text-slate-700">Daftar pengeluaran</span>
                    <span class="text-sm font-bold text-rose-600">- {{ rp($expenseTotal) }}</span>
                </div>
                @if ($expenses->count() === 0)
                    <p class="px-3.5 py-6 text-center text-sm text-slate-400">Belum ada pengeluaran.</p>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($expenses as $e)
                            <li class="flex items-center justify-between gap-3 px-3.5 py-2.5">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-slate-800">{{ $e->description }}</p>
                                    <p class="text-[11px] text-slate-400">{{ fdate($e->date) }}</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    @if ($e->proof_file)
                                        <a href="{{ route('uploads.show', $e->proof_file) }}" target="_blank" rel="noreferrer" class="inline-flex items-center gap-1 text-xs font-semibold text-brand-600 hover:text-brand-700">
                                            Bukti
                                            <x-icon name="arrow-up-right" :w="13" :h="13" />
                                        </a>
                                    @endif
                                    <span class="text-sm font-semibold text-slate-700">{{ rp($e->amount) }}</span>
                                    <form method="POST" action="{{ route('settings.expense.destroy', $e->id) }}" data-confirm="Hapus pengeluaran ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="grid h-8 w-8 place-items-center rounded-lg text-slate-400 transition hover:bg-rose-50 hover:text-rose-600">
                                            <x-icon name="trash" :w="15" :h="15" />
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </section>
</main>
@endsection
