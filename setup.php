<?php
// setup.php : création BDD + table + produits de test

try {
    $db = new PDO('sqlite:database.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Création de la table produits si elle n'existe pas
    $db->exec("
        CREATE TABLE IF NOT EXISTS produits (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nom TEXT,
            description TEXT,
            prix REAL,
            image TEXT
        );
    ");

    // Vérifier si la table est vide avant d'insérer les produits
    $count = $db->query("SELECT COUNT(*) FROM produits")->fetchColumn();

    if ($count == 0) {
        $db->exec("DELETE FROM produits");
        // Insertion de produits
        $db->exec("
            INSERT INTO produits (nom, description, prix, image) VALUES
            ('Smartphone X', 'Smartphone puissant et moderne', 150000, 'phone.jpg'),
            ('Casque Bluetooth', 'Casque sans fil avec réduction de bruit', 55000, 'casque.jpg'),
            ('Ordinateur Portable', 'Ordinateur portable performant', 250000, 'laptop.jpg'),
            ('Montre Connectée', 'Smart watch élégante', 35000, 'montre.jpg')
        ");
        echo "✔ Base de données créée et produits ajoutés !";
    } else {
        echo "ℹ️ La table contient déjà des produits. Aucun ajout effectué.";
    }

} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage();
}
