@extends('layouts.app')

@section('title', 'Anggota · Kas Anak Magang')

@section('content')
<main class="mx-auto max-w-5xl px-4 py-6">
    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Anggota</h1>
                <p class="mt-0.5 text-sm text-slate-500">{{ count($members) }} orang · iuran {{ $period->label }} sebesar {{ rp($period->amount) }}</p>
            </div>
            <button type="button" data-modal-open="add-member-modal" class="btn-primary">
                <x-icon name="user-plus" :w="16" :h="16" />
                Tambah anggota
            </button>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            @foreach ($members as $m)
                @php $u = $m['user']; $isSelf = $u->id === $viewerId; @endphp
                <div class="card p-4">
                    <div class="flex items-start gap-3">
                        <div class="grid h-11 w-11 shrink-0 place-items-center rounded-full text-xs font-bold {{ avatar_color($u->id) }}">
                            {{ initials($u->name) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="truncate text-sm font-semibold text-slate-900">{{ $u->name }}</span>
                                @if ($u->role === 'admin')
                                    <span class="rounded bg-brand-50 px-1.5 py-0.5 text-[10px] font-bold text-brand-700 ring-1 ring-brand-100">Admin</span>
                                @endif
                                @if ($isSelf)
                                    <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-bold text-slate-600">Kamu</span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-400">&#64;{{ $u->username }}{{ $u->phone ? ' · '.$u->phone : '' }}</p>
                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                <x-status :state="$m['state']" />
                                <span class="text-xs text-slate-500">Total setor {{ rp($m['totalPaidAllTime']) }}</span>
                            </div>
                        </div>
                        <div class="flex shrink-0 items-center gap-1">
                            <a href="{{ route('members.show', $u->id) }}" class="grid h-8 w-8 place-items-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-brand-600" title="Lihat detail">
                                <x-icon name="eye" :w="16" :h="16" />
                            </a>
                            <button type="button" data-toggle="edit-{{ $u->id }}" class="grid h-8 w-8 place-items-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700" title="Edit">
                                <x-icon name="pencil" :w="16" :h="16" />
                            </button>
                            @if (! $isSelf)
                                <form method="POST" action="{{ route('members.destroy', $u->id) }}" data-confirm="Hapus anggota {{ $u->name }}? Semua data setorannya juga akan terhapus.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="grid h-8 w-8 place-items-center rounded-lg text-slate-400 transition hover:bg-rose-50 hover:text-rose-600" title="Hapus">
                                        <x-icon name="trash" :w="16" :h="16" />
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <div id="edit-{{ $u->id }}" class="mt-3 hidden">
                        <form method="POST" action="{{ route('members.update', $u->id) }}" class="space-y-3 border-t border-slate-100 pt-3">
                            @csrf
                            @method('PUT')
                            <p class="text-sm font-semibold text-slate-800">Edit anggota</p>
                            <div class="grid gap-2.5 sm:grid-cols-2">
                                <div>
                                    <label class="label">Nama</label>
                                    <input class="input" name="name" value="{{ $u->name }}" required>
                                </div>
                                <div>
                                    <label class="label">Username</label>
                                    <input class="input" name="username" value="{{ $u->username }}" required>
                                </div>
                                <div>
                                    <label class="label">Peran</label>
                                    <select class="input" name="role">
                                        <option value="member" @selected($u->role === 'member')>Anggota</option>
                                        <option value="admin" @selected($u->role === 'admin')>Admin</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="label">No. WhatsApp</label>
                                    <input class="input" name="phone" value="{{ $u->phone }}" placeholder="mis. 08123456789">
                                </div>
                                <div>
                                    <label class="label">Password baru (opsional)</label>
                                    <input class="input" type="text" name="password" placeholder="biarkan kosong jika tetap">
                                </div>
                            </div>
                            <div class="flex justify-end gap-2">
                                <button type="button" data-toggle="edit-{{ $u->id }}" class="btn-ghost btn-sm">Batal</button>
                                <button type="submit" class="btn-primary btn-sm">
                                    <x-icon name="check" :w="14" :h="14" />
                                    Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</main>

<div id="add-member-modal" class="fixed inset-0 z-50 hidden items-end justify-center bg-slate-900/50 p-0 backdrop-blur-sm sm:items-center sm:p-4">
    <div class="absolute inset-0" data-modal-close></div>
    <div class="relative z-10 w-full max-w-lg rounded-t-2xl bg-white shadow-xl sm:rounded-2xl">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5">
            <h3 class="text-base font-bold text-slate-900">Tambah anggota</h3>
            <button type="button" data-modal-close class="grid h-8 w-8 place-items-center rounded-lg text-slate-400 hover:bg-slate-100">
                <x-icon name="x" :w="18" :h="18" />
            </button>
        </div>
        <form method="POST" action="{{ route('members.store') }}" class="space-y-3 px-5 py-4">
            @csrf
            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label class="label">Nama lengkap</label>
                    <input class="input" name="name" value="{{ old('name') }}" placeholder="mis. Budi Santoso" required>
                </div>
                <div>
                    <label class="label">Username</label>
                    <input class="input" name="username" value="{{ old('username') }}" placeholder="mis. budi" required>
                </div>
                <div>
                    <label class="label">Password awal</label>
                    <input class="input" name="password" placeholder="minimal 5 karakter" required>
                </div>
                <div>
                    <label class="label">No. WhatsApp (opsional)</label>
                    <input class="input" name="phone" value="{{ old('phone') }}" placeholder="mis. 08123456789">
                </div>
                <div>
                    <label class="label">Peran</label>
                    <select class="input" name="role">
                        <option value="member">Anggota</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-1">
                <button type="button" data-modal-close class="btn-ghost btn-sm">Batal</button>
                <button type="submit" class="btn-primary btn-sm">Simpan anggota</button>
            </div>
        </form>
    </div>
</div>
@endsection
