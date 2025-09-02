<!DOCTYPE html>
<html lang="ja">

<head>
    <title>@yield('title', 'テンプレート')</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="@yield('description')">
    <link rel="canonical" href="@yield('canonical_url', url()->current())">
    <link rel="index" title="テンプレート" href="{{ url('/') }}">

    {{-- 本番環境以外は検索エンジンにインデックスさせない --}}
    @if (config('app.env') === 'production')
        @yield('robots')
    @else
        <meta name="robots" content="noindex">
    @endif

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @if (config('app.env') === 'production')
        {{-- TODO: Googleタグを追加 --}}
    @endif

    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    <link href="https://use.fontawesome.com/releases/v5.15.1/css/all.css" rel="stylesheet">
    @yield('css')
</head>

<body>
    <div class="page-wrap">
        @include('layouts.header')

        @yield('content')

        @include('layouts.footer')
    </div>
</body>

</html>
