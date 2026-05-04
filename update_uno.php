<?php
$file = 'resources/views/admin/uno.blade.php';
$content = file_get_contents($file);

$replace = <<<EOD
                                    <td class="px-6 py-4">
                                        <form action="{{ route('admin.uno.status', \$reservation->id) }}" method="POST">
                                            @csrf
                                            <select name="status" onchange="this.form.submit()" class="bg-gray-50 border border-gray-200 text-slate-700 text-xs rounded-lg px-2 py-1.5 focus:ring-blue-500 focus:border-blue-500 font-semibold cursor-pointer">
                                                <option value="En attente" {{ \$reservation->status == 'En attente' ? 'selected' : '' }}>En attente</option>
                                                <option value="Démarré" {{ \$reservation->status == 'Démarré' ? 'selected' : '' }}>Démarré</option>
                                                <option value="En place" {{ \$reservation->status == 'En place' ? 'selected' : '' }}>En place</option>
                                                <option value="Terminé" {{ \$reservation->status == 'Terminé' ? 'selected' : '' }}>Terminé</option>
                                                <option value="Annulé" {{ \$reservation->status == 'Annulé' ? 'selected' : '' }}>Annulé</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center space-x-2">
                                            <form action="{{ route('admin.uno.destroy', \$reservation->id) }}" method="POST" onsubmit="return confirm('Confirmer la suppression complète ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Supprimer" class="h-8 w-8 flex items-center justify-center bg-red-50 text-red-600 rounded-lg hover:bg-red-600 hover:text-white transition-all">
                                                    <i class="fas fa-trash text-xs"></i>
                                                </button>
                                            </form>
                                            @php
                                                \$booking = \App\Models\Booking::where('client_phone', \$reservation->phone)->where('driver_id', 1)->latest()->first();
                                            @endphp
                                            @if(\$booking)
                                            <a href="/driver/tracker/1/{{ \$booking->id }}" target="_blank" class="h-8 w-8 flex items-center justify-center bg-orange-50 text-orange-600 rounded-lg hover:bg-orange-600 hover:text-white transition-all" title="Tracker">
                                                <i class="fas fa-satellite-dish text-xs"></i>
                                            </a>
                                            @endif
                                        </div>
                                    </td>
EOD;

$pattern = '/<td class="px-6 py-4">{{\s*\$reservation->status\s*}}<\/td>[\s\S]*?<\/td>/';
$content = preg_replace($pattern, trim($replace), $content);
file_put_contents($file, $content);
echo "Updated uno.blade.php\n";
