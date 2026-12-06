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
        <div class="min-h-screen bg-transparent">
            @isset($header)
                <header class="bg-white border-b border-[#DCE8E5]">
                    <div class="max-w-[1200px] mx-auto py-5 px-4 sm:px-6 lg:px-0">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main>
                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </body>
</html>
