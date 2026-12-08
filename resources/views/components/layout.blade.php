@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title . ' - Verso' : 'Verso' }}</title>
    @fonts
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>

<body>
    <div class="shell">
        <header class="running-head">
            <a class="running-head__title" href="{{ route('home') }}">Verso</a>

            <nav class="running-head__nav" aria-label="{{ __('Main') }}">
                <a href="{{ route('home') }}">{{ __('Articles') }}</a>

                @auth
                    <a href="{{ route('articles.create') }}">{{ __('Write') }}</a>

                    @can('viewAny', App\Models\User::class)
                        <a href="{{ route('users.index') }}">{{ __('Users') }}</a>
                    @endcan

                    <a href="{{ route('users.show', auth()->user()) }}">{{ auth()->user()->name }}</a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="link-button">{{ __('Sign out') }}</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">{{ __('Sign in') }}</a>
                @endauth
            </nav>
        </header>

        <main class="spread">
            @if (session('status'))
                <div class="status spread__text" role="status">
                    <p>{{ session('status') }}</p>
                    <button type="button" class="status__close" data-dismiss
                        aria-label="{{ __('Close message') }}">&times;</button>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>

</html>
