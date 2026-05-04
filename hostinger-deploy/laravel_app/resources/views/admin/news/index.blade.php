<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Actualités</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
</head>
<body class="bg-gray-100 pb-20 md:pb-0">
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold max-w-[200px] sm:max-w-none truncate">📰 Actualités</h1>
            <a href="{{ url('/admin/due') }}" class="bg-gray-600 text-white px-4 py-2 rounded">← Retour Admin</a>
        </div>

        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h2 class="text-xl font-bold mb-4">➕ Ajouter une actualité</h2>
            <form action="{{ route('news.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="grid gap-4">
                    <div>
                        <label class="block font-semibold mb-2">Titre</label>
                        <input type="text" name="title" required class="w-full border rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block font-semibold mb-2">Contenu</label>
                        <textarea name="content" required rows="3" class="w-full border rounded px-3 py-2"></textarea>
                    </div>
                    <div>
                        <label class="block font-semibold mb-2">Image</label>
                        <div class="space-y-2">
                            <input type="file" name="image" accept="image/*" class="w-full border rounded px-3 py-2" id="imageInput" onchange="handleImageUpload(event)">
                            <input type="hidden" name="cropped_image" id="croppedImage">
                            <div class="flex items-center space-x-4">
                                <label class="flex items-center">
                                    <input type="radio" name="upload_type" value="direct" checked class="mr-2">
                                    <span>Upload direct (rapide)</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="upload_type" value="crop" class="mr-2">
                                    <span>Recadrer l'image</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="active" value="1" checked class="mr-2">
                            <span>Actif</span>
                        </label>
                    </div>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                        Ajouter
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold mb-4">📋 Liste des actualités</h2>
            <div class="space-y-4">
                @forelse($news as $item)
                <div class="border rounded p-4 {{ $item->active ? 'bg-white' : 'bg-gray-100' }}">
                    <div class="flex flex-col md:flex-row gap-4">
                        @if($item->image)
                        <img src="{{ url('/img.php/' . $item->image) }}" alt="{{ $item->title }}" class="w-full md:w-48 h-48 md:h-32 object-cover rounded">
                        @endif
                        <div class="flex-1">
                            <h3 class="font-bold text-lg">{{ $item->title }}</h3>
                            <p class="text-gray-600 mt-2">{!! nl2br(e($item->content)) !!}</p>
                            <p class="text-sm text-gray-500 mt-2">{{ $item->created_at->format('d/m/Y H:i') }}</p>
                            <span class="inline-block px-2 py-1 text-xs rounded mt-2 {{ $item->active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $item->active ? 'Actif' : 'Inactif' }}
                            </span>
                        </div>
                        <div class="flex flex-col gap-2">
                            <button type="button" 
                                    onclick="editNews(this)" 
                                    data-url="{{ route('news.update', $item->id) }}" 
                                    data-title="{{ $item->title }}" 
                                    data-content="{{ $item->content }}" 
                                    data-active="{{ $item->active ? 1 : 0 }}" 
                                    class="bg-yellow-500 text-white px-4 py-2 rounded text-sm">
                                ✏️ Modifier
                            </button>
                            <form action="{{ route('news.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Supprimer cette actualité ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded text-sm w-full">
                                    🗑️ Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-center py-8">Aucune actualité</p>
                @endforelse
            </div>
        </div>
    </div>

    <div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
        <div class="bg-white rounded-lg p-6 w-full max-w-2xl">
            <h2 class="text-xl font-bold mb-4">✏️ Modifier l'actualité</h2>
            <form id="editForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="grid gap-4">
                    <div>
                        <label class="block font-semibold mb-2">Titre</label>
                        <input type="text" name="title" id="editTitle" required class="w-full border rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block font-semibold mb-2">Contenu</label>
                        <textarea name="content" id="editContent" required rows="3" class="w-full border rounded px-3 py-2"></textarea>
                    </div>
                    <div>
                        <label class="block font-semibold mb-2">Nouvelle image (optionnel)</label>
                        <input type="file" name="image" accept="image/*" class="w-full border rounded px-3 py-2" id="editImageInput" onchange="showEditCropModal(event)">
                        <input type="hidden" name="cropped_image" id="editCroppedImage">
                    </div>
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="active" id="editActive" value="1" class="mr-2">
                            <span>Actif</span>
                        </label>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                            Enregistrer
                        </button>
                        <button type="button" onclick="closeModal()" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
                            Annuler
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Crop Modal -->
    <div id="cropModal" class="hidden fixed inset-0 bg-black bg-opacity-90 flex items-center justify-center z-50">
        <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-2xl p-8 max-w-5xl w-full mx-4 shadow-2xl">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-white flex items-center">
                    <svg class="w-8 h-8 mr-3 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    Recadrer l'image
                </h3>
                <button type="button" onclick="closeCropModal()" class="text-gray-400 hover:text-white transition-colors">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <div class="bg-black rounded-xl overflow-hidden mb-6" style="max-height: 500px;">
                <img id="cropImage" class="max-w-full">
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-4">
                <button type="button" onclick="rotateCrop(-90)" class="bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white px-4 py-3 rounded-lg font-semibold transition-all transform hover:scale-105 flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                    </svg>
                    Rotation
                </button>
                <button type="button" onclick="rotateCrop(90)" class="bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white px-4 py-3 rounded-lg font-semibold transition-all transform hover:scale-105 flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 10H11a8 8 0 00-8 8v2m18-10l-6 6m6-6l-6-6"></path>
                    </svg>
                    Rotation
                </button>
                <button type="button" onclick="flipCrop('horizontal')" class="bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white px-4 py-3 rounded-lg font-semibold transition-all transform hover:scale-105 flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                    </svg>
                    Miroir H
                </button>
                <button type="button" onclick="flipCrop('vertical')" class="bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white px-4 py-3 rounded-lg font-semibold transition-all transform hover:scale-105 flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                    </svg>
                    Miroir V
                </button>
            </div>
            
            <div class="flex gap-3">
                <button type="button" onclick="applyCrop()" class="flex-1 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-8 py-4 rounded-xl font-bold text-lg transition-all transform hover:scale-105 shadow-lg flex items-center justify-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    VALIDER LE RECADRAGE
                </button>
                <button type="button" onclick="closeCropModal()" class="bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-6 py-4 rounded-xl font-bold transition-all transform hover:scale-105 shadow-lg">
                    Annuler
                </button>
            </div>
        </div>
    </div>

    <script>
        let cropper = null;
        let currentMode = 'add';

        function handleImageUpload(event) {
            const file = event.target.files[0];
            if (!file) return;
            
            const uploadType = document.querySelector('input[name="upload_type"]:checked').value;
            
            console.log('File selected:', file);
            console.log('Upload type:', uploadType);
            
            // Vérifier le type de fichier
            if (!file.type.startsWith('image/')) {
                alert('Veuillez sélectionner une image valide');
                event.target.value = '';
                return;
            }
            
            // Vérifier la taille (max 10MB)
            if (file.size > 10 * 1024 * 1024) {
                alert('L\'image est trop grande (max 10MB)');
                event.target.value = '';
                return;
            }
            
            if (uploadType === 'direct') {
                // Upload direct - vider le champ cropped_image
                document.getElementById('croppedImage').value = '';
                console.log('Upload direct - pas de recadrage');
                alert('✓ Image sélectionnée pour upload direct ! Cliquez sur Ajouter pour sauvegarder.');
            } else {
                // Upload avec recadrage
                showCropModalForDirectUpload(event);
            }
        }

        function showCropModalForDirectUpload(event) {
            const file = event.target.files[0];
            if (!file) return;
            
            currentMode = 'add';
            const reader = new FileReader();
            reader.onload = function(e) {
                console.log('FileReader loaded, result length:', e.target.result.length);
                const img = document.getElementById('cropImage');
                img.src = e.target.result;
                document.getElementById('cropModal').classList.remove('hidden');
                
                if (cropper) cropper.destroy();
                
                setTimeout(() => {
                    cropper = new Cropper(img, {
                        aspectRatio: 3 / 2,
                        viewMode: 1,
                        dragMode: 'move',
                        autoCropArea: 0.8,
                        responsive: true,
                        guides: true,
                        center: true,
                        cropBoxMovable: true,
                        cropBoxResizable: true,
                    });
                }, 200);
            };
            reader.onerror = function(e) {
                console.error('FileReader error:', e);
                alert('Erreur lors de la lecture du fichier');
                event.target.value = '';
            };
            reader.readAsDataURL(file);
        }

        function showCropModal(event) {
            const file = event.target.files[0];
            if (!file) return;
            
            console.log('File selected:', file);
            console.log('File type:', file.type);
            console.log('File size:', file.size);
            
            // Vérifier le type de fichier
            if (!file.type.startsWith('image/')) {
                alert('Veuillez sélectionner une image valide');
                event.target.value = '';
                return;
            }
            
            // Vérifier la taille (max 10MB)
            if (file.size > 10 * 1024 * 1024) {
                alert('L\'image est trop grande (max 10MB)');
                event.target.value = '';
                return;
            }
            
            currentMode = 'add';
            const reader = new FileReader();
            reader.onload = function(e) {
                console.log('FileReader loaded, result length:', e.target.result.length);
                const img = document.getElementById('cropImage');
                img.src = e.target.result;
                document.getElementById('cropModal').classList.remove('hidden');
                
                if (cropper) cropper.destroy();
                
                setTimeout(() => {
                    cropper = new Cropper(img, {
                        aspectRatio: 3 / 2,
                        viewMode: 1,
                        dragMode: 'move',
                        autoCropArea: 0.8,
                        responsive: true,
                        guides: true,
                        center: true,
                        cropBoxMovable: true,
                        cropBoxResizable: true,
                    });
                }, 200);
            };
            reader.onerror = function(e) {
                console.error('FileReader error:', e);
                alert('Erreur lors de la lecture du fichier');
                event.target.value = '';
            };
            reader.readAsDataURL(file);
        }

        function showEditCropModal(event) {
            const file = event.target.files[0];
            if (!file) return;
            
            currentMode = 'edit';
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('cropImage');
                img.src = e.target.result;
                document.getElementById('cropModal').classList.remove('hidden');
                
                if (cropper) cropper.destroy();
                
                setTimeout(() => {
                    cropper = new Cropper(img, {
                        aspectRatio: 3 / 2,
                        viewMode: 1,
                        dragMode: 'move',
                        autoCropArea: 0.8,
                        responsive: true,
                        guides: true,
                        center: true,
                        cropBoxMovable: true,
                        cropBoxResizable: true,
                    });
                }, 200);
            };
            reader.readAsDataURL(file);
        }

        function rotateCrop(degree) {
            if (cropper) cropper.rotate(degree);
        }

        function flipCrop(direction) {
            if (!cropper) return;
            if (direction === 'horizontal') {
                cropper.scaleX(-cropper.getData().scaleX || -1);
            } else {
                cropper.scaleY(-cropper.getData().scaleY || -1);
            }
        }

        function applyCrop() {
            if (!cropper) {
                alert('Erreur: Cropper non initialisé');
                return;
            }
            
            try {
                const canvas = cropper.getCroppedCanvas({
                    width: 600,
                    height: 400,
                });
                
                if (!canvas) {
                    alert('Erreur lors du recadrage');
                    return;
                }
                
                // Convertir en base64 avec qualité réduite pour éviter les problèmes
                const croppedImage = canvas.toDataURL('image/jpeg', 0.8);
                console.log('Cropped image length:', croppedImage.length);
                console.log('Cropped image prefix:', croppedImage.substring(0, 50));
                
                // Vérifier que le base64 est valide
                if (!croppedImage.startsWith('data:image/jpeg;base64,')) {
                    console.error('Invalid base64 format');
                    alert('Format d\'image invalide');
                    return;
                }
                
                if (currentMode === 'add') {
                    document.getElementById('croppedImage').value = croppedImage;
                    console.log('Set croppedImage for add mode');
                } else {
                    document.getElementById('editCroppedImage').value = croppedImage;
                    console.log('Set editCroppedImage for edit mode');
                }
                
                closeCropModal();
                alert('✓ Image recadrée! Cliquez sur Ajouter/Enregistrer pour sauvegarder.');
            } catch(e) {
                console.error('Crop error:', e);
                alert('Erreur: ' + e.message);
            }
        }

        function closeCropModal() {
            document.getElementById('cropModal').classList.add('hidden');
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
        }

        function editNews(btn) {
            document.getElementById('editForm').action = btn.getAttribute('data-url');
            document.getElementById('editTitle').value = btn.getAttribute('data-title');
            document.getElementById('editContent').value = btn.getAttribute('data-content');
            document.getElementById('editActive').checked = btn.getAttribute('data-active') === '1';
            document.getElementById('editModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('editModal').classList.add('hidden');
        }
    </script>
    
    <!-- Bottom Navigation Bar Mobile -->
    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 z-50 flex lg:hidden justify-around items-center pt-2 pb-safe-offset-2 px-1 shadow-[0_-4px_15px_rgba(0,0,0,0.05)]">
        <a href="{{ route('admin.all') }}" class="flex flex-col items-center p-2 text-slate-400 hover:text-purple-600">
            <i class="fas fa-globe text-xl mb-1"></i>
            <span class="text-[10px]">Général</span>
        </a>
        <a href="{{ route('admin.due') }}" class="flex flex-col items-center p-2 text-slate-400 hover:text-red-600">
            <i class="fas fa-taxi text-xl mb-1"></i>
            <span class="text-[10px]">Due</span>
        </a>
        <a href="{{ route('admin.uno') }}" class="flex flex-col items-center p-2 text-slate-400 hover:text-blue-600">
            <i class="fas fa-taxi text-xl mb-1"></i>
            <span class="text-[10px]">Uno</span>
        </a>
        <a href="{{ route('news.index') }}" class="flex flex-col items-center p-2 text-emerald-600 font-bold">
            <i class="fas fa-newspaper text-xl mb-1"></i>
            <span class="text-[10px]">Actualités</span>
        </a>
    </nav>
</body>
</html>
