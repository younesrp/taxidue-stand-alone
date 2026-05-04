<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Boutons</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 p-8">
    <h1 class="text-2xl font-bold mb-4">🧪 Test des boutons</h1>
    
    <div class="space-y-4">
        <!-- Bouton Télécharger l'app -->
        <button onclick="testDownload()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors duration-200 shadow-lg">
            <i class="fas fa-download mr-2"></i>
            <span class="hidden sm:inline">Télécharger l'app</span>
            <span class="sm:hidden">App</span>
        </button>
        
        <!-- Bouton Test Notification -->
        <button onclick="testNotification()" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors duration-200 shadow-lg">
            <i class="fas fa-bell mr-2"></i>
            <span class="hidden sm:inline">Test Notif</span>
            <span class="sm:hidden">Test</span>
        </button>
        
        <!-- Bouton Diagnostic FCM -->
        <button onclick="testDiagnostic()" class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors duration-200 shadow-lg">
            <i class="fas fa-stethoscope mr-2"></i>
            <span class="hidden sm:inline">Diagnostic</span>
            <span class="sm:hidden">Diag</span>
        </button>
        
        <!-- Bouton Refresh Manuel -->
        <button onclick="testRefresh()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors duration-200 shadow-lg">
            <i class="fas fa-sync-alt mr-2"></i>
            <span class="hidden sm:inline">Refresh</span>
            <span class="sm:hidden">↻</span>
        </button>
    </div>
    
    <div id="log" class="mt-8 p-4 bg-gray-800 text-white rounded-lg font-mono text-sm max-h-96 overflow-y-auto"></div>
    
    <script>
        function log(message) {
            const logDiv = document.getElementById('log');
            logDiv.innerHTML += message + '<br>';
            console.log(message);
        }
        
        function testDownload() {
            log('🟢 Bouton Télécharger cliqué!');
            alert('Bouton Télécharger fonctionne!');
        }
        
        function testNotification() {
            log('🟣 Bouton Test Notif cliqué!');
            alert('Bouton Test Notif fonctionne!');
        }
        
        function testDiagnostic() {
            log('🟠 Bouton Diagnostic cliqué!');
            alert('Bouton Diagnostic fonctionne!');
        }
        
        function testRefresh() {
            log('🔵 Bouton Refresh cliqué!');
            alert('Bouton Refresh fonctionne!');
        }
        
        // Test au chargement
        log('🚀 Page de test chargée');
        log('📱 User Agent: ' + navigator.userAgent);
        log('🖥️ Platform: ' + navigator.platform);
        log('📏 Screen width: ' + window.innerWidth);
    </script>
</body>
</html>
