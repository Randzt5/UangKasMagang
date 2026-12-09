@php $size = ! empty($compact) ? 'btn-sm' : ''; @endphp
<div class="w-full">
    <div class="flex flex-wrap gap-2">
        <form method="POST" action="{{ route('payments.verify', $paymentId) }}">
            @csrf
            @method('PATCH')
            <input type="hidden" name="action" value="approve">
            <button type="submit" class="btn-success {{ $size }}">
                <x-icon name="check" :w="14" :h="14" />
                Setujui
            </button>
        </form>

        <details class="relative">
            <summary class="btn-ghost {{ $size }} cursor-pointer list-none text-rose-600 hover:bg-rose-50">
                <span class="inline-flex items-center gap-2">
                    <x-icon name="x" :w="14" :h="14" />
                    Tolak
                </span>
            </summary>
            <div class="absolute left-0 z-20 mt-2 w-64 rounded-xl bg-white p-2 shadow-xl ring-1 ring-rose-100">
                <form method="POST" action="{{ route('payments.verify', $paymentId) }}" class="flex flex-col gap-2">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="action" value="reject">
                    <input type="text" name="reason" placeholder="Alasan penolakan (opsional)" class="input !py-2 !text-xs">
                    <button type="submit" class="btn-danger btn-sm">Tolak bukti</button>
                </form>
            </div>
        </details>
    </div>
</div>
