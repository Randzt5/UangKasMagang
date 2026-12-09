@extends('layouts.app')

@section('title', 'Riwayat transfer · Kas Anak Magang')

@section('content')
@php $isAdmin = $viewer->isAdmin(); @endphp
<main class="mx-auto max-w-6xl space-y-5 px-4 py-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Riwayat kas</h1>
        <p class="mt-0.5 text-sm text-slate-500">Setoran dan pengeluaran kas beserta buktinya.</p>
    </div>

    <div class="inline-flex rounded-xl bg-slate-100 p-1">
        <a href="{{ route('history.index', ['tab' => 'setoran']) }}" class="rounded-lg px-4 py-1.5 text-sm font-semibold transition {{ $tab === 'setoran' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">Setoran</a>
        <a href="{{ route('history.index', ['tab' => 'pengeluaran']) }}" class="rounded-lg px-4 py-1.5 text-sm font-semibold transition {{ $tab === 'pengeluaran' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">Pengeluaran</a>
    </div>

    <div class="space-y-4">
        @if ($tab === 'setoran')
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
            <div class="card p-4">
                <p class="text-xs text-slate-500">Transaksi (terfilter)</p>
                <p class="mt-1 text-xl font-bold text-slate-900">{{ count($payments) }}</p>
            </div>
            <div class="card p-4">
                <p class="text-xs text-slate-500">Total disetujui</p>
                <p class="mt-1 text-xl font-bold text-emerald-600">{{ rp($approvedTotal) }}</p>
            </div>
            <div class="card col-span-2 p-4 sm:col-span-1">
                <p class="text-xs text-slate-500">Menunggu verifikasi</p>
                <p class="mt-1 text-xl font-bold text-amber-600">{{ $pendingTotal }}</p>
            </div>
        </div>
        @else
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
            <div class="card p-4">
                <p class="text-xs text-slate-500">Jumlah pengeluaran</p>
                <p class="mt-1 text-xl font-bold text-slate-900">{{ count($expenses) }}</p>
            </div>
            <div class="card p-4">
                <p class="text-xs text-slate-500">Total pengeluaran</p>
                <p class="mt-1 text-xl font-bold text-rose-600">- {{ rp($expenseTotal) }}</p>
            </div>
        </div>
        @endif

        @if ($tab === 'setoran')
        <form method="GET" action="{{ route('history.index') }}" class="card p-4">
            <input type="hidden" name="tab" value="setoran">
            <div class="grid gap-3 md:grid-cols-12">
                <div class="relative md:col-span-4">
                    <x-icon name="search" :w="16" :h="16" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                    <input type="text" name="q" value="{{ $filters['q'] }}" placeholder="Cari nama / catatan..." class="input pl-9">
                </div>
                <select name="member" class="input md:col-span-3">
                    <option value="all">Semua anggota</option>
                    @foreach ($members as $m)
                        <option value="{{ $m->id }}" @selected((string) $filters['member'] === (string) $m->id)>{{ $m->name }}</option>
                    @endforeach
                </select>
                <select name="period" class="input md:col-span-3">
                    <option value="all">Semua periode</option>
                    @foreach ($periods as $p)
                        <option value="{{ $p->id }}" @selected((string) $filters['period'] === (string) $p->id)>{{ $p->label }}</option>
                    @endforeach
                </select>
                <select name="status" class="input md:col-span-2">
                    <option value="all">Semua status</option>
                    <option value="approved" @selected($filters['status'] === 'approved')>Lunas</option>
                    <option value="pending" @selected($filters['status'] === 'pending')>Menunggu</option>
                    <option value="rejected" @selected($filters['status'] === 'rejected')>Ditolak</option>
                </select>
            </div>
            <div class="mt-3 flex flex-wrap items-center justify-end gap-2">
                <a href="{{ route('history.index') }}" class="btn-ghost btn-sm">Reset</a>
                <button type="submit" class="btn-primary btn-sm">Terapkan filter</button>
                <a href="{{ route('history.export', request()->only('q', 'member', 'period', 'status')) }}" class="btn-ghost btn-sm">
                    <x-icon name="download" :w="14" :h="14" />
                    Ekspor Excel
                </a>
            </div>
        </form>

        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-xs font-semibold uppercase tracking-wide text-slate-500">
                            <th class="px-4 py-3">Anggota</th>
                            <th class="px-4 py-3">Periode</th>
                            <th class="px-4 py-3 text-right">Nominal</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Bukti</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @if (count($payments) === 0)
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-slate-400">Tidak ada data yang cocok.</td>
                            </tr>
                        @endif
                        @foreach ($payments as $p)
                            @php $isOwner = $p->user_id === $viewer->id; @endphp
                            <tr class="align-top hover:bg-slate-50/60">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2.5">
                                        <div class="grid h-8 w-8 shrink-0 place-items-center rounded-full text-[10px] font-bold {{ avatar_color($p->user_id) }}">
                                            {{ initials($p->user?->name ?? '?') }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="truncate font-medium text-slate-800">{{ $p->user?->name ?? 'Anggota' }}</p>
                                            @if ($p->note)
                                                <p class="truncate text-[11px] text-slate-400">{{ $p->note }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $p->period?->label ?? '-' }}</td>
                                <td class="px-4 py-3 text-right font-semibold text-slate-800">{{ rp($p->amount) }}</td>
                                <td class="px-4 py-3">
                                    <x-payment-status :status="$p->status" />
                                    @if ($p->status === 'rejected' && $p->reject_reason)
                                        <p class="mt-1 max-w-[12rem] text-[11px] text-rose-500">{{ $p->reject_reason }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-slate-500">{{ fdate($p->created_at) }}</td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('uploads.show', $p->proof_file) }}" target="_blank" rel="noreferrer" class="inline-flex items-center gap-1 text-xs font-semibold text-brand-600 hover:text-brand-700">
                                        Lihat
                                        <x-icon name="arrow-up-right" :w="13" :h="13" />
                                    </a>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex justify-end">
                                        @if ($isAdmin && $p->status === 'pending')
                                            @include('partials.verify-actions', ['paymentId' => $p->id, 'compact' => true])
                                        @elseif ($isAdmin)
                                            <form method="POST" action="{{ route('payments.destroy', $p->id) }}" data-confirm="Hapus data setoran ini?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-slate-500 transition hover:bg-rose-50 hover:text-rose-600">
                                                    <x-icon name="trash" :w="15" :h="15" />
                                                    Hapus
                                                </button>
                                            </form>
                                        @elseif ($isOwner && $p->status === 'pending')
                                            <form method="POST" action="{{ route('payments.destroy', $p->id) }}" data-confirm="Batalkan pengajuan bukti ini?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-slate-500 transition hover:bg-rose-50 hover:text-rose-600">
                                                    <x-icon name="trash" :w="15" :h="15" />
                                                    Batalkan
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-slate-300">—</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @else
        <form method="GET" action="{{ route('history.index') }}" class="card p-4">
            <input type="hidden" name="tab" value="pengeluaran">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                <div class="relative flex-1">
                    <x-icon name="search" :w="16" :h="16" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                    <input type="text" name="eq" value="{{ $expenseSearch }}" placeholder="Cari keterangan pengeluaran..." class="input pl-9">
                </div>
                <div class="flex items-center justify-end gap-2">
                    <a href="{{ route('history.index', ['tab' => 'pengeluaran']) }}" class="btn-ghost btn-sm">Reset</a>
                    <button type="submit" class="btn-primary btn-sm">Cari</button>
                </div>
            </div>
        </form>

        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[560px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-xs font-semibold uppercase tracking-wide text-slate-500">
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Keterangan</th>
                            <th class="px-4 py-3 text-right">Nominal</th>
                            <th class="px-4 py-3">Bukti</th>
                            @if ($isAdmin)
                                <th class="px-4 py-3 text-right">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @if ($expenses->isEmpty())
                            <tr>
                                <td colspan="{{ $isAdmin ? 5 : 4 }}" class="px-4 py-10 text-center text-slate-400">Belum ada pengeluaran.</td>
                            </tr>
                        @endif
                        @foreach ($expenses as $e)
                            <tr class="align-top hover:bg-slate-50/60">
                                <td class="px-4 py-3 text-slate-500">{{ fdate($e->date) }}</td>
                                <td class="px-4 py-3 font-medium text-slate-800">{{ $e->description }}</td>
                                <td class="px-4 py-3 text-right font-semibold text-rose-600">- {{ rp($e->amount) }}</td>
                                <td class="px-4 py-3">
                                    @if ($e->proof_file)
                                        <a href="{{ route('uploads.show', $e->proof_file) }}" target="_blank" rel="noreferrer" class="inline-flex items-center gap-1 text-xs font-semibold text-brand-600 hover:text-brand-700">
                                            Lihat
                                            <x-icon name="arrow-up-right" :w="13" :h="13" />
                                        </a>
                                    @else
                                        <span class="text-xs text-slate-300">-</span>
                                    @endif
                                </td>
                                @if ($isAdmin)
                                    <td class="px-4 py-3">
                                        <div class="flex justify-end">
                                            <form method="POST" action="{{ route('settings.expense.destroy', $e->id) }}" data-confirm="Hapus pengeluaran ini?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-slate-500 transition hover:bg-rose-50 hover:text-rose-600">
                                                    <x-icon name="trash" :w="15" :h="15" />
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</main>
@endsection
