<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="antialiased bg-slate-100 text-slate-900">
    <div class="min-h-screen flex">
        @include('components.sidebar')

        <div class="flex-1 flex flex-col min-w-0">
            @include('components.navbar')

            <main class="flex-1 overflow-y-auto">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8 pb-24 lg:pb-8">
                    @include('components.flash')

                    @isset($header)
                        <div class="mb-6 pb-4 border-b border-slate-200/80">
                            {{ $header }}
                        </div>
                    @endisset

                    @hasSection('page_header')
                        <div class="mb-6">
                            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">@yield('page_header')</h1>
                            @hasSection('page_subheader')
                                <p class="mt-1 text-sm text-slate-600">@yield('page_subheader')</p>
                            @endif
                        </div>
                    @endif

                    @hasSection('content')
                        @yield('content')
                    @else
                        {{ $slot }}
                    @endif
                </div>
            </main>

            <footer class="shrink-0 border-t border-slate-200/80 bg-white/80 backdrop-blur px-4 py-3">
                <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                    <span>{{ config('app.name') }} · Inventaire</span>
                    <span>API <code class="rounded bg-slate-100 px-1.5 py-0.5 text-slate-700">/api</code></span>
                </div>
            </footer>
        </div>
    </div>
</body>
</html>
