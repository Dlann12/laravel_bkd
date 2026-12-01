<!DOCTYPE html>
<html lang="en">
<head>
    @include ('navbar')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TES BKD</title>
</head>
<body>
    @include ('layout')
    @yield('layout')    
    
</body>
@stack('scripts')
@push('scripts')
<script src="{{ asset('js/app.js') }}"></script>
@endpush
</html>