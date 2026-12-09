@php
    $tones = [
        'brand' => 'bg-brand-50 text-brand-600',
        'emerald' => 'bg-emerald-50 text-emerald-600',
        'amber' => 'bg-amber-50 text-amber-600',
        'rose' => 'bg-rose-50 text-rose-600',
        'sky' => 'bg-sky-50 text-sky-600',
    ];
    $toneClass = $tones[$tone ?? 'brand'] ?? $tones['brand'];
@endphp
<div class="card p-4">
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-xs font-medium text-slate-500">{{ $label }}</p>
            <p class="mt-1.5 truncate text-xl font-bold tracking-tight text-slate-900">{{ $value }}</p>
            @if (! empty($sub))
                <p class="mt-1 text-xs text-slate-400">{{ $sub }}</p>
            @endif
        </div>
        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl {{ $toneClass }}">
            <x-icon :name="$icon" :w="20" :h="20" />
        </span>
    </div>
</div>
