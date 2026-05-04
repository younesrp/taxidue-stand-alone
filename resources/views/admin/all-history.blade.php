<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique - Super Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @include('admin.partials.pwa-head')
</head>
<body class="bg-gray-50">
    <header class="bg-gradient-to-r from-purple-600 to-purple-800 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-6">
            <div class="flex items-center justify-between">
                <h1 class="text-3xl font-bold text-white">
                    <i class="fas fa-history mr-3"></i>
                    Historique - Tous les sites
                </h1>
                <a href="{{ route('admin.all') }}" class="px-4 py-2 bg-white hover:bg-gray-100 text-purple-600 rounded-lg font-medium">
                    <i class="fas fa-arrow-left mr-2"></i>Retour
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-red-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium uppercase">Taxi Due</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">{{ $allReservations->where('site', 'Taxi Due')->count() }}</p>
                    </div>
                    <div class="bg-red-100 rounded-full p-4">
                        <i class="fas fa-check-circle text-red-600 text-2xl"></i>
                    </div>
                </div>
            </div>


        </div>

        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="px-6 py-5 border-b bg-gradient-to-r from-gray-50 to-white">
                <h2 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-check-circle mr-3 text-green-600"></i>
                    Toutes les courses terminées ({{ $allReservations->count() }})
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Client</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Téléphone</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Trajet</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Date & Heure</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Suivi</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Créée le</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($allReservations as $reservation)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 bg-gradient-to-br from-{{ $reservation->site_badge }}-500 to-{{ $reservation->site_badge }}-600 rounded-full flex items-center justify-center">
                                        <span class="text-white font-bold">{{ strtoupper(substr($reservation->name, 0, 1)) }}</span>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-bold text-gray-900">{{ $reservation->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="tel:{{ $reservation->phone }}" class="text-sm text-gray-900 hover:text-purple-600">
                                    <i class="fas fa-phone-alt text-green-500 mr-2"></i>{{ $reservation->phone }}
                                </a>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm">
                                    <div class="flex items-center mb-1">
                                        <i class="fas fa-map-marker-alt text-green-500 mr-2"></i>
                                        <span class="text-gray-900">{{ $reservation->pickup }}</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-flag-checkered text-red-500 mr-2"></i>
                                        <span class="text-gray-900">{{ $reservation->destination }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    <i class="fas fa-calendar mr-2 text-blue-500"></i>
                                    {{ $reservation->datetime->format('d/m/Y H:i') }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-xs text-gray-600 space-y-1">
                                    @if($reservation->started_at)
                                    <div><i class="fas fa-play text-blue-500 mr-1"></i> Démarré: {{ $reservation->started_at->format('d/m/Y H:i') }}</div>
                                    @endif
                                    @if($reservation->picked_up_at)
                                    <div><i class="fas fa-user-check text-green-500 mr-1"></i> Pris en charge: {{ $reservation->picked_up_at->format('d/m/Y H:i') }}</div>
                                    @endif
                                    @if($reservation->completed_at)
                                    <div><i class="fas fa-flag-checkered text-red-500 mr-1"></i> Terminé: {{ $reservation->completed_at->format('d/m/Y H:i') }}</div>
                                    @if($reservation->started_at)
                                    <div class="font-semibold text-purple-600"><i class="fas fa-clock mr-1"></i> Durée: {{ $reservation->started_at->diffForHumans($reservation->completed_at, true) }}</div>
                                    @endif
                                    @endif
                                </div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $reservation->created_at->format('d/m/Y H:i') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <i class="fas fa-inbox text-8xl text-gray-300 mb-6"></i>
                                <p class="text-xl font-semibold text-gray-500">Aucune course terminée</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    @include('admin.partials.notification-system', ['notifCheckUrl' => route('admin.checkNewReservations')])

    @include('admin.partials.pwa-script')
</body>
</html>
