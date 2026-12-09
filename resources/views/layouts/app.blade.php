<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kas Anak Magang')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=2">
</head>
<body class="min-h-screen">
    @include('partials.nav')

    @if (session('status'))
        <div class="mx-auto max-w-6xl px-4 pt-4">
            <div class="rounded-xl bg-emerald-50 px-4 py-2.5 text-sm font-medium text-emerald-700 ring-1 ring-emerald-100">{{ session('status') }}</div>
        </div>
    @endif
    @if ($errors->any())
        <div class="mx-auto max-w-6xl px-4 pt-4">
            <div class="rounded-xl bg-rose-50 px-4 py-2.5 text-sm font-medium text-rose-700 ring-1 ring-rose-100">{{ $errors->first() }}</div>
        </div>
    @endif

    @yield('content')

    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
