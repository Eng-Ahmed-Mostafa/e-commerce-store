<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page not found - {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('favicon/favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon/favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon/apple-touch-icon.png') }}">
    <link rel="stylesheet" href="{{ asset('asset_user/css/style.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('asset_user/css/custom.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('asset_user/css/theme.css') }}" type="text/css" />
</head>

<body>
    <main class="pt-90">
        <section class="container" style="max-width: 720px; margin: 0 auto; padding: 80px 20px; text-align: center;">
            <h2 class="page-title">We could not find that page</h2>
            <p class="notice">The page you asked for does not exist, or the item was removed.</p>
            <div style="display: flex; gap: 12px; justify-content: center; margin-top: 24px;">
                <a href="{{ route('home') }}" class="btn btn-dark">Go to the home page</a>
                <a href="{{ route('shop') }}" class="btn btn-outline-dark">Browse the shop</a>
            </div>
        </section>
    </main>
</body>

</html>
