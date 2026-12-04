<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title }} | Lending Demo</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <header class="app-header">
            <div class="app-header-inner">
                <a class="brand" href="{{ route('loans.index') }}">Lending Demo</a>

                <nav aria-label="Main navigation">
                    <a href="{{ route('debtors.index') }}" @if (request()->routeIs('debtors.*')) aria-current="page" @endif>Debtors</a>
                    <a href="{{ route('loans.index') }}" @if (request()->routeIs('loans.*') || request()->is('/')) aria-current="page" @endif>Loans</a>
                </nav>
            </div>
        </header>

        <main class="app-main">
            {{ $slot }}
        </main>
    </body>
</html>
