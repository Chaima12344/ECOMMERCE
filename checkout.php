<?php
session_start();
require 'inc/header.php';

$db = new PDO('sqlite:database.db');
$panier = $_SESSION['panier'] ?? [];

if (!$panier) {
    echo "<p>Votre panier est vide.</p>";
    require 'inc/footer.php';
    exit();
}

// Récupérer les produits
$ids = implode(',', array_keys($panier));
$stmt = $db->query("SELECT * FROM produits WHERE id IN ($ids)");
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
foreach ($produits as $p) {
    $total += $p['prix'] * $panier[$p['id']];
}
?>

<h1>Résumé de votre commande</h1>

<ul>
<?php foreach ($produits as $p): ?>
    <li>
        <?php echo $p['nom']; ?> x <?php echo $panier[$p['id']]; ?> = <?php echo number_format($p['prix'] * $panier[$p['id']], 0, ',', ' '); ?> DA
    </li>
<?php endforeach; ?>
</ul>

<p><strong>Total à payer : <?php echo number_format($total, 0, ',', ' '); ?> DA</strong></p>

<p>Merci pour votre commande !</p>

<?php
// Vider le panier après validation
unset($_SESSION['panier']);
require 'inc/footer.php';
?>
