<?php
session_start();  // toujours en premier
require 'inc/header.php';

// Connexion à la BDD
$db = new PDO('sqlite:database.db');

// Initialiser le panier si inexistant
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

// Ajouter un produit au panier
if (isset($_GET['action']) && $_GET['action'] === 'add' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    if (isset($_SESSION['panier'][$id])) {
        $_SESSION['panier'][$id] += 1;
    } else {
        $_SESSION['panier'][$id] = 1;
    }

    header('Location: produits.php');
    exit();
}

// Récupérer les produits
$produits = $db->query("SELECT * FROM produits")->fetchAll(PDO::FETCH_ASSOC);
?>

<h1 class="quran-kufi">
وَمَا مِن دَابَّةٍ فِي الْأَرْضِ إِلَّا عَلَى اللَّهِ رِزْقُهَا وَيَعْلَمُ مُسْتَقَرَّهَا وَمُسْتَوْدَعَهَا ۚ كُلٌّ فِي كِتَابٍ مُبِينٍ
</h1>

<div class="grid">
<?php foreach ($produits as $p): ?>
    <div class="card">
        <img src="assets/img/<?php echo $p['image']; ?>" alt="">
        <h3><?php echo $p['nom']; ?></h3>
        <p><?php echo $p['description']; ?></p>
        <strong><?php echo number_format($p['prix'], 0, ',', ' '); ?> DA</strong>
        <a class="btn primary" href="produits.php?action=add&id=<?php echo $p['id']; ?>">Ajouter au panier</a>
    </div>
<?php endforeach; ?>
</div>

<?php require 'inc/footer.php'; ?>
