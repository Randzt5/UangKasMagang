@props(['state' => 'none'])
@php
    $styles = [
        'approved' => ['label' => 'Lunas', 'cls' => 'bg-emerald-50 text-emerald-700 ring-emerald-200', 'dot' => 'bg-emerald-500'],
        'pending' => ['label' => 'Menunggu', 'cls' => 'bg-amber-50 text-amber-700 ring-amber-200', 'dot' => 'bg-amber-500'],
        'rejected' => ['label' => 'Ditolak', 'cls' => 'bg-rose-50 text-rose-700 ring-rose-200', 'dot' => 'bg-rose-500'],
        'none' => ['label' => 'Belum bayar', 'cls' => 'bg-slate-100 text-slate-600 ring-slate-200', 'dot' => 'bg-slate-400'],
    ];
    $s = $styles[$state] ?? $styles['none'];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 '.$s['cls']]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $s['dot'] }}"></span>
    {{ $s['label'] }}
</span>
