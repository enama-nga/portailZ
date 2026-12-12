<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Portail Z')</title>

    @vite(['resources/css/app.css', 'resources/css/datatables.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="min-h-screen flex flex-col bg-gray-50 dark:bg-neutral-900">
    <header class=" ">
        @include('layouts.nav')
    </header>
    <div class="flex-grow">
        @yield('content')
    </div>

    @include('layouts.footer')

     @livewireScripts
    @stack('scripts')

</body>

</html>
