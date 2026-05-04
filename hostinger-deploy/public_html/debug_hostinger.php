<?php
/**
 * Script de diagnostic pour vérifier ce qui est sur Hostinger
 */

echo "<h1>🔍 Diagnostic Hostinger</h1>";

// Vérifier si les fichiers existent
$files_to_check = [
    'admin.blade.php' => '../resources/views/admin.blade.php',
    'sw.js' => '../public/sw.js',
    'manifest.json' => '../public/manifest.json',
    'FCMController.php' => '../app/Http/Controllers/FCMController.php',
    'AdminAllController.php' => '../app/Http/Controllers/Admin/AdminAllController.php'
];

echo "<h2>📁 Vérification des fichiers</h2>";
foreach ($files_to_check as $name => $path) {
    if (file_exists($path)) {
        $size = filesize($path);
        $modified = date('Y-m-d H:i:s', filemtime($path));
        echo "<p style='color: green;'>✅ $name - Taille: $size bytes - Modifié: $modified</p>";
        
        // Vérifier si le bouton diagnostic est dans admin.blade.php
        if ($name === 'admin.blade.php') {
            $content = file_get_contents($path);
            if (strpos($content, 'diagnoseFCM') !== false) {
                echo "<p style='color: blue;'>📊 Bouton diagnostic trouvé dans admin.blade.php</p>";
            } else {
                echo "<p style='color: red;'>❌ Bouton diagnostic NON trouvé dans admin.blade.php</p>";
            }
            
            if (strpos($content, 'setup_fcm_tokens_manual.php') !== false) {
                echo "<p style='color: blue;'>📊 Script setup trouvé dans admin.blade.php</p>";
            }
        }
    } else {
        echo "<p style='color: red;'>❌ $name - Fichier manquant: $path</p>";
    }
}

// Vérifier le contenu du fichier admin.blade.php
echo "<h2>🔍 Analyse du fichier admin.blade.php</h2>";
$admin_file = '../resources/views/admin.blade.php';
if (file_exists($admin_file)) {
    $content = file_get_contents($admin_file);
    
    // Compter les boutons
    $download_button = substr_count($content, 'downloadApp()');
    $test_button = substr_count($content, 'testFCMNotification()');
    $diag_button = substr_count($content, 'diagnoseFCM()');
    $refresh_button = substr_count($content, 'manualRefresh()');
    
    echo "<p>📊 Boutons trouvés:</p>";
    echo "<ul>";
    echo "<li>Télécharger: $download_button</li>";
    echo "<li>Test Notif: $test_button</li>";
    echo "<li>Diagnostic: $diag_button</li>";
    echo "<li>Refresh: $refresh_button</li>";
    echo "</ul>";
    
    // Vérifier le code FCM
    if (strpos($content, 'firebase.initializeApp') !== false) {
        echo "<p style='color: green;'>✅ Code Firebase trouvé</p>";
    } else {
        echo "<p style='color: red;'>❌ Code Firebase NON trouvé</p>";
    }
    
    if (strpos($content, 'messaging.getToken') !== false) {
        echo "<p style='color: green;'>✅ Code FCM Token trouvé</p>";
    } else {
        echo "<p style='color: red;'>❌ Code FCM Token NON trouvé</p>";
    }
}

// Vérifier les routes
echo "<h2>🛣️ Vérification des routes</h2>";
$routes_file = '../routes/web.php';
if (file_exists($routes_file)) {
    $content = file_get_contents($routes_file);
    
    if (strpos($content, 'FCMController') !== false) {
        echo "<p style='color: green;'>✅ FCMController importé dans routes</p>";
    } else {
        echo "<p style='color: red;'>❌ FCMController NON importé dans routes</p>";
    }
    
    $fcm_routes = [
        '/admin/fcm-token',
        '/admin/fcm/test',
        '/admin/fcm-tokens'
    ];
    
    foreach ($fcm_routes as $route) {
        if (strpos($content, $route) !== false) {
            echo "<p style='color: green;'>✅ Route $route trouvée</p>";
        } else {
            echo "<p style='color: red;'>❌ Route $route NON trouvée</p>";
        }
    }
}

// Vérifier la table fcm_tokens
echo "<h2>🗄️ Vérification base de données</h2>";
try {
    // Utiliser les infos de connexion du script d'installation
    $host = 'localhost';
    $database = 'u967865133_ttTIJ1UMk_taxiduedb';
    $username = 'u967865133_ttTIJ1UMk_taxidueuser';
    $password = 'votre_mot_de_passe'; // À remplacer si nécessaire
    
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p style='color: green;'>✅ Connexion base de données réussie</p>";
    
    // Vérifier les tokens enregistrés
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM fcm_tokens");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "<p>📱 Tokens enregistrés: {$result['count']}</p>";
    
    if ($result['count'] > 0) {
        $stmt = $pdo->prepare("SELECT token, platform, created_at FROM fcm_tokens ORDER BY created_at DESC LIMIT 5");
        $stmt->execute();
        $tokens = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<h3>📋 Derniers tokens:</h3>";
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>Token (20 premiers)</th><th>Platform</th><th>Date</th></tr>";
        foreach ($tokens as $token) {
            echo "<tr>";
            echo "<td>" . substr($token['token'], 0, 20) . "...</td>";
            echo "<td>{$token['platform']}</td>";
            echo "<td>{$token['created_at']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Erreur base de données: " . $e->getMessage() . "</p>";
}

echo "<h2>🎯 Actions recommandées</h2>";
echo "<ol>";
echo "<li>✅ Vérifiez que tous les fichiers sont uploadés</li>";
echo "<li>✅ Videz le cache de votre navigateur mobile</li>";
echo "<li>✅ Testez l'app admin: <a href='/admin/due'>Admin</a></li>";
echo "<li>✅ Ouvrez les outils de développement sur mobile pour voir les erreurs</li>";
echo "</ol>";

echo "<hr>";
echo "<p><a href='/admin/due'>→ Accéder à l'admin</a></p>";
?>
