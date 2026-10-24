@props(['title' => config('app.name')])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<x-header :title="$title" />
<body class="bg-light">
    <x-nav />

    <main class="container">
        {{ $slot }}
    </main>
</body>
</html>