<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Super Admin - Tous les sites</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @include('admin.partials.pwa-head')
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass-effect { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); }
        .table-row-hover:hover { background-color: #fdfdfd; transform: scale(1.001); transition: all 0.2s; }
        .sidebar-link:hover { background-color: rgba(124, 58, 237, 0.05); color: #7c3aed; }
        .bg-super-admin { background: linear-gradient(135deg, #6d28d9 0%, #4c1d95 100%); }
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
                    <span class="bg-purple-600 text-white p-2 rounded-lg mr-2"><i class="fas fa-crown text-sm"></i></span>
                    Super<span class="text-purple-600">Admin</span>
                </h2>
            </div>
            <nav class="flex-1 p-4 space-y-2 mt-4">
                <a href="{{ route('admin.all') }}" class="sidebar-link flex items-center p-3 rounded-xl text-purple-600 bg-purple-50 font-semibold transition-all">
                    <i class="fas fa-globe mr-3 w-5"></i> Vue d'ensemble
                </a>
                <a href="{{ route('admin.all.history') }}" class="sidebar-link flex items-center p-3 rounded-xl text-slate-500 transition-all">
                    <i class="fas fa-history mr-3 w-5"></i> Historique Total
                </a>
                <a href="{{ route('news.index') }}" class="sidebar-link flex items-center p-3 rounded-xl text-slate-500 transition-all hover:text-emerald-600">
                    <i class="fas fa-newspaper mr-3 w-5 text-emerald-500"></i> Actualités
                </a>
            </nav>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-20 bg-white border-b border-gray-200 flex items-center justify-between px-4 sm:px-8 sticky top-0 z-10 glass-effect">
                <div class="flex items-center">
                    <!-- Hamburger removed for Bottom Nav -->
                    <div>
                        <h1 class="text-xl font-bold text-slate-900 truncate max-w-[150px] sm:max-w-xs md:max-w-md">Multi-Site Management</h1>
                        <p class="text-xs text-slate-400 font-medium uppercase tracking-wider hidden sm:block">Toutes les réservations centralisées</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-6">
                    <a href="/" target="_blank" class="text-slate-500 hover:text-purple-600 font-semibold text-sm transition-all flex items-center">
                        <i class="fas fa-external-link-alt mr-2"></i> Voir le site
                    </a>
                    <button class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-xl text-sm font-bold transition-all flex items-center shadow-lg shadow-purple-100">
                        <i class="fas fa-plus mr-2"></i> Nouveau Chauffeur
                    </button>
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-bold text-slate-700" id="time-display">{{ now()->format('H:i:s') }}</p>
                        <p class="text-xs text-slate-400">{{ now()->format('d M Y') }}</p>
                    </div>
                    <div class="h-10 w-10 bg-purple-50 rounded-full flex items-center justify-center text-purple-600 border border-purple-100">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                </div>
            </header>

            <main class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 relative overflow-hidden group transition-all hover:shadow-md">
                        <div class="absolute right-0 top-0 h-full w-1.5 bg-red-500"></div>
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-400 uppercase">Reservations Taxi Due</p>
                                <h3 class="text-3xl font-extrabold mt-1">{{ $allReservations->where('site', 'Taxi Due')->count() }}</h3>
                            </div>
                            <div class="h-12 w-12 bg-red-50 text-red-500 rounded-xl flex items-center justify-center text-xl">
                                <i class="fas fa-taxi"></i>
                            </div>
                        </div>
                    </div>



                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 relative overflow-hidden group transition-all hover:shadow-md">
                        <div class="absolute right-0 top-0 h-full w-1.5 bg-purple-600"></div>
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-400 uppercase">Volume Total</p>
                                <h3 class="text-3xl font-extrabold mt-1">{{ $allReservations->count() }}</h3>
                            </div>
                            <div class="h-12 w-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center text-xl">
                                <i class="fas fa-layer-group"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-50 flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <span class="h-8 w-1.5 bg-purple-600 rounded-full"></span>
                            <h2 class="text-lg font-bold text-slate-800">Flux de Réservations</h2>
                        </div>
                        <div class="flex space-x-3">
                            <a href="{{ route('admin.all.export') }}" class="px-4 py-2 bg-slate-50 text-slate-600 rounded-lg text-sm font-semibold border border-gray-100 hover:bg-slate-100 transition-all flex items-center">
                                <i class="fas fa-download mr-2"></i> Exporter
                            </a>
                            <select onchange="window.location.href='?sort='+this.value" class="px-4 py-2 bg-slate-50 border border-gray-200 rounded-xl text-sm font-semibold text-slate-600 focus:outline-none focus:ring-2 focus:ring-purple-500/20 transition-all">
                                <option value="created_desc" {{ request('sort') == 'created_desc' || !request('sort') ? 'selected' : '' }}>🕒 Récent d'abord</option>
                                <option value="created_asc" {{ request('sort') == 'created_asc' ? 'selected' : '' }}>🕒 Ancien d'abord</option>
                            </select>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse hidden md:table">
                            <thead>
                                <tr class="bg-slate-50/50 text-slate-400 text-[11px] uppercase tracking-widest font-bold">
                                    <th class="px-6 py-4">Client</th>
                                    <th class="px-6 py-4">Itinéraire</th>
                                    <th class="px-6 py-4">Planification</th>
                                    <th class="px-6 py-4">Statut</th>
                                    <th class="px-6 py-4 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($allReservations as $reservation)
                                <tr class="table-row-hover group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 rounded-full bg-slate-100 flex items-center justify-center font-bold text-purple-600 border border-gray-200">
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
                                            <div class="flex items-center text-[11px]">
                                                <i class="fas fa-circle text-emerald-500 text-[7px] mr-2"></i>
                                                <span class="text-slate-500 truncate max-w-[150px]">{{ $reservation->pickup }}</span>
                                            </div>
                                            <div class="flex items-center text-[11px]">
                                                <i class="fas fa-location-dot text-red-500 text-[7px] mr-2"></i>
                                                <span class="text-slate-800 font-bold truncate max-w-[150px]">{{ $reservation->destination }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <p class="font-bold text-slate-700">{{ $reservation->datetime->format('d/m/Y') }}</p>
                                        <p class="text-purple-600 font-medium">{{ $reservation->datetime->format('H:i') }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <form action="{{ route('admin.all.status', [$reservation->site_type, $reservation->id]) }}" method="POST">
                                            @csrf
                                            <select name="status" onchange="this.form.submit()" class="bg-gray-50 border border-gray-200 text-slate-700 text-xs rounded-lg px-2 py-1.5 focus:ring-purple-500 focus:border-purple-500 font-semibold cursor-pointer">
                                                <option value="En attente" {{ $reservation->status == 'En attente' ? 'selected' : '' }}>En attente</option>
                                                <option value="Démarré" {{ $reservation->status == 'Démarré' ? 'selected' : '' }}>Démarré</option>
                                                <option value="En place" {{ $reservation->status == 'En place' ? 'selected' : '' }}>En place</option>
                                                <option value="Terminé" {{ $reservation->status == 'Terminé' ? 'selected' : '' }}>Terminé</option>
                                                <option value="Annulé" {{ $reservation->status == 'Annulé' ? 'selected' : '' }}>Annulé</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center space-x-2">

                                            @php
                                                $driverId = $reservation->site_type === 'due' ? 2 : 1;
                                                $booking = \App\Models\Booking::where('client_phone', $reservation->phone)->where('driver_id', $driverId)->latest()->first();
                                            @endphp
                                            
                                            @if($booking)
                                            <a href="/driver/tracker/{{ $driverId }}/{{ $booking->id }}" target="_blank" title="Track Live" class="h-8 w-8 flex items-center justify-center bg-orange-50 text-orange-600 rounded-lg hover:bg-orange-600 hover:text-white transition-all">
                                                <i class="fas fa-satellite-dish text-xs"></i>
                                            </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="py-20 text-center">
                                        <div class="opacity-20 mb-4 text-slate-300">
                                            <i class="fas fa-inbox text-6xl"></i>
                                        </div>
                                        <p class="text-slate-400 font-medium">Aucune donnée centralisée disponible</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

<!-- Mobile Cards View -->
<div class="grid grid-cols-1 gap-4 md:hidden p-4">
    @forelse($allReservations as $reservation)
    <div class="bg-white border text-slate-800 {{ $reservation->site_badge === 'red' ? 'border-red-100 shadow-sm shadow-red-50' : 'border-blue-100 shadow-sm shadow-blue-50' }} rounded-2xl p-4 flex flex-col relative overflow-hidden">
        <div class="absolute top-0 right-0 w-1.5 h-full {{ $reservation->site_badge === 'red' ? 'bg-red-500' : 'bg-blue-500' }}"></div>
        <div class="flex justify-between items-start mb-3">
            <div class="flex items-center">
                <div class="h-10 w-10 rounded-xl flex items-center justify-center font-bold text-white shadow-sm {{ $reservation->site_badge === 'red' ? 'bg-red-600' : 'bg-blue-600' }}">
                    {{ strtoupper(substr($reservation->name, 0, 1)) }}
                </div>
                <div class="ml-3">
                    <p class="text-sm font-bold">{{ $reservation->name }}</p>
                    <p class="text-xs text-slate-500 flex items-center"><i class="fas fa-phone mr-1"></i> {{ $reservation->phone }}</p>
                </div>
            </div>
        </div>
        <div class="bg-slate-50 rounded-xl p-3 mb-3 text-xs text-slate-600">
            <div class="flex items-start mb-2"><i class="fas fa-map-marker-alt text-emerald-500 mt-0.5 mr-2 w-3"></i> <span class="font-medium truncate max-w-[200px]">{{ $reservation->pickup }}</span></div>
            <div class="flex items-start"><i class="fas fa-flag-checkered text-red-500 mt-0.5 mr-2 w-3"></i> <span class="font-medium truncate max-w-[200px]">{{ $reservation->destination }}</span></div>
        </div>
        <div class="flex items-center justify-between mb-4 border-b border-gray-100 pb-3">
            <div class="text-xs font-bold text-slate-700 flex items-center">
                <i class="far fa-calendar-alt text-purple-500 mr-2"></i> {{ $reservation->datetime->format('d/m/Y') }}
            </div>
            <div class="text-xs font-bold text-slate-700 flex items-center">
                <i class="far fa-clock text-purple-500 mr-2"></i> {{ $reservation->datetime->format('H:i') }}
            </div>
        </div>
        <div class="flex flex-col space-y-2 mt-auto">
            <form action="{{ route('admin.all.status', [$reservation->type, $reservation->id]) }}" method="POST" class="w-full">
                @csrf
                <select name="status" onchange="this.form.submit()" class="w-full bg-slate-50 border border-gray-200 text-slate-700 text-sm rounded-xl px-3 py-2.5 focus:ring-purple-500 focus:border-purple-500 font-semibold cursor-pointer">
                    <option value="En attente" {{ $reservation->status == 'En attente' ? 'selected' : '' }}>En attente</option>
                    <option value="Démarré" {{ $reservation->status == 'Démarré' ? 'selected' : '' }}>Démarré</option>
                    <option value="En place" {{ $reservation->status == 'En place' ? 'selected' : '' }}>En place</option>
                    <option value="Terminé" {{ $reservation->status == 'Terminé' ? 'selected' : '' }}>Terminé</option>
                    <option value="Annulé" {{ $reservation->status == 'Annulé' ? 'selected' : '' }}>Annulé</option>
                </select>
            </form>
            <div class="flex space-x-2">
                <form action="{{ route('admin.all.destroy', $reservation->id) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?')" class="w-full">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="h-[38px] w-[38px] flex items-center justify-center bg-red-50 text-red-600 rounded-xl hover:bg-red-600 hover:text-white transition-all">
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
            if(document.getElementById('time-display')) document.getElementById('time-display').textContent = timeString;
        }
        setInterval(updateTime, 1000);
    </script>

<!-- Bottom Navigation Bar Mobile -->
<nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 z-50 flex lg:hidden justify-around items-center pt-2 pb-safe-offset-2 px-1 shadow-[0_-4px_15px_rgba(0,0,0,0.05)]">
    <a href="{{ route('admin.all') }}" class="flex flex-col items-center p-2 text-purple-600 font-bold">
        <i class="fas fa-th-large text-xl mb-1"></i>
        <span class="text-[10px]">Général</span>
    </a>
    <a href="{{ route('admin.all.history') }}" class="flex flex-col items-center p-2 text-slate-400 hover:text-slate-600">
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

<script>
// Notification System
let lastCheckTime = "{{ now()->toDateTimeString() }}";

function checkNewBookings() {
    fetch(`/admin/check-new-reservations?last_check=${encodeURIComponent(lastCheckTime)}`)
        .then(res => res.json())
        .then(data => {
            if (data.new_count > 0) {
                // Notifier
                if ("Notification" in window && Notification.permission === "granted") {
                    new Notification("Taxi DUE", {
                        body: `Vous avez ${data.new_count} nouvelle(s) réservation(s) !`,
                        icon: '/favicon.ico'
                    });
                }
                if ('speechSynthesis' in window) {
                    let msg = new SpeechSynthesisUtterance("Nouvelle réservation reçue");
                    msg.lang = 'fr-FR';
                    window.speechSynthesis.speak(msg);
                }
                
                // Rafraîchir la page après 3 secondes pour voir la nouvelle course
                setTimeout(() => window.location.reload(), 3000);
            }
            if (data.timestamp) {
                lastCheckTime = data.timestamp;
            }
        }).catch(err => console.error(err));
}

// Request Notification Permission
if ("Notification" in window) {
    if (Notification.permission !== "granted" && Notification.permission !== "denied") {
        Notification.requestPermission();
    }
}

// Check every 15 seconds
setInterval(checkNewBookings, 15000);
</script>

@include('admin.partials.pwa-script')

</body>
</html>