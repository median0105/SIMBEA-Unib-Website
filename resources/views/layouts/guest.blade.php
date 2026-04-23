<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SIMBEST') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    <div class="sim-shell flex items-center justify-center">
        <section class="sim-login-bg relative flex min-h-screen w-full items-center justify-center overflow-hidden border border-[#2a2a2a] px-6 py-10 md:m-5 md:min-h-[calc(100vh-40px)] md:px-10">
            <div class="mx-auto flex w-full max-w-[420px] flex-col items-center justify-center text-center text-white">
                <x-application-logo class="h-24 w-24" />
                <p class="mt-4 text-[11px] font-bold uppercase tracking-[0.22em]">SIMBEST</p>
                <p class="text-[10px] uppercase tracking-[0.12em] text-white/85">Universitas Bengkulu</p>

                <div class="mt-8 w-full max-w-[320px]">
                    {{ $slot }}
                </div>
            </div>
        </section>
    </div>
</body>
</html>
