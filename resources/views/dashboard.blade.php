@extends('layouts.app')

@section('title', 'Dashboard · Kas Anak Magang')

@section('content')
@php
    $isAdmin = $user->isAdmin();
    $bank = [
        'bank_name' => $settings->bank_name,
        'account_number' => $settings->account_number,
        'account_holder' => $settings->account_holder,
    ];
    $firstName = explode(' ', trim($user->name))[0] ?? $user->name;
    $progress = $stats['memberCount'] > 0 ? (int) round(($stats['paidCount'] / $stats['memberCount']) * 100) : 0;
    $unpaid = $stats['memberCount'] - $stats['paidCount'];
@endphp
<main class="mx-auto max-w-6xl space-y-6 px-4 py-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Halo, {{ $firstName }}</h1>
            <p class="mt-0.5 text-sm text-slate-500">{{ $settings->group_name }} · rekap {{ $period->label }}</p>
        </div>
        <div class="flex items-center gap-2 rounded-full bg-white px-3.5 py-2 text-sm ring-1 ring-slate-200">
            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
            <span class="font-semibold text-slate-800">{{ $stats['paidCount'] }}/{{ $stats['memberCount'] }}</span>
            <span class="text-slate-500">lunas</span>
        </div>
    </div>

    <div class="grid gap-4 lg:grid-cols-3">
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-brand-600 via-brand-700 to-indigo-800 p-5 text-white shadow-card lg:col-span-2">
            <div class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-white/10 blur-2xl"></div>
            <div class="pointer-events-none absolute -bottom-20 left-1/3 h-48 w-48 rounded-full bg-indigo-400/20 blur-3xl"></div>
            <div class="relative flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-medium text-white/70">Rekening tujuan transfer</p>
                    <p class="mt-2 text-2xl font-bold tracking-tight">{{ $settings->bank_name }}</p>
                    <p class="mt-0.5 font-mono text-lg tracking-wider text-white/95">{{ $settings->account_number }}</p>
                    <p class="mt-0.5 text-sm text-white/75">a.n. {{ $settings->account_holder }}</p>
                </div>
                <button type="button" data-copy="{{ $settings->account_number }}"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-white/15 px-2.5 py-1.5 text-xs font-semibold text-white ring-1 ring-white/25 transition hover:bg-white/25">
                    <x-icon name="copy" :w="14" :h="14" />
                    <span data-copy-label>Salin</span>
                </button>
            </div>
            <div class="relative mt-4 flex items-center gap-2 border-t border-white/15 pt-3 text-sm">
                <x-icon name="wallet" :w="16" :h="16" class="text-white/80" />
                <span class="text-white/80">Iuran bulan ini</span>
                <span class="font-bold">{{ rp($period->amount) }}</span>
                <span class="text-white/60">/ orang</span>
            </div>
        </div>

        <div class="card flex flex-col justify-between p-5">
            <div>
                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold text-slate-700">Progres setoran</p>
                    <span class="text-xs font-medium text-slate-400">{{ $period->label }}</span>
                </div>
                <div class="mt-3 flex items-end gap-2">
                    <span class="text-3xl font-bold tracking-tight text-slate-900">{{ $progress }}%</span>
                    <span class="pb-1 text-xs text-slate-500">{{ $stats['paidCount'] }} dari {{ $stats['memberCount'] }} orang</span>
                </div>
                <div class="mt-3 h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-emerald-400 transition-all" style="width: {{ $progress }}%"></div>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between rounded-xl bg-amber-50 px-3 py-2.5 ring-1 ring-amber-100">
                <span class="text-xs font-medium text-amber-700">{{ $unpaid > 0 ? $unpaid.' orang belum lunas' : 'Semua sudah lunas' }}</span>
                <span class="text-sm font-bold text-amber-700">{{ rp($stats['outstandingThisMonth']) }}</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        @include('partials.stat-card', ['label' => 'Total terkumpul', 'value' => rp($stats['totalCollected']), 'sub' => 'Dari setoran terverifikasi', 'icon' => 'wallet', 'tone' => 'emerald'])
        @include('partials.stat-card', ['label' => 'Saldo kas', 'value' => rp($stats['balance']), 'sub' => 'Terkumpul − pengeluaran', 'icon' => 'bank', 'tone' => 'brand'])
        @include('partials.stat-card', ['label' => 'Lunas bulan ini', 'value' => $stats['paidCount'].'/'.$stats['memberCount'], 'sub' => $period->label, 'icon' => 'check-circle', 'tone' => 'sky'])
        @include('partials.stat-card', ['label' => 'Tunggakan bulan ini', 'value' => rp($stats['outstandingThisMonth']), 'sub' => $unpaid > 0 ? $unpaid.' orang belum' : 'Lunas semua', 'icon' => 'alert', 'tone' => 'amber'])
    </div>

    @if ($isAdmin && count($pending) > 0)
        <section class="card p-5">
            <div class="flex items-center justify-between">
                <h2 class="flex items-center gap-2 text-base font-bold text-slate-900">
                    <span class="grid h-7 w-7 place-items-center rounded-lg bg-amber-100 text-amber-700"><x-icon name="receipt" :w="16" :h="16" /></span>
                    Perlu verifikasi
                    <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-bold text-amber-700">{{ count($pending) }}</span>
                </h2>
            </div>
            <ul class="mt-4 divide-y divide-slate-100">
                @foreach ($pending as $p)
                    <li class="flex flex-wrap items-start justify-between gap-3 py-3 first:pt-0 last:pb-0">
                        <div class="flex min-w-0 items-center gap-3">
                            <div class="grid h-9 w-9 shrink-0 place-items-center rounded-full text-[11px] font-bold {{ avatar_color($p->user_id) }}">
                                {{ initials($p->user?->name ?? '?') }}
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-800">{{ $p->user?->name ?? 'Anggota' }}</p>
                                <p class="text-xs text-slate-500">{{ $p->period?->label }} · {{ rp($p->amount) }} · {{ fdatetime($p->created_at) }}</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('uploads.show', $p->proof_file) }}" target="_blank" rel="noreferrer" class="btn-ghost btn-sm">
                                <x-icon name="arrow-up-right" :w="14" :h="14" />
                                Lihat bukti
                            </a>
                            @include('partials.verify-actions', ['paymentId' => $p->id, 'compact' => true])
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    <section>
        <div class="mb-3 flex items-center justify-between">
            <h2 class="text-base font-bold text-slate-900">Status setoran {{ $period->label }}</h2>
            <span class="text-xs text-slate-500">{{ $stats['paidCount'] }}/{{ $stats['memberCount'] }} lunas</span>
        </div>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($members as $m)
                @include('partials.member-card', ['m' => $m, 'viewer' => $user, 'period' => $period, 'bank' => $bank, 'groupName' => $settings->group_name])
            @endforeach
        </div>
    </section>

    <div class="grid gap-4 lg:grid-cols-5">
        <section class="card p-5 lg:col-span-3">
            <div class="flex items-center justify-between">
                <h2 class="flex items-center gap-2 text-base font-bold text-slate-900">
                    <x-icon name="trending" :w="18" :h="18" class="text-brand-600" />
                    Tren setoran
                </h2>
                <span class="text-xs text-slate-400">6 bulan terakhir</span>
            </div>
            <div class="mt-4">
                @include('partials.bar-chart', ['data' => $chart])
            </div>
        </section>

        <section class="card p-5 lg:col-span-2">
            <h2 class="text-base font-bold text-slate-900">Setoran terbaru</h2>
            @if (count($recent) === 0)
                <p class="mt-4 text-sm text-slate-400">Belum ada setoran.</p>
            @else
                <ul class="mt-3 divide-y divide-slate-100">
                    @foreach (array_slice($recent, 0, 6) as $p)
                        <li class="flex items-center gap-3 py-2.5 first:pt-0">
                            <div class="grid h-8 w-8 shrink-0 place-items-center rounded-full text-[10px] font-bold {{ avatar_color($p->user_id) }}">
                                {{ initials($p->user?->name ?? '?') }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-slate-800">{{ $p->user?->name ?? 'Anggota' }}</p>
                                <p class="text-[11px] text-slate-400">{{ $p->period?->label }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold text-slate-800">{{ rp($p->amount) }}</p>
                                <x-payment-status :status="$p->status" />
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>

    <section class="card p-5">
        <div class="flex items-center justify-between gap-3">
            <h2 class="flex items-center gap-2 text-base font-bold text-slate-900">
                <span class="grid h-7 w-7 place-items-center rounded-lg bg-rose-100 text-rose-600"><x-icon name="receipt" :w="16" :h="16" /></span>
                Pengeluaran kas
            </h2>
            <span class="text-sm font-bold text-rose-600">- {{ rp($stats['totalExpenses']) }}</span>
        </div>

        <div class="mt-4 grid grid-cols-1 gap-2 rounded-xl bg-slate-50 p-3 ring-1 ring-slate-100 sm:grid-cols-3">
            <div class="flex items-center justify-between gap-3 sm:block">
                <p class="text-xs text-slate-500">Total terkumpul</p>
                <p class="text-sm font-semibold text-emerald-600 sm:mt-1">{{ rp($stats['totalCollected']) }}</p>
            </div>
            <div class="flex items-center justify-between gap-3 sm:block">
                <p class="text-xs text-slate-500">Total pengeluaran</p>
                <p class="text-sm font-semibold text-rose-600 sm:mt-1">&minus; {{ rp($stats['totalExpenses']) }}</p>
            </div>
            <div class="flex items-center justify-between gap-3 border-t border-slate-200 pt-2 sm:border-l sm:border-t-0 sm:border-slate-200 sm:pl-3 sm:pt-0 sm:block">
                <p class="text-xs font-semibold text-slate-600">Sisa kas</p>
                <p class="text-base font-bold sm:mt-1 {{ $stats['balance'] >= 0 ? 'text-slate-900' : 'text-rose-700' }}">{{ rp($stats['balance']) }}</p>
            </div>
        </div>

        @if ($expenses->isEmpty())
            <p class="mt-4 text-sm text-slate-400">Belum ada pengeluaran.</p>
        @else
            <ul class="mt-4 divide-y divide-slate-100">
                @foreach ($expenses as $e)
                    <li class="flex items-center justify-between gap-3 py-2.5 first:pt-0 last:pb-0">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium text-slate-800">{{ $e->description }}</p>
                            <p class="text-[11px] text-slate-400">
                                {{ fdate($e->date) }}
                                @if ($e->proof_file)
                                    &middot;
                                    <a href="{{ route('uploads.show', $e->proof_file) }}" target="_blank" rel="noreferrer" class="font-semibold text-brand-600 hover:text-brand-700">Lihat bukti</a>
                                @endif
                            </p>
                        </div>
                        <span class="shrink-0 text-sm font-semibold text-rose-600">- {{ rp($e->amount) }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</main>

@include('partials.upload-modal', ['period' => $period, 'bank' => $bank])
@endsection
