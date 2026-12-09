@php
    $navUser = auth()->user();
    $pending = $navUser && $navUser->isAdmin() ? \App\Support\Kas::pendingCount() : 0;
@endphp
<header class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/80 backdrop-blur-md">
    <div class="mx-auto flex max-w-6xl items-center gap-3 px-4 py-2.5">
        <a href="{{ route('dashboard') }}" class="flex shrink-0 items-center gap-2">
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 text-sm font-bold text-white shadow-sm">K</span>
            <span class="hidden text-sm font-bold tracking-tight text-slate-800 sm:block">Kas Magang</span>
        </a>

        <nav class="ml-1 flex flex-1 items-center gap-0.5 overflow-x-auto">
            @php
                $links = [
                    ['route' => 'dashboard', 'href' => route('dashboard'), 'label' => 'Dashboard', 'icon' => 'dashboard', 'active' => request()->routeIs('dashboard')],
                    ['route' => 'history.index', 'href' => route('history.index'), 'label' => 'Riwayat', 'icon' => 'history', 'active' => request()->routeIs('history.*')],
                ];
                if ($navUser && $navUser->isAdmin()) {
                    $links[] = ['route' => 'members.index', 'href' => route('members.index'), 'label' => 'Anggota', 'icon' => 'users', 'active' => request()->routeIs('members.*')];
                    $links[] = ['route' => 'settings.index', 'href' => route('settings.index'), 'label' => 'Pengaturan', 'icon' => 'settings', 'active' => request()->routeIs('settings.*')];
                }
            @endphp
            @foreach ($links as $l)
                <a href="{{ $l['href'] }}"
                   class="relative flex items-center gap-1.5 whitespace-nowrap rounded-lg px-2.5 py-2 text-sm font-medium transition {{ $l['active'] ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-100' }}">
                    <x-icon :name="$l['icon']" :w="17" :h="17" />
                    <span class="hidden sm:inline">{{ $l['label'] }}</span>
                    @if ($l['route'] === 'history.index' && $pending > 0)
                        <span class="ml-0.5 grid h-4 min-w-[1rem] place-items-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white">{{ $pending }}</span>
                    @endif
                </a>
            @endforeach
        </nav>

        @if ($navUser)
            <div class="flex shrink-0 items-center gap-1.5">
                <a href="{{ route('account.index') }}" class="flex items-center gap-2 rounded-xl px-1 py-1 transition hover:bg-slate-100" title="Akun saya">
                    <div class="hidden text-right leading-tight md:block">
                        <div class="max-w-[12rem] truncate text-sm font-semibold text-slate-800">{{ $navUser->name }}</div>
                        <div class="text-[11px] text-slate-500">{{ $navUser->isAdmin() ? 'Admin' : 'Anggota' }}</div>
                    </div>
                    <div class="grid h-9 w-9 place-items-center rounded-full text-xs font-bold {{ avatar_color($navUser->id) }}" title="{{ $navUser->name }}">
                        {{ initials($navUser->name) }}
                    </div>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="grid h-9 w-9 place-items-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-rose-600" title="Keluar">
                        <x-icon name="logout" :w="18" :h="18" />
                    </button>
                </form>
            </div>
        @endif
    </div>
</header>
