<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <link rel="stylesheet" href="{{ asset('css/custom.css') }}">

    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>

        

        @section('scripts')
            <script>
            let page = 2;
            let loading = false;
            let hasMore = true;

            window.addEventListener('scroll', () => {
                if (!hasMore || loading) return;

                if (window.innerHeight + window.scrollY >= document.body.offsetHeight - 120) {
                    loading = true;

                    fetch("{{ route('posts.load') }}?page=" + page)
                        .then(res => {
                            if (res.status === 204) {
                                hasMore = false;
                                return '';
                            }
                            return res.text();
                        })
                        .then(html => {
                            if (html.trim() !== '') {
                                document.getElementById('post-list')
                                    .insertAdjacentHTML('beforeend', html);
                                page++;
                            }
                            loading = false;
                        })
                        .catch(() => loading = false);
                }
            });
            </script>
            @endsection
    </body>
</html>
