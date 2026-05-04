<?php
/**
 * Script d'installation pour la table fcm_tokens sur Hostinger
 * À exécuter une fois sur: https://votredomaine.com/setup_fcm_tokens.php
 */

// Charger la configuration Laravel
require __DIR__ . '/../vendor/autoload.php';

try {
    // Utiliser la configuration Laravel
    $app = require_once __DIR__ . '/../bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
    
    // Récupérer la configuration de la base de données depuis Laravel
    $config = config('database.connections.mysql');
    
    $host = $config['host'];
    $database = $config['database'];
    $username = $config['username'];
    $password = $config['password'];
    $charset = $config['charset'] ?? 'utf8mb4';
    $collation = $config['collation'] ?? 'utf8mb4_unicode_ci';
    
} catch (Exception $e) {
    // Fallback si Laravel n'est pas disponible
    $host = $_ENV['DB_HOST'] ?? 'localhost';
    $database = $_ENV['DB_DATABASE'] ?? 'votre_base';
    $username = $_ENV['DB_USERNAME'] ?? 'votre_utilisateur';
    $password = $_ENV['DB_PASSWORD'] ?? 'votre_motdepasse';
    $charset = 'utf8mb4';
    $collation = 'utf8mb4_unicode_ci';
}

try {
    // Connexion à la base de données
    $dsn = "mysql:host=$host;dbname=$database;charset=$charset";
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h1>🔧 Installation Table FCM Tokens</h1>";
    echo "<p><strong>Base de données:</strong> $database@$host</p>";
    echo "<p><strong>Utilisateur:</strong> $username</p>";
    echo "<hr>";
    
    // Vérifier si la table existe déjà
    $stmt = $pdo->prepare("SHOW TABLES LIKE 'fcm_tokens'");
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: orange;'>⚠️ La table 'fcm_tokens' existe déjà.</p>";
        
        // Afficher la structure
        $stmt = $pdo->prepare("DESCRIBE fcm_tokens");
        $stmt->execute();
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<h3>📊 Structure actuelle:</h3>";
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>Champ</th><th>Type</th><th>Null</th><th>Key</th></tr>";
        foreach ($columns as $column) {
            echo "<tr>";
            echo "<td>{$column['Field']}</td>";
            echo "<td>{$column['Type']}</td>";
            echo "<td>{$column['Null']}</td>";
            echo "<td>{$column['Key']}</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Compter les tokens existants
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM fcm_tokens");
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo "<p>📱 Tokens enregistrés: <strong>{$result['count']}</strong></p>";
        
    } else {
        echo "<p style='color: blue;'>🔨 Création de la table 'fcm_tokens'...</p>";
        
        // Créer la table
        $sql = "
        CREATE TABLE `fcm_tokens` (
          `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
          `token` varchar(255) NOT NULL,
          `user_agent` text DEFAULT NULL,
          `platform` varchar(255) DEFAULT NULL,
          `language` varchar(10) DEFAULT NULL,
          `is_active` tinyint(1) NOT NULL DEFAULT 1,
          `last_used_at` timestamp NULL DEFAULT NULL,
          `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
          `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`),
          UNIQUE KEY `fcm_tokens_token_unique` (`token`),
          KEY `fcm_tokens_token_is_active_index` (`token`, `is_active`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ";
        
        $pdo->exec($sql);
        
        echo "<p style='color: green;'>✅ Table 'fcm_tokens' créée avec succès!</p>";
        
        // Afficher la structure
        $stmt = $pdo->prepare("DESCRIBE fcm_tokens");
        $stmt->execute();
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<h3>📊 Structure créée:</h3>";
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>Champ</th><th>Type</th><th>Null</th><th>Key</th></tr>";
        foreach ($columns as $column) {
            echo "<tr>";
            echo "<td>{$column['Field']}</td>";
            echo "<td>{$column['Type']}</td>";
            echo "<td>{$column['Null']}</td>";
            echo "<td>{$column['Key']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Test d'insertion
    echo "<h3>🧪 Test d'insertion:</h3>";
    $testToken = 'test_token_' . time();
    
    $stmt = $pdo->prepare("
        INSERT INTO fcm_tokens (token, user_agent, platform, language) 
        VALUES (:token, :user_agent, :platform, :language)
    ");
    
    $stmt->execute([
        ':token' => $testToken,
        ':user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Test Agent',
        ':platform' => 'Test Platform',
        ':language' => 'fr'
    ]);
    
    echo "<p style='color: green;'>✅ Token de test inséré: <code>$testToken</code></p>";
    
    // Supprimer le token de test
    $stmt = $pdo->prepare("DELETE FROM fcm_tokens WHERE token = :token");
    $stmt->execute([':token' => $testToken]);
    
    echo "<p style='color: blue;'>🧹 Token de test supprimé</p>";
    
    echo "<h3>🎯 Prochaines étapes:</h3>";
    echo "<ol>";
    echo "<li>✅ Table FCM tokens créée</li>";
    echo "<li>📱 Ouvrir l'app admin sur mobile</li>";
    echo "<li>🔔 Accepter les permissions de notification</li>";
    echo "<li>🧪 Cliquer sur 'Diagnostic' pour vérifier</li>";
    echo "<li>📲 Les tokens FCM seront maintenant enregistrés</li>";
    echo "</ol>";
    
    echo "<p><strong>⚠️</strong> Supprimez ce fichier après installation pour des raisons de sécurité!</p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Erreur de base de données: " . $e->getMessage() . "</p>";
    echo "<p>Vérifiez vos identifiants de base de données dans le fichier .env</p>";
}

echo "<hr>";
echo "<p><a href='/admin/due'>→ Accéder à l'admin</a></p>";
?>
