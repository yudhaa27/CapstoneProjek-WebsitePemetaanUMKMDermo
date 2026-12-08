<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $adminTitle ?? 'Dashboard Pengelola' }} - SIG Pemetaan UMKM Dermo</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-kelurahan-dermo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/inertia.jsx'])
    <x-inertia::head />
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        #app { display: contents; }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-full flex flex-col md:flex-row">
    <x-inertia::app />
</body>
</html>
