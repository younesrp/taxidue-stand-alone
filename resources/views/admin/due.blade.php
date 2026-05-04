<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Admin - Taxi DUE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @include('admin.partials.pwa-head')
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar-link:hover { background-color: rgba(220, 20, 60, 0.05); color: #DC143C; }
        .glass-effect { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); }
        .table-row-hover:hover { background-color: #fdfdfd; transform: scale(1.001); transition: all 0.2s; }
    </style>
</head>
<body class="bg-[#F3F4F6] text-slate-800 pb-20 md:pb-0">

    <div class="min-h-screen flex relative">
        <!-- Premium Notification Banner -->
        <div id="flash-notification" class="fixed top-4 left-4 right-4 z-[100] transform -translate-y-[150%] transition-all duration-700 ease-in-out pointer-events-none">
            <div class="max-w-md mx-auto bg-white/95 backdrop-blur-md border border-red-100 p-4 rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.12)] flex items-center pointer-events-auto">
                <div class="h-12 w-12 bg-red-600 rounded-xl flex items-center justify-center shadow-lg shadow-red-200 mr-4 flex-shrink-0">
                    <img src="/image/image2.png" alt="Logo" class="h-9 w-9 object-contain">
                </div>
                <div class="flex-1 min-w-0">
                    <h4 class="font-black text-slate-900 text-[11px] tracking-widest uppercase opacity-70">Taxi DUE • Direct</h4>
                    <p id="flash-message" class="text-slate-800 text-sm truncate font-bold">Nouvelle course reçue !</p>
                </div>
                <button onclick="window.location.href='/admin/due'" class="ml-4 bg-red-600 text-white px-5 py-2.5 rounded-xl font-bold text-xs shadow-md hover:bg-red-700 transition-colors">
                    VOIR
                </button>
            </div>
        </div>
        <!-- Overlay for mobile -->
        <div id="sidebar-overlay" class="fixed inset-0 bg-slate-900/50 z-20 hidden lg:hidden backdrop-blur-sm transition-opacity opacity-0"></div>

        <!-- Sidebar -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-30 w-64 bg-white border-r border-gray-200 flex flex-col transform -translate-x-full lg:relative lg:translate-x-0 transition-transform duration-300 ease-in-out shadow-2xl lg:shadow-none">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-xl font-bold text-slate-900 flex items-center">
                    <span class="bg-red-600 text-white p-2 rounded-lg mr-2"><i class="fas fa-taxi text-sm"></i></span>
                    Taxi<span class="text-red-600">DUE</span>
                </h2>
            </div>
            <nav class="flex-1 p-4 space-y-2 mt-4">
                <a href="{{ route('admin.due') }}" class="sidebar-link flex items-center p-3 rounded-xl text-red-600 bg-red-50 font-semibold transition-all">
                    <i class="fas fa-th-large mr-3 w-5"></i> Dashboard
                </a>
                <a href="{{ route('admin.due.history') }}" class="sidebar-link flex items-center p-3 rounded-xl text-slate-500 transition-all">
                    <i class="fas fa-calendar-check mr-3 w-5"></i> Historique Total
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

        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-20 bg-white border-b border-gray-200 flex items-center justify-between px-4 sm:px-8 sticky top-0 z-10 glass-effect">
                <div class="flex items-center">
                    <!-- Hamburger removed for Bottom Nav -->
                    <div>
                        <h1 class="text-xl font-bold text-slate-900 truncate max-w-[150px] sm:max-w-xs md:max-w-md">Gestion des Réservations</h1>
                        <p class="text-xs text-slate-400 font-medium uppercase tracking-wider hidden sm:block">Aperçu en temps réel</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-6">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-bold text-slate-700" id="time-display">{{ now()->format('H:i:s') }}</p>
                        <p class="text-xs text-slate-400">{{ now()->format('d M Y') }}</p>
                    </div>
                    <div class="h-10 w-10 bg-slate-100 rounded-full flex items-center justify-center text-slate-500 border border-gray-200">
                        <i class="fas fa-bell"></i>
                    </div>
                    <!-- Bouton Rafraîchir -->
                    <button onclick="window.location.reload()" class="h-10 w-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center border border-blue-200 hover:bg-blue-200 transition-all shadow-sm" title="Rafraîchir">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
            </header>

            <main class="p-8">
                <!-- Bouton Spécial iPhone -->
                <div id="ios-notification-helper" class="hidden mb-6">
                    <button onclick="requestNotificationPermission()" class="w-full bg-indigo-600 text-white p-4 rounded-2xl font-bold flex items-center justify-center shadow-lg animate-bounce">
                        <i class="fas fa-bell mr-3"></i> ACTIVER LES NOTIFICATIONS (IPHONE)
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 relative overflow-hidden group">
                        <div class="absolute right-0 top-0 h-full w-1.5 bg-blue-500"></div>
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-400 uppercase">Total Général</p>
                                <h3 class="text-3xl font-extrabold mt-1">{{ $reservations->count() }}</h3>
                            </div>
                            <div class="h-12 w-12 bg-blue-50 text-blue-500 rounded-xl flex items-center justify-center text-xl">
                                <i class="fas fa-archive"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 relative overflow-hidden group">
                        <div class="absolute right-0 top-0 h-full w-1.5 bg-emerald-500"></div>
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-400 uppercase">Aujourd'hui</p>
                                <h3 class="text-3xl font-extrabold mt-1">{{ $reservations->where('datetime', '>=', now()->startOfDay())->count() }}</h3>
                            </div>
                            <div class="h-12 w-12 bg-emerald-50 text-emerald-500 rounded-xl flex items-center justify-center text-xl">
                                <i class="fas fa-calendar-day"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 relative overflow-hidden group">
                        <div class="absolute right-0 top-0 h-full w-1.5 bg-amber-500"></div>
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-400 uppercase">Semaine</p>
                                <h3 class="text-3xl font-extrabold mt-1">{{ $reservations->where('datetime', '>=', now()->startOfWeek())->count() }}</h3>
                            </div>
                            <div class="h-12 w-12 bg-amber-50 text-amber-500 rounded-xl flex items-center justify-center text-xl">
                                <i class="fas fa-layer-group"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 relative overflow-hidden group">
                        <div class="absolute right-0 top-0 h-full w-1.5 bg-red-600"></div>
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-400 uppercase">Ce Mois</p>
                                <h3 class="text-3xl font-extrabold mt-1">{{ $reservations->where('datetime', '>=', now()->startOfMonth())->count() }}</h3>
                            </div>
                            <div class="h-12 w-12 bg-red-50 text-red-600 rounded-xl flex items-center justify-center text-xl">
                                <i class="fas fa-chart-pie"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-50 flex items-center justify-between bg-white">
                        <div class="flex items-center space-x-2">
                            <span class="h-8 w-1.5 bg-red-600 rounded-full"></span>
                            <h2 class="text-lg font-bold text-slate-800">Dernières Activités</h2>
                        </div>
                        <div class="flex space-x-3">
                            <a href="{{ route('admin.due.export') }}" class="px-4 py-2 bg-slate-50 text-slate-600 rounded-lg text-sm font-semibold border border-gray-100 hover:bg-slate-100 transition-all flex items-center">
                                <i class="fas fa-download mr-2"></i> Exporter
                            </a>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse hidden md:table">
                            <thead>
                                <tr class="bg-slate-50/50 text-slate-400 text-[11px] uppercase tracking-widest font-bold">
                                    <th class="px-6 py-4">ID</th>
                                    <th class="px-6 py-4">Client</th>
                                    <th class="px-6 py-4">Itinéraire</th>
                                    <th class="px-6 py-4">Horaires</th>
                                    <th class="px-6 py-4">Message</th>
                                    <th class="px-6 py-4 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($reservations as $reservation)
                                <tr class="table-row-hover group">
                                    <td class="px-6 py-4">
                                        <span class="font-bold text-slate-400">#{{ $reservation->id }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 rounded-full bg-slate-100 flex items-center justify-center font-bold text-red-600 border border-gray-200">
                                                {{ strtoupper(substr($reservation->name, 0, 1)) }}
                                            </div>
                                            <div class="ml-3">
                                                <p class="text-sm font-bold text-slate-800">{{ $reservation->name }}</p>
                                                <p class="text-xs text-slate-400"><i class="fas fa-phone-alt text-[10px] mr-1"></i> {{ $reservation->phone }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="space-y-1">
                                            <div class="flex items-center text-xs">
                                                <i class="fas fa-circle text-emerald-500 text-[8px] mr-2"></i>
                                                <span class="text-slate-600 truncate max-w-[180px]">{{ $reservation->pickup }}</span>
                                            </div>
                                            <div class="flex items-center text-xs">
                                                <i class="fas fa-location-dot text-red-500 text-[8px] mr-2"></i>
                                                <span class="text-slate-900 font-semibold truncate max-w-[180px]">{{ $reservation->destination }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <p class="font-bold text-slate-800">{{ $reservation->datetime->format('d/m/Y') }}</p>
                                        <p class="text-red-600 font-medium">{{ $reservation->datetime->format('H:i') }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($reservation->message)
                                            <div class="group relative">
                                                <p class="text-xs text-slate-500 italic truncate max-w-[150px]">{{ $reservation->message }}</p>
                                            </div>
                                        @else
                                            <span class="text-[10px] bg-gray-100 px-2 py-1 rounded text-gray-400">N/A</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center space-x-2">
                                            <form action="{{ route('admin.due.status', $reservation->id) }}" method="POST">
                                                @csrf
                                                <select name="status" onchange="this.form.submit()" class="bg-gray-50 border border-gray-200 text-slate-700 text-xs rounded-lg px-2 py-1.5 focus:ring-red-500 focus:border-red-500 font-semibold cursor-pointer">
                                                    <option value="En attente" {{ $reservation->status == 'En attente' ? 'selected' : '' }}>En attente</option>
                                                    <option value="Démarré" {{ $reservation->status == 'Démarré' ? 'selected' : '' }}>Démarré</option>
                                                    <option value="En place" {{ $reservation->status == 'En place' ? 'selected' : '' }}>En place</option>
                                                    <option value="Terminé" {{ $reservation->status == 'Terminé' ? 'selected' : '' }}>Terminé</option>
                                                    <option value="Annulé" {{ $reservation->status == 'Annulé' ? 'selected' : '' }}>Annulé</option>
                                                </select>
                                            </form>
                                            <form action="{{ route('admin.due.destroy', $reservation->id) }}" method="POST" onsubmit="return confirm('Confirmer la suppression complète ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Supprimer" class="h-8 w-8 flex items-center justify-center bg-red-50 text-red-600 rounded-lg hover:bg-red-600 hover:text-white transition-all ml-auto mr-auto">
                                                    <i class="fas fa-trash text-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="py-20 text-center">
                                        <div class="opacity-20 mb-4">
                                            <i class="fas fa-folder-open text-6xl"></i>
                                        </div>
                                        <p class="text-slate-400 font-medium">Aucune donnée disponible</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

<!-- Mobile Cards View -->
<div class="grid grid-cols-1 gap-4 md:hidden p-4">
    @forelse($reservations as $reservation)
    <div class="bg-white border text-slate-800 border-red-100 shadow-sm shadow-red-50 rounded-2xl p-4 flex flex-col relative overflow-hidden">
        <div class="absolute top-0 right-0 w-1.5 h-full bg-red-500"></div>
        <div class="flex justify-between items-start mb-3">
            <div class="flex items-center">
                <div class="h-10 w-10 rounded-xl flex items-center justify-center font-bold text-white shadow-sm bg-red-600">
                    {{ strtoupper(substr($reservation->name, 0, 1)) }}
                </div>
                <div class="ml-3">
                    <p class="text-sm font-bold">{{ $reservation->name }}</p>
                    <p class="text-xs text-slate-500 flex items-center"><i class="fas fa-phone mr-1"></i> {{ $reservation->phone }}</p>
                </div>
            </div>
            <span class="text-[10px] uppercase font-bold px-2 py-1 rounded text-red-600 bg-red-50">{{ $reservation->status }}</span>
        </div>
        <div class="bg-slate-50 rounded-xl p-3 mb-3 text-xs text-slate-600">
            <div class="flex items-start mb-2"><i class="fas fa-map-marker-alt text-emerald-500 mt-0.5 mr-2 w-3"></i> <span class="font-medium truncate max-w-[200px]">{{ $reservation->pickup }}</span></div>
            <div class="flex items-start"><i class="fas fa-flag-checkered text-red-500 mt-0.5 mr-2 w-3"></i> <span class="font-medium truncate max-w-[200px]">{{ $reservation->destination }}</span></div>
        </div>
        <div class="flex items-center justify-between mb-4 border-b border-gray-100 pb-3">
            <div class="text-xs font-bold text-slate-700 flex items-center">
                <i class="far fa-calendar-alt text-red-500 mr-2"></i> {{ $reservation->datetime->format('d/m/Y') }}
            </div>
            <div class="text-xs font-bold text-slate-700 flex items-center">
                <i class="far fa-clock text-red-500 mr-2"></i> {{ $reservation->datetime->format('H:i') }}
            </div>
        </div>
        <div class="flex flex-col space-y-2 mt-auto">
            <div class="flex space-x-2">
                <form action="{{ route('admin.due.status', $reservation->id) }}" method="POST" class="flex-1">
                    @csrf
                    <select name="status" onchange="this.form.submit()" class="w-full bg-slate-50 border border-gray-200 text-slate-700 text-sm rounded-xl px-3 py-2.5 focus:ring-red-500 focus:border-red-500 font-semibold cursor-pointer">
                        <option value="En attente" {{ $reservation->status == 'En attente' ? 'selected' : '' }}>En attente</option>
                        <option value="Démarré" {{ $reservation->status == 'Démarré' ? 'selected' : '' }}>Démarré</option>
                        <option value="En place" {{ $reservation->status == 'En place' ? 'selected' : '' }}>En place</option>
                        <option value="Terminé" {{ $reservation->status == 'Terminé' ? 'selected' : '' }}>Terminé</option>
                        <option value="Annulé" {{ $reservation->status == 'Annulé' ? 'selected' : '' }}>Annulé</option>
                    </select>
                </form>
                <form action="{{ route('admin.due.destroy', $reservation->id) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?')" class="flex-none">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="h-[42px] w-[42px] flex items-center justify-center bg-red-50 text-red-600 rounded-xl hover:bg-red-600 hover:text-white transition-all">
                        <i class="fas fa-trash text-sm"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-2xl p-6 text-center border border-gray-100 col-span-1">
        <div class="opacity-20 mb-3"><i class="fas fa-inbox text-4xl"></i></div>
        <p class="text-slate-400 font-medium text-sm">Aucune réservation</p>
    </div>
    @endforelse
</div>

                </div>
            </main>
        </div>
    </div>

    <script>
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            document.getElementById('time-display').textContent = timeString;
        }
        setInterval(updateTime, 1000);

        // Mobile Menu Toggle
        const btn = document.getElementById('mobile-menu-btn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');

        function toggleMenu() {
            sidebar.classList.toggle('-translate-x-full');
            if (overlay.classList.contains('hidden')) {
                overlay.classList.remove('hidden');
                setTimeout(() => overlay.classList.remove('opacity-0'), 10);
            } else {
                overlay.classList.add('opacity-0');
                setTimeout(() => overlay.classList.add('hidden'), 300);
            }
        }

        if(btn && sidebar && overlay) {
            btn.addEventListener('click', toggleMenu);
            overlay.addEventListener('click', toggleMenu);
        }
    </script>

<!-- Bottom Navigation Bar Mobile -->
<nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 z-50 flex lg:hidden justify-around items-center pt-2 pb-safe-offset-2 px-1 shadow-[0_-4px_15px_rgba(0,0,0,0.05)]">
    <a href="{{ route('admin.due') }}" class="flex flex-col items-center p-2 text-red-600 font-bold">
        <i class="fas fa-th-large text-xl mb-1"></i>
        <span class="text-[10px]">Taxi Due</span>
    </a>
    <a href="{{ route('admin.due.history') }}" class="flex flex-col items-center p-2 text-slate-400 hover:text-slate-600">
        <i class="fas fa-history text-xl mb-1"></i>
        <span class="text-[10px]">Historique</span>
    </a>
    <a href="{{ route('news.index') }}" class="flex flex-col items-center p-2 text-slate-400 hover:text-emerald-600">
        <i class="fas fa-newspaper text-xl mb-1"></i>
        <span class="text-[10px]">Actualités</span>
    </a>
    <form action="{{ route('admin.logout') }}" method="POST" class="inline">
        @csrf
        <button type="submit" class="flex flex-col items-center p-2 text-slate-400 hover:text-red-600">
            <i class="fas fa-sign-out-alt text-xl mb-1"></i>
            <span class="text-[10px]">Sortir</span>
        </button>
    </form>
</nav>

@include('admin.partials.notification-system', ['notifCheckUrl' => route('admin.due.checkNewReservations')])

@include('admin.partials.pwa-script')

</body>
</html>