<?php
$file = 'resources/views/admin/due.blade.php';
$content = file_get_contents($file);

$replace = <<<EOD
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center space-x-2">
                                            <form action="{{ route('admin.due.status', \$reservation->id) }}" method="POST">
                                                @csrf
                                                <select name="status" onchange="this.form.submit()" class="bg-gray-50 border border-gray-200 text-slate-700 text-xs rounded-lg px-2 py-1.5 focus:ring-red-500 focus:border-red-500 font-semibold cursor-pointer">
                                                    <option value="En attente" {{ \$reservation->status == 'En attente' ? 'selected' : '' }}>En attente</option>
                                                    <option value="Démarré" {{ \$reservation->status == 'Démarré' ? 'selected' : '' }}>Démarré</option>
                                                    <option value="En place" {{ \$reservation->status == 'En place' ? 'selected' : '' }}>En place</option>
                                                    <option value="Terminé" {{ \$reservation->status == 'Terminé' ? 'selected' : '' }}>Terminé</option>
                                                    <option value="Annulé" {{ \$reservation->status == 'Annulé' ? 'selected' : '' }}>Annulé</option>
                                                </select>
                                            </form>
                                            <form action="{{ route('admin.due.destroy', \$reservation->id) }}" method="POST" onsubmit="return confirm('Confirmer la suppression complète ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Supprimer" class="h-8 w-8 flex items-center justify-center bg-red-50 text-red-600 rounded-lg hover:bg-red-600 hover:text-white transition-all ml-auto mr-auto">
                                                    <i class="fas fa-trash text-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
EOD;

$pattern = '/<td class="px-6 py-4 text-center">\s*<button class="h-8 w-8 text-slate-400 hover:text-red-600 transition-colors">\s*<i class="fas fa-ellipsis-v"><\/i>\s*<\/button>\s*<\/td>/s';
$content = preg_replace($pattern, trim($replace), $content);
file_put_contents($file, $content);
echo "Updated due.blade.php\n";
