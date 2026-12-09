@extends('layouts.app')

@section('title', $user->name.' · Anggota')

@section('content')
<main class="mx-auto max-w-4xl space-y-5 px-4 py-6">
    <a href="{{ route('members.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-slate-500 transition hover:text-slate-800">&larr; Kembali ke anggota</a>

    <div class="card flex flex-wrap items-center gap-4 p-5">
        <div class="grid h-14 w-14 shrink-0 place-items-center rounded-full text-sm font-bold {{ avatar_color($user->id) }}">
            {{ initials($user->name) }}
        </div>
        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-xl font-bold tracking-tight text-slate-900">{{ $user->name }}</h1>
                @if ($user->role === 'admin')
                    <span class="rounded bg-brand-50 px-1.5 py-0.5 text-[10px] font-bold text-brand-700 ring-1 ring-brand-100">Admin</span>
                @endif
            </div>
            <p class="text-sm text-slate-500">&#64;{{ $user->username }}{{ $user->phone ? ' · '.$user->phone : '' }}</p>
        </div>
        <x-status :state="$card['state']" />
    </div>

    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
        <div class="card p-4">
            <p class="text-xs text-slate-500">Total setor (disetujui)</p>
            <p class="mt-1 text-base font-bold text-slate-900">{{ rp($totalPaid) }}</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-slate-500">Jumlah setoran lunas</p>
            <p class="mt-1 text-base font-bold text-slate-900">{{ $approvedCount }} kali</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-slate-500">Iuran {{ $period->label }}</p>
            <p class="mt-1 text-base font-bold text-slate-900">{{ rp($period->amount) }}</p>
        </div>
    </div>

    <section class="card overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5">
            <h2 class="text-base font-bold text-slate-900">Riwayat setoran</h2>
            <span class="text-xs text-slate-500">{{ count($payments) }} data</span>
        </div>

        @if (count($payments) === 0)
            <p class="px-5 py-10 text-center text-sm text-slate-500">Belum ada setoran dari anggota ini.</p>
        @else
            <div class="divide-y divide-slate-100">
                @foreach ($payments as $p)
                    <div class="flex flex-wrap items-center gap-3 px-5 py-3">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-slate-800">{{ $p->period?->label ?? '-' }}</p>
                            <p class="text-xs text-slate-500">{{ fdatetime($p->created_at) }}{{ $p->note ? ' · '.$p->note : '' }}</p>
                            @if ($p->status === 'rejected' && $p->reject_reason)
                                <p class="text-xs text-rose-600">Alasan: {{ $p->reject_reason }}</p>
                            @endif
                        </div>
                        <span class="text-sm font-semibold text-slate-700">{{ rp($p->amount) }}</span>
                        <x-payment-status :status="$p->status" />
                        <a href="{{ route('uploads.show', $p->proof_file) }}" target="_blank" rel="noreferrer" class="text-xs font-semibold text-brand-600 hover:underline">Bukti</a>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</main>
@endsection
