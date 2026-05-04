<?php

function processFile($file, $siteType) {
    echo "Processing $file...\n";
    $content = file_get_contents($file);

    // 1. Hide the table on mobile
    $content = str_replace('<table class="w-full text-left border-collapse">', '<table class="w-full text-left border-collapse hidden md:table">', $content);

    // 2. Hide Hamburger (if present)
    $content = preg_replace('/<button id="mobile-menu-btn" class="lg:hidden[^>]+>.*?<\/button>/s', '<!-- Hamburger removed for Bottom Nav -->', $content);

    // 3. Prevent main content from being hidden behind bottom nav
    $content = str_replace('<body class="bg-[#F3F4F6] text-slate-800">', '<body class="bg-[#F3F4F6] text-slate-800 pb-20 md:pb-0">', $content);

    // 4. Generate Mobile Cards
    $cardsStr = "\n<!-- Mobile Cards View -->\n<div class=\"grid grid-cols-1 gap-4 md:hidden p-4\">\n";
    
    $loopVar = '$reservations';
    if ($siteType === 'all') {
        $loopVar = '$allReservations';
    }

    $cardsStr .= "    @forelse($loopVar as \$reservation)\n";
    
    // Theming
    $colorVar = '';
    $colorClass = 'purple';
    if ($siteType === 'all') {
        $colorVar = '{{ $reservation->site_badge === \'red\' ? \'red\' : \'blue\' }}';
        $borderClass = "{{ \$reservation->site_badge === 'red' ? 'border-red-100 shadow-sm shadow-red-50' : 'border-blue-100 shadow-sm shadow-blue-50' }}";
        $indicatorClass = "{{ \$reservation->site_badge === 'red' ? 'bg-red-500' : 'bg-blue-500' }}";
        $avatarClass = "{{ \$reservation->site_badge === 'red' ? 'bg-red-600' : 'bg-blue-600' }}";
        $badgeClass = "{{ \$reservation->site_badge === 'red' ? 'text-red-600 bg-red-50' : 'text-blue-600 bg-blue-50' }}";
    } else if ($siteType === 'due') {
        $borderClass = "border-red-100 shadow-sm shadow-red-50";
        $indicatorClass = "bg-red-500";
        $avatarClass = "bg-red-600";
        $badgeClass = "text-red-600 bg-red-50";
        $colorClass = "red";
    } else {
        $borderClass = "border-blue-100 shadow-sm shadow-blue-50";
        $indicatorClass = "bg-blue-500";
        $avatarClass = "bg-blue-600";
        $badgeClass = "text-blue-600 bg-blue-50";
        $colorClass = "blue";
    }

    // Header of card
    $cardsStr .= "    <div class=\"bg-white border text-slate-800 $borderClass rounded-2xl p-4 flex flex-col relative overflow-hidden\">\n";
    $cardsStr .= "        <div class=\"absolute top-0 right-0 w-1.5 h-full $indicatorClass\"></div>\n";
    $cardsStr .= "        <div class=\"flex justify-between items-start mb-3\">\n";
    $cardsStr .= "            <div class=\"flex items-center\">\n";
    $cardsStr .= "                <div class=\"h-10 w-10 rounded-xl flex items-center justify-center font-bold text-white shadow-sm $avatarClass\">\n";
    $cardsStr .= "                    {{ strtoupper(substr(\$reservation->name, 0, 1)) }}\n";
    $cardsStr .= "                </div>\n";
    $cardsStr .= "                <div class=\"ml-3\">\n";
    $cardsStr .= "                    <p class=\"text-sm font-bold\">{{ \$reservation->name }}</p>\n";
    $cardsStr .= "                    <p class=\"text-xs text-slate-500 flex items-center\"><i class=\"fas fa-phone mr-1\"></i> {{ \$reservation->phone }}</p>\n";
    $cardsStr .= "                </div>\n";
    $cardsStr .= "            </div>\n";
    
    if ($siteType === 'all') {
        $cardsStr .= "            <span class=\"text-[10px] uppercase font-bold px-2 py-1 rounded $badgeClass\">{{ \$reservation->site }}</span>\n";
    } else {
        $cardsStr .= "            <span class=\"text-[10px] uppercase font-bold px-2 py-1 rounded $badgeClass\">{{ \$reservation->status }}</span>\n";
    }
    
    $cardsStr .= "        </div>\n";

    // Itinerary
    $cardsStr .= "        <div class=\"bg-slate-50 rounded-xl p-3 mb-3 text-xs text-slate-600\">\n";
    $cardsStr .= "            <div class=\"flex items-start mb-2\"><i class=\"fas fa-map-marker-alt text-emerald-500 mt-0.5 mr-2 w-3\"></i> <span class=\"font-medium truncate max-w-[200px]\">{{ \$reservation->pickup }}</span></div>\n";
    $cardsStr .= "            <div class=\"flex items-start\"><i class=\"fas fa-flag-checkered text-red-500 mt-0.5 mr-2 w-3\"></i> <span class=\"font-medium truncate max-w-[200px]\">{{ \$reservation->destination }}</span></div>\n";
    $cardsStr .= "        </div>\n";

    // Date/Time
    $cardsStr .= "        <div class=\"flex items-center justify-between mb-4 border-b border-gray-100 pb-3\">\n";
    $cardsStr .= "            <div class=\"text-xs font-bold text-slate-700 flex items-center\">\n";
    $cardsStr .= "                <i class=\"far fa-calendar-alt text-$colorClass-500 mr-2\"></i> {{ \$reservation->datetime->format('d/m/Y') }}\n";
    $cardsStr .= "            </div>\n";
    $cardsStr .= "            <div class=\"text-xs font-bold text-slate-700 flex items-center\">\n";
    $cardsStr .= "                <i class=\"far fa-clock text-$colorClass-500 mr-2\"></i> {{ \$reservation->datetime->format('H:i') }}\n";
    $cardsStr .= "            </div>\n";
    $cardsStr .= "        </div>\n";

    // Actions
    $cardsStr .= "        <div class=\"flex flex-col space-y-2 mt-auto\">\n";
    
    // Form action route
    $statusRoute = '';
    $destroyRoute = '';
    $siteRoute = '';
    
    if ($siteType === 'all') {
        $statusRoute = "{{ route('admin.all.status', [\$reservation->type, \$reservation->id]) }}";
        $destroyRoute = "{{ route('admin.all.destroy', [\$reservation->type, \$reservation->id]) }}";
        $siteRoute = "{{ route('admin.all.site', [\$reservation->type, \$reservation->id]) }}";
    } else if ($siteType === 'due') {
        $statusRoute = "{{ route('admin.due.status', \$reservation->id) }}";
        $destroyRoute = "{{ route('admin.due.destroy', \$reservation->id) }}";
    } else {
        $statusRoute = "{{ route('admin.uno.status', \$reservation->id) }}";
        $destroyRoute = "{{ route('admin.uno.destroy', \$reservation->id) }}";
    }

    // Status Select
    if ($siteType === 'all') {
        $cardsStr .= "            <form action=\"$statusRoute\" method=\"POST\" class=\"w-full\">\n";
        $cardsStr .= "                @csrf\n";
        $cardsStr .= "                <select name=\"status\" onchange=\"this.form.submit()\" class=\"w-full bg-slate-50 border border-gray-200 text-slate-700 text-sm rounded-xl px-3 py-2.5 focus:ring-$colorClass-500 focus:border-$colorClass-500 font-semibold cursor-pointer\">\n";
        $cardsStr .= "                    <option value=\"En attente\" {{ \$reservation->status == 'En attente' ? 'selected' : '' }}>En attente</option>\n";
        $cardsStr .= "                    <option value=\"Démarré\" {{ \$reservation->status == 'Démarré' ? 'selected' : '' }}>Démarré</option>\n";
        $cardsStr .= "                    <option value=\"En place\" {{ \$reservation->status == 'En place' ? 'selected' : '' }}>En place</option>\n";
        $cardsStr .= "                    <option value=\"Terminé\" {{ \$reservation->status == 'Terminé' ? 'selected' : '' }}>Terminé</option>\n";
        $cardsStr .= "                    <option value=\"Annulé\" {{ \$reservation->status == 'Annulé' ? 'selected' : '' }}>Annulé</option>\n";
        $cardsStr .= "                </select>\n";
        $cardsStr .= "            </form>\n";
        
        $cardsStr .= "            <div class=\"flex space-x-2\">\n";
        $cardsStr .= "                <form action=\"$siteRoute\" method=\"POST\" class=\"flex-1\">\n";
        $cardsStr .= "                    @csrf\n";
        $cardsStr .= "                    <select name=\"target_site\" onchange=\"this.form.submit()\" class=\"w-full bg-white border border-gray-200 text-slate-600 text-[11px] rounded-xl px-2 py-2.5 font-bold cursor-pointer transition-colors hover:border-purple-300\">\n";
        $cardsStr .= "                        <option value=\"\" disabled selected>Transférer...</option>\n";
        $cardsStr .= "                        <option value=\"Taxi Due\" {{ \$reservation->site == 'Taxi Due' ? 'disabled' : '' }}>🚕 Taxi Due</option>\n";
        $cardsStr .= "                        <option value=\"Taxi Uno\" {{ \$reservation->site == 'Taxi Uno' ? 'disabled' : '' }}>🚙 Taxi Uno</option>\n";
        $cardsStr .= "                    </select>\n";
        $cardsStr .= "                </form>\n";
        
        $cardsStr .= "                <form action=\"$destroyRoute\" method=\"POST\" onsubmit=\"return confirm('Confirmer la suppression ?')\" class=\"flex-none\">\n";
        $cardsStr .= "                    @csrf\n";
        $cardsStr .= "                    @method('DELETE')\n";
        $cardsStr .= "                    <button type=\"submit\" class=\"h-[38px] w-[38px] flex items-center justify-center bg-red-50 text-red-600 rounded-xl hover:bg-red-600 hover:text-white transition-all\">\n";
        $cardsStr .= "                        <i class=\"fas fa-trash text-sm\"></i>\n";
        $cardsStr .= "                    </button>\n";
        $cardsStr .= "                </form>\n";
        $cardsStr .= "            </div>\n";
    } else {
        $cardsStr .= "            <div class=\"flex space-x-2\">\n";
        $cardsStr .= "                <form action=\"$statusRoute\" method=\"POST\" class=\"flex-1\">\n";
        $cardsStr .= "                    @csrf\n";
        $cardsStr .= "                    <select name=\"status\" onchange=\"this.form.submit()\" class=\"w-full bg-slate-50 border border-gray-200 text-slate-700 text-sm rounded-xl px-3 py-2.5 focus:ring-$colorClass-500 focus:border-$colorClass-500 font-semibold cursor-pointer\">\n";
        $cardsStr .= "                        <option value=\"En attente\" {{ \$reservation->status == 'En attente' ? 'selected' : '' }}>En attente</option>\n";
        $cardsStr .= "                        <option value=\"Démarré\" {{ \$reservation->status == 'Démarré' ? 'selected' : '' }}>Démarré</option>\n";
        $cardsStr .= "                        <option value=\"En place\" {{ \$reservation->status == 'En place' ? 'selected' : '' }}>En place</option>\n";
        $cardsStr .= "                        <option value=\"Terminé\" {{ \$reservation->status == 'Terminé' ? 'selected' : '' }}>Terminé</option>\n";
        $cardsStr .= "                        <option value=\"Annulé\" {{ \$reservation->status == 'Annulé' ? 'selected' : '' }}>Annulé</option>\n";
        $cardsStr .= "                    </select>\n";
        $cardsStr .= "                </form>\n";
        
        $cardsStr .= "                <form action=\"$destroyRoute\" method=\"POST\" onsubmit=\"return confirm('Confirmer la suppression ?')\" class=\"flex-none\">\n";
        $cardsStr .= "                    @csrf\n";
        $cardsStr .= "                    @method('DELETE')\n";
        $cardsStr .= "                    <button type=\"submit\" class=\"h-[42px] w-[42px] flex items-center justify-center bg-red-50 text-red-600 rounded-xl hover:bg-red-600 hover:text-white transition-all\">\n";
        $cardsStr .= "                        <i class=\"fas fa-trash text-sm\"></i>\n";
        $cardsStr .= "                    </button>\n";
        $cardsStr .= "                </form>\n";
        $cardsStr .= "            </div>\n";

        if ($siteType === 'uno') {
            $cardsStr .= "            @php\n                \$booking = \App\Models\Booking::where('client_phone', \$reservation->phone)->where('driver_id', 1)->latest()->first();\n            @endphp\n";
            $cardsStr .= "            @if(\$booking)\n";
            $cardsStr .= "            <a href=\"/driver/tracker/1/{{ \$booking->id }}\" target=\"_blank\" class=\"w-full mt-2 h-10 flex items-center justify-center bg-orange-50 text-orange-600 rounded-xl hover:bg-orange-600 hover:text-white font-bold transition-all\">\n                <i class=\"fas fa-satellite-dish mr-2\"></i> Lancer Tracker\n            </a>\n            @endif\n";
        }
    }

    $cardsStr .= "        </div>\n";
    $cardsStr .= "    </div>\n";
    
    $cardsStr .= "    @empty\n";
    $cardsStr .= "    <div class=\"bg-white rounded-2xl p-6 text-center border border-gray-100 col-span-1\">\n";
    $cardsStr .= "        <div class=\"opacity-20 mb-3\"><i class=\"fas fa-inbox text-4xl\"></i></div>\n";
    $cardsStr .= "        <p class=\"text-slate-400 font-medium text-sm\">Aucune réservation</p>\n";
    $cardsStr .= "    </div>\n";
    $cardsStr .= "    @endforelse\n";
    $cardsStr .= "</div>\n";

    // Insert the cards just after the </table>
    $content = preg_replace('/<\/table>\s*<\/div>/s', "</table>\n                    </div>\n" . $cardsStr, $content);

    // 5. Add Bottom Navigation Bar
    $bottomNavStr = "\n<!-- Bottom Navigation Bar Mobile -->\n";
    $bottomNavStr .= "<nav class=\"fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 z-50 flex lg:hidden justify-around items-center pt-2 pb-safe-offset-2 px-1 shadow-[0_-4px_15px_rgba(0,0,0,0.05)]\">\n";

    if ($siteType === 'all') {
        $bottomNavStr .= "    <a href=\"{{ route('admin.all') }}\" class=\"flex flex-col items-center p-2 text-purple-600 font-bold\">\n        <i class=\"fas fa-th-large text-xl mb-1\"></i>\n        <span class=\"text-[10px]\">Général</span>\n    </a>\n";
        $bottomNavStr .= "    <a href=\"{{ route('admin.all.history') }}\" class=\"flex flex-col items-center p-2 text-slate-400 hover:text-slate-600\">\n        <i class=\"fas fa-history text-xl mb-1\"></i>\n        <span class=\"text-[10px]\">Historique</span>\n    </a>\n";
        $bottomNavStr .= "    <a href=\"{{ route('news.index') }}\" class=\"flex flex-col items-center p-2 text-slate-400 hover:text-emerald-600\">\n        <i class=\"fas fa-newspaper text-xl mb-1\"></i>\n        <span class=\"text-[10px]\">Actualités</span>\n    </a>\n";
    } else if ($siteType === 'due') {
        $bottomNavStr .= "    <a href=\"{{ route('admin.due') }}\" class=\"flex flex-col items-center p-2 text-red-600 font-bold\">\n        <i class=\"fas fa-th-large text-xl mb-1\"></i>\n        <span class=\"text-[10px]\">Taxi Due</span>\n    </a>\n";
        $bottomNavStr .= "    <a href=\"{{ route('admin.due.history') }}\" class=\"flex flex-col items-center p-2 text-slate-400 hover:text-slate-600\">\n        <i class=\"fas fa-history text-xl mb-1\"></i>\n        <span class=\"text-[10px]\">Historique</span>\n    </a>\n";
        $bottomNavStr .= "    <a href=\"{{ route('news.index') }}\" class=\"flex flex-col items-center p-2 text-slate-400 hover:text-emerald-600\">\n        <i class=\"fas fa-newspaper text-xl mb-1\"></i>\n        <span class=\"text-[10px]\">Actualités</span>\n    </a>\n";
    } else if ($siteType === 'uno') {
        $bottomNavStr .= "    <a href=\"{{ route('admin.uno') }}\" class=\"flex flex-col items-center p-2 text-blue-600 font-bold\">\n        <i class=\"fas fa-th-large text-xl mb-1\"></i>\n        <span class=\"text-[10px]\">Taxi Uno</span>\n    </a>\n";
        $bottomNavStr .= "    <a href=\"{{ route('admin.uno.history') }}\" class=\"flex flex-col items-center p-2 text-slate-400 hover:text-slate-600\">\n        <i class=\"fas fa-history text-xl mb-1\"></i>\n        <span class=\"text-[10px]\">Historique</span>\n    </a>\n";
        $bottomNavStr .= "    <a href=\"{{ route('news.index') }}\" class=\"flex flex-col items-center p-2 text-slate-400 hover:text-emerald-600\">\n        <i class=\"fas fa-newspaper text-xl mb-1\"></i>\n        <span class=\"text-[10px]\">Actualités</span>\n    </a>\n";
    }

    $bottomNavStr .= "    <form action=\"{{ route('admin.logout') }}\" method=\"POST\" class=\"inline\">\n";
    $bottomNavStr .= "        @csrf\n";
    $bottomNavStr .= "        <button type=\"submit\" class=\"flex flex-col items-center p-2 text-slate-400 hover:text-red-600\">\n            <i class=\"fas fa-sign-out-alt text-xl mb-1\"></i>\n            <span class=\"text-[10px]\">Sortir</span>\n        </button>\n    </form>\n";
    $bottomNavStr .= "</nav>\n";

    $content = str_replace('</body>', $bottomNavStr . "</body>", $content);

    file_put_contents($file, $content);
}

processFile('resources/views/admin/all.blade.php', 'all');
processFile('resources/views/admin/due.blade.php', 'due');
processFile('resources/views/admin/uno.blade.php', 'uno');

echo "Mobile update complete.\n";
