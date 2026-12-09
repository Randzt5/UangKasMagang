@php
    $max = 1;
    foreach ($data as $d) {
        $max = max($max, $d['total']);
    }
@endphp
<div class="flex h-44 items-end gap-2 sm:gap-3">
    @foreach ($data as $d)
        @php
            $h = (int) round(($d['total'] / $max) * 100);
            $isZero = $d['total'] === 0;
        @endphp
        <div class="flex min-w-0 flex-1 flex-col items-center gap-2">
            <div class="flex w-full flex-1 items-end">
                <div class="group relative flex w-full flex-col items-center justify-end" style="height: 100%" title="{{ $d['label'] }}: {{ rp($d['total']) }}">
                    <span class="mb-1 text-[10px] font-semibold text-slate-500">{{ $isZero ? '–' : fshort($d['total']) }}</span>
                    <div class="w-full rounded-t-md transition-all {{ $isZero ? 'bg-slate-100' : 'bg-gradient-to-t from-brand-600 to-brand-400 group-hover:from-brand-700' }}"
                         style="height: {{ max($isZero ? 3 : 6, $h) }}%"></div>
                </div>
            </div>
            <span class="w-full truncate text-center text-[11px] text-slate-500">{{ $d['label'] }}</span>
        </div>
    @endforeach
</div>
