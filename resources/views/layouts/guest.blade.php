<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Helavio') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#F4F8F7] text-[#0F2623]">
    <x-page-transition />
    <div class="min-h-screen flex flex-col justify-center items-center px-5 py-10 bg-[#F4F8F7]">
        <div class="mb-6">
            <a href="{{ route('home') }}" class="font-brand text-[26px] leading-none text-[#0B6357] tracking-tight">
                Helavio
            </a>
        </div>

        <div class="w-full sm:max-w-[440px] bg-white rounded-[20px] p-7 sm:p-9 overflow-hidden">
            {{ $slot }}
        </div>

        <p class="mt-6 text-[12px] text-[#6E8580]">
            &copy; {{ date('Y') }} Helavio Indonesia
        </p>
    </div>
</body>
</html>
