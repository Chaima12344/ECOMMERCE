<?php
session_start();
require 'inc/header.php';

$db = new PDO('sqlite:database.db');
$panier = $_SESSION['panier'] ?? [];

// Modifier quantité ou vider le panier
if (isset($_GET['action'])) {
    $id = (int)($_GET['id'] ?? 0);
    switch ($_GET['action']) {
        case 'add':
            $_SESSION['panier'][$id]++;
            break;
        case 'remove':
            $_SESSION['panier'][$id]--;
            if ($_SESSION['panier'][$id] <= 0) unset($_SESSION['panier'][$id]);
            break;
        case 'delete':
            unset($_SESSION['panier'][$id]);
            break;
        case 'clear':
            $_SESSION['panier'] = [];
            break;
    }
    header('Location: cart.php');
    exit();
}

// Récupérer les produits du panier
$produits = [];
$total = 0;
if ($panier) {
    $ids = implode(',', array_keys($panier));
    $stmt = $db->query("SELECT * FROM produits WHERE id IN ($ids)");
    $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($produits as $p) {
        $total += $p['prix'] * $panier[$p['id']];
    }
}
?>

<h1>Mon Panier</h1>

<?php if ($panier && $produits): ?>
    <table>
        <tr>
            <th>Produit</th>
            <th>Prix</th>
            <th>Quantité</th>
            <th>Sous-total</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($produits as $p): ?>
            <tr>
                <td><?php echo $p['nom']; ?></td>
                <td><?php echo number_format($p['prix'], 0, ',', ' '); ?> DA</td>
                <td><?php echo $panier[$p['id']]; ?></td>
                <td><?php echo number_format($p['prix'] * $panier[$p['id']], 0, ',', ' '); ?> DA</td>
                <td>
                    <a href="cart.php?action=add&id=<?php echo $p['id']; ?>">+</a>
                    <a href="cart.php?action=remove&id=<?php echo $p['id']; ?>">−</a>
                    <a href="cart.php?action=delete&id=<?php echo $p['id']; ?>">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    <p><strong>Total : <?php echo number_format($total, 0, ',', ' '); ?> DA</strong></p>
    <a href="cart.php?action=clear" class="btn">Vider le panier</a>
    <a href="checkout.php" class="btn primary">Passer à la commande</a>
<?php else: ?>
    <p>Votre panier est vide.</p>
<?php endif; ?>

<?php require 'inc/footer.php'; ?>
