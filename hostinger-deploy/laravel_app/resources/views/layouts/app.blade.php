<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Cache Control Tags -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    
    <title>@yield('title', 'Taxi DUE - Votre taxi à Villerupt et Thionville')</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ file_exists(public_path('css/style.css')) ? filemtime(public_path('css/style.css')) : '1.0' }}">
    @yield('styles')
</head>
<body>
    @yield('content')
    <script>
        // Force le rechargement si la page est en cache
        (function() {
            const version = '{{ date("Y-m-d-H-i") }}';
            const storedVersion = localStorage.getItem('page-version');
            
            if (storedVersion !== version) {
                localStorage.setItem('page-version', version);
                // Force le rechargement si la version est différente
                if (storedVersion && window.performance && window.performance.navigation.type !== 1) {
                    window.location.reload(true);
                }
            }
        })();
    </script>
    <script src="{{ asset('js/main.js') }}?v={{ file_exists(public_path('js/main.js')) ? filemtime(public_path('js/main.js')) : '1.0' }}&t={{ date('Y-m-d-H-i') }}"></script>
    @yield('scripts')
</body>
</html>
