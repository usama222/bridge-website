<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Hello Transport Bridge') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/bridge.css') }}">
    <style>
        .form-error-box{
            margin: 0 0 16px;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid rgba(248,113,113,.35);
            background: rgba(248,113,113,.12);
            color: #ffd9d9;
            font-weight: 600;
        }
    </style>
</head>
<body data-open-modal="{{ session('open_modal') }}">
    @yield('content')
    <script src="{{ asset('assets/js/bridge.js') }}"></script>
</body>
</html>
