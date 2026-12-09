<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $publicTitle }} - Sistem Informasi Geografis</title>
    <meta name="description" content="Sistem Informasi Pemetaan dan Direktori UMKM Kelurahan Dermo, Kecamatan Mojoroto, Kota Kediri.">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-kelurahan-dermo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/inertia.jsx'])
    <x-inertia::head />
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif-title { font-family: 'Playfair Display', Georgia, serif; }
        #app { display: contents; }
    </style>
</head>
<body class="flex flex-col min-h-screen bg-slate-50/50 text-slate-800 antialiased selection:bg-blue-600 selection:text-white">
    <x-inertia::app />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
</body>
</html>
