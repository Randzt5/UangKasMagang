@php
    $u = $m['user'];
    $isSelf = $u->id === $viewer->id;
    $canVerify = $viewer->isAdmin() && $m['state'] === 'pending' && $m['payment'];
    $canRemind = $viewer->isAdmin() && in_array($m['state'], ['none', 'rejected'], true) && valid_phone($u->phone);
    $reminder = '';
    if ($canRemind) {
        $lines = [
            "Halo {$u->name}, ini pengingat iuran kas {$groupName} periode {$period->label}.",
            '',
            'Nominal: '.rp($m['amount']),
            $m['state'] === 'rejected'
                ? 'Bukti transfer sebelumnya ditolak'.($m['rejectReason'] ? ": {$m['rejectReason']}" : '').'. Mohon upload ulang bukti yang benar.'
                : 'Kamu belum tercatat lunas untuk periode ini.',
            '',
            "Silakan transfer ke {$bank['bank_name']} {$bank['account_number']} a.n. {$bank['account_holder']}, lalu upload bukti di website kas. Terima kasih!",
        ];
        $reminder = implode("\n", $lines);
    }
    $showActions = $canVerify || $canRemind || ($isSelf && in_array($m['state'], ['none', 'rejected'], true)) || ($isSelf && $m['state'] === 'pending');
@endphp
<div class="card flex flex-col gap-3 p-4 transition hover:shadow-md">
    <div class="flex items-center gap-3">
        <div class="grid h-10 w-10 shrink-0 place-items-center rounded-full text-xs font-bold {{ avatar_color($u->id) }}">
            {{ initials($u->name) }}
        </div>
        <div class="min-w-0 flex-1">
            <div class="flex items-center gap-1.5">
                <span class="truncate text-sm font-semibold text-slate-900">{{ $u->name }}</span>
                @if ($u->role === 'admin')
                    <span class="rounded bg-brand-50 px-1.5 py-0.5 text-[10px] font-bold text-brand-700 ring-1 ring-brand-100">Admin</span>
                @endif
                @if ($isSelf)
                    <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-bold text-slate-600">Kamu</span>
                @endif
            </div>
            <div class="text-xs text-slate-500">{{ rp($m['amount']) }} / bulan</div>
        </div>
        <x-status :state="$m['state']" />
    </div>

    @if ($m['state'] === 'approved')
        <p class="flex items-center gap-1.5 text-xs font-medium text-emerald-600">
            <x-icon name="check" :w="14" :h="14" />
            Terverifikasi · total setor {{ rp($m['totalPaidAllTime']) }}
        </p>
    @endif

    @if ($m['state'] === 'rejected' && $m['rejectReason'])
        <p class="rounded-lg bg-rose-50 px-2.5 py-2 text-xs text-rose-700 ring-1 ring-rose-100">Ditolak: {{ $m['rejectReason'] }}</p>
    @endif

    @if ($m['state'] === 'pending' && ! $canVerify)
        <p class="text-xs font-medium text-amber-600">Menunggu verifikasi admin</p>
    @endif

    @if ($showActions)
        <div class="mt-auto flex flex-wrap items-center gap-2 pt-1">
            @if ($canVerify)
                @include('partials.verify-actions', ['paymentId' => $m['payment']->id, 'compact' => true])
            @endif
            @if ($canRemind)
                <a href="{{ wa_href($u->phone, $reminder) }}" target="_blank" rel="noreferrer"
                   class="btn-ghost btn-sm !text-emerald-700 hover:!bg-emerald-50" title="Tagih {{ $u->name }} via WhatsApp">
                    <x-icon name="chat" :w="14" :h="14" />
                    Tagih via WA
                </a>
            @endif
            @if ($isSelf && in_array($m['state'], ['none', 'rejected'], true))
                <button type="button" data-modal-open="upload-modal" class="btn-primary btn-sm">
                    <x-icon name="upload" :w="14" :h="14" />
                    {{ $m['state'] === 'rejected' ? 'Upload ulang' : 'Upload bukti' }}
                </button>
            @endif
            @if ($isSelf && $m['state'] === 'pending' && $m['payment'])
                <form method="POST" action="{{ route('payments.destroy', $m['payment']->id) }}" data-confirm="Batalkan pengajuan bukti transfer ini?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-ghost btn-sm !text-rose-600 hover:!bg-rose-50">
                        <x-icon name="trash" :w="14" :h="14" />
                        Batalkan
                    </button>
                </form>
            @endif
        </div>
    @endif
</div>
