<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen antialiased bg-[#155592] text-zinc-900 selection:bg-[#FA7268] selection:text-white relative overflow-x-hidden font-sans">
        {{-- Wallpaper Background --}}
        <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none" aria-hidden="true">
            <img src="{{ asset('images/wallpaper.png') }}" alt="" class="absolute inset-0 h-full w-full object-cover" />
        </div>

        <main class="min-h-screen flex items-center justify-center p-4 sm:p-6">
            {{ $slot }}
        </main>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
