<?php
/**
 * Script d'installation manuel pour la table fcm_tokens sur Hostinger
 * Version qui demande les informations de base de données
 */

echo "<h1>🔧 Installation Table FCM Tokens (Version Manuel)</h1>";

// Vérifier si le formulaire a été soumis
if ($_POST['submit'] ?? false) {
    $host = $_POST['host'] ?? 'localhost';
    $database = $_POST['database'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    echo "<p><strong>Base de données:</strong> $database@$host</p>";
    echo "<p><strong>Utilisateur:</strong> $username</p>";
    echo "<p><strong>Mot de passe:</strong> " . ($password ? '***' : 'vide') . "</p>";
    echo "<hr>";
    
    try {
        // Connexion à la base de données
        $dsn = "mysql:host=$host;dbname=$database;charset=utf8mb4";
        $pdo = new PDO($dsn, $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        echo "<p style='color: green;'>✅ Connexion à la base de données réussie!</p>";
        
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
        
        if (strpos($e->getMessage(), 'Access denied') !== false) {
            echo "<p><strong>Solution probable:</strong></p>";
            echo "<ul>";
            echo "<li>Vérifiez que les identifiants sont corrects</li>";
            echo "<li>Assurez-vous que l'utilisateur a les permissions sur la base de données</li>";
            echo "<li>Contactez le support Hostinger si nécessaire</li>";
            echo "</ul>";
        }
        
        echo "<p><a href='javascript:history.back()'>← Retour au formulaire</a></p>";
    }
    
} else {
    // Afficher le formulaire
    echo "<p>Veuillez entrer les informations de votre base de données Hostinger:</p>";
    
    echo "<form method='post' style='max-width: 500px;'>";
    echo "<div style='margin-bottom: 15px;'>";
    echo "<label for='host' style='display: block; margin-bottom: 5px;'><strong>Hôte:</strong></label>";
    echo "<input type='text' id='host' name='host' value='localhost' required style='width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;'>";
    echo "</div>";
    
    echo "<div style='margin-bottom: 15px;'>";
    echo "<label for='database' style='display: block; margin-bottom: 5px;'><strong>Base de données:</strong></label>";
    echo "<input type='text' id='database' name='database' required style='width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;'>";
    echo "</div>";
    
    echo "<div style='margin-bottom: 15px;'>";
    echo "<label for='username' style='display: block; margin-bottom: 5px;'><strong>Nom d'utilisateur:</strong></label>";
    echo "<input type='text' id='username' name='username' required style='width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;'>";
    echo "</div>";
    
    echo "<div style='margin-bottom: 15px;'>";
    echo "<label for='password' style='display: block; margin-bottom: 5px;'><strong>Mot de passe:</strong></label>";
    echo "<input type='password' id='password' name='password' required style='width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;'>";
    echo "</div>";
    
    echo "<div style='margin-bottom: 15px;'>";
    echo "<input type='submit' name='submit' value='Créer la table fcm_tokens' style='background: #007cba; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;'>";
    echo "</div>";
    echo "</form>";
    
    echo "<h3>💡 Où trouver ces informations sur Hostinger:</h3>";
    echo "<ol>";
    echo "<li><strong>Hôte:</strong> Généralement 'localhost'</li>";
    echo "<li><strong>Base de données:</strong> Dans Hostinger → Hébergement → Gérer → Base de données</li>";
    echo "<li><strong>Nom d'utilisateur:</strong> Le même que pour phpMyAdmin</li>";
    echo "<li><strong>Mot de passe:</strong> Le mot de passe de la base de données</li>";
    echo "</ol>";
}

echo "<hr>";
echo "<p><a href='/admin/due'>→ Accéder à l'admin</a></p>";
?>
