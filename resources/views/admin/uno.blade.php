<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Uno - Taxi DUE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @include('admin.partials.pwa-head')
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar-link:hover { background-color: rgba(59, 130, 246, 0.05); color: #3B82F6; }
        .glass-effect { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="bg-[#F3F4F6] text-slate-800 pb-20 md:pb-0">

    <div class="min-h-screen flex relative">
        <!-- Overlay for mobile -->
        <div id="sidebar-overlay" class="fixed inset-0 bg-slate-900/50 z-20 hidden lg:hidden backdrop-blur-sm transition-opacity opacity-0"></div>

        <!-- Sidebar -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-30 w-64 bg-white border-r border-gray-200 flex flex-col transform -translate-x-full lg:relative lg:translate-x-0 transition-transform duration-300 ease-in-out shadow-2xl lg:shadow-none">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-xl font-bold text-slate-900 flex items-center">
                    <span class="bg-blue-600 text-white p-2 rounded-lg mr-2"><i class="fas fa-taxi text-sm"></i></span>
                    Taxi<span class="text-blue-600">UNO</span>
                </h2>
            </div>
            <nav class="flex-1 p-4 space-y-2 mt-4">
                <a href="{{ route('admin.uno') }}" class="sidebar-link flex items-center p-3 rounded-xl text-blue-600 bg-blue-50 font-semibold transition-all">
                    <i class="fas fa-th-large mr-3 w-5"></i> Dashboard
                </a>
                <a href="{{ route('admin.due') }}" class="sidebar-link flex items-center p-3 rounded-xl text-slate-500 transition-all hover:text-red-600">
                    <i class="fas fa-taxi mr-3 w-5 text-red-500"></i> Taxi DUE
                </a>
                <a href="{{ route('news.index') }}" class="sidebar-link flex items-center p-3 rounded-xl text-slate-500 transition-all hover:text-emerald-600">
                    <i class="fas fa-newspaper mr-3 w-5 text-emerald-500"></i> Actualités
                </a>
            </nav>
            <div class="p-4 border-t border-gray-100">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center p-3 text-slate-500 hover:text-red-600 w-full">
                        <i class="fas fa-sign-out-alt mr-3"></i> Déconnexion
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 lg:ml-0">
            <!-- Top Header -->
            <header class="bg-white border-b border-gray-200 px-4 py-3 lg:px-6 lg:py-4 sticky top-0 z-10 glass-effect">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <button id="sidebar-toggle" class="lg:hidden p-2 rounded-lg hover:bg-gray-100">
                            <i class="fas fa-bars text-slate-600"></i>
                        </button>
                        <h1 class="text-xl lg:text-2xl font-bold text-slate-900">
                            Tableau de Bord <span class="text-blue-600">Uno</span>
                        </h1>
                    </div>
                    <div class="flex items-center space-x-3">
                        <span class="text-sm text-slate-500 hidden sm:inline">
                            Admin: {{ session('admin_name') }}
                        </span>
                        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white text-sm font-bold">
                            {{ strtoupper(substr(session('admin_name'), 0, 1)) }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="p-4 lg:p-6">
                <div class="max-w-7xl mx-auto">
                    <!-- Welcome Section -->
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-2xl p-6 mb-6 text-white">
                        <h2 class="text-2xl font-bold mb-2">Bienvenue dans Taxi Uno</h2>
                        <p class="opacity-90">Module d'administration pour la gestion des services Uno</p>
                    </div>

                    <!-- Stats Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                        <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-slate-500 mb-1">Total Courses</p>
                                    <p class="text-2xl font-bold text-slate-900">0</p>
                                </div>
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-taxi text-blue-600"></i>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-slate-500 mb-1">En Cours</p>
                                    <p class="text-2xl font-bold text-blue-600">0</p>
                                </div>
                                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-clock text-green-600"></i>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-slate-500 mb-1">Terminées</p>
                                    <p class="text-2xl font-bold text-slate-900">0</p>
                                </div>
                                <div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-check text-emerald-600"></i>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-slate-500 mb-1">Revenus</p>
                                    <p class="text-2xl font-bold text-slate-900">0€</p>
                                </div>
                                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-euro-sign text-yellow-600"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Info Section -->
                    <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
                        <h3 class="text-lg font-semibold text-slate-900 mb-4">Informations</h3>
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="flex items-start">
                                <i class="fas fa-info-circle text-blue-600 mt-1 mr-3"></i>
                                <div>
                                    <h4 class="font-semibold text-blue-900 mb-2">Module Taxi Uno</h4>
                                    <p class="text-blue-800 text-sm">
                                        Ce module est en cours de développement. Il permettra de gérer les réservations du service Taxi Uno 
                                        avec des fonctionnalités spécifiques adaptées à ce service.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Mobile Navigation -->
    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 z-50 flex lg:hidden justify-around items-center pt-2 pb-safe-offset-2 px-1 shadow-[0_-4px_15px_rgba(0,0,0,0.05)]">
        <a href="{{ route('admin.all') }}" class="flex flex-col items-center p-2 text-slate-400 hover:text-purple-600">
            <i class="fas fa-globe text-xl mb-1"></i>
            <span class="text-[10px]">Général</span>
        </a>
        <a href="{{ route('admin.due') }}" class="flex flex-col items-center p-2 text-slate-400 hover:text-red-600">
            <i class="fas fa-taxi text-xl mb-1"></i>
            <span class="text-[10px]">Due</span>
        </a>
        <a href="{{ route('admin.uno') }}" class="flex flex-col items-center p-2 text-blue-600 font-bold">
            <i class="fas fa-taxi text-xl mb-1"></i>
            <span class="text-[10px]">Uno</span>
        </a>
        <a href="{{ route('news.index') }}" class="flex flex-col items-center p-2 text-slate-400 hover:text-emerald-600">
            <i class="fas fa-newspaper text-xl mb-1"></i>
            <span class="text-[10px]">Actualités</span>
        </a>
    </nav>

    <script>
        // Sidebar toggle for mobile
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebar-overlay');

        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
            sidebarOverlay.classList.toggle('hidden');
            sidebarOverlay.classList.toggle('opacity-0');
        });

        sidebarOverlay.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            sidebarOverlay.classList.add('hidden');
            sidebarOverlay.classList.add('opacity-0');
        });
    </script>
</body>
</html>
