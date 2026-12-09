<div id="upload-modal" class="fixed inset-0 z-50 hidden items-end justify-center bg-slate-900/50 p-0 backdrop-blur-sm sm:items-center sm:p-4">
    <div class="absolute inset-0" data-modal-close></div>
    <div class="relative z-10 w-full max-w-md rounded-t-2xl bg-white shadow-xl sm:rounded-2xl">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5">
            <h3 class="text-base font-bold text-slate-900">Upload bukti transfer</h3>
            <button type="button" data-modal-close class="grid h-8 w-8 place-items-center rounded-lg text-slate-400 hover:bg-slate-100">
                <x-icon name="x" :w="18" :h="18" />
            </button>
        </div>

        <form method="POST" action="{{ route('payments.store') }}" enctype="multipart/form-data" class="space-y-4 px-5 py-4">
            @csrf
            <input type="hidden" name="period_id" value="{{ $period->id }}">

            <div class="rounded-xl bg-brand-50 px-3.5 py-3 text-sm text-brand-900 ring-1 ring-brand-100">
                <p class="font-semibold">{{ $period->label }}</p>
                <p class="mt-1 text-xs text-brand-800/80">
                    Transfer ke <b>{{ $bank['bank_name'] }}</b> {{ $bank['account_number'] }} a.n. {{ $bank['account_holder'] }}
                </p>
            </div>

            <div>
                <label class="label" for="amount">Nominal transfer</label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-slate-400">Rp</span>
                    <input id="amount" name="amount" type="number" min="1000" step="1000" value="{{ old('amount', $period->amount) }}" required class="input pl-9">
                </div>
                <p class="mt-1 text-xs text-slate-400">Tagihan: {{ rp($period->amount) }}</p>
                @error('amount')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="label" for="proof">Foto / PDF bukti transfer</label>
                <label for="proof" class="flex cursor-pointer flex-col items-center justify-center gap-1 rounded-xl border-2 border-dashed border-slate-200 bg-slate-50 px-4 py-5 text-center transition hover:border-brand-300 hover:bg-brand-50/40">
                    <x-icon name="upload" :w="22" :h="22" class="text-slate-400" />
                    <span class="text-sm font-medium text-slate-600" data-file-label>Pilih file bukti</span>
                    <span class="text-[11px] text-slate-400">JPG, PNG, WEBP, atau PDF • maks 8 MB</span>
                    <input id="proof" name="proof" type="file" accept="image/*,application/pdf" class="sr-only" data-file-input>
                </label>
                @error('proof')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="label" for="note">Catatan <span class="font-normal text-slate-400">(opsional)</span></label>
                <input id="note" name="note" type="text" value="{{ old('note') }}" placeholder="mis. transfer dari BCA a.n. Budi" class="input">
            </div>

            <div class="flex gap-2 pt-1">
                <button type="button" data-modal-close class="btn-ghost flex-1">Batal</button>
                <button type="submit" class="btn-primary flex-1">Kirim bukti</button>
            </div>
        </form>
    </div>
</div>
