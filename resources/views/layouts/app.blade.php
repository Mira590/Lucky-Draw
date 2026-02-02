<!DOCTYPE html>
<html>
<head>
    <title>AZIZI Bank AziPay Lucky Draw System</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f5f7fa; }
        .card { box-shadow: 0 4px 10px rgba(51, 19, 237, 0.1); }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-blue mb-4" style="   background-color: #042a63;">
    <div class="container">
        <a class="navbar-brand" href="/">🎯 AZIZI Bank Azipay Lucky Draw</a>
    </div>
</nav>

<div class="container">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
@yield('scripts')

</body>
</html>
