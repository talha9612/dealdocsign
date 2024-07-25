<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ env('APP_NAME') }} - @stack('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.styles')
    @stack('styles')
</head>

<body>
    <div class="loader" style="display: none;"></div>
    @include('partials.navbar')
    @include('partials.sidebar')
    <div class="main-content">
        @yield('content')
    </div>
    @include('partials.scripts')
    @stack('scripts')
</body>

</html>
