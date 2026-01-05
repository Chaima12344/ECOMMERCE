<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>chaima Boutique</title>
    <link href="https://fonts.googleapis.com/css2?family=Lateef&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
<header>
    <div class="container header-container">
        <h1 class="logo">Chaima Boutique</h1>
        <nav>
            <a href="produits.php">Produits</a>
            <a href="cart.php">Panier 🛒</a>
        </nav>
    </div>
</header>

<main class="container">
 <h2 style="text-align:center; color:#ff69b4; margin-top:20px;">
      🌸🦋 Offrez-vous un petit bonheur aujourd'hui 🦋🌸
    </h2>
    
    <p style="text-align:center; font-size:16px; color:#555; margin-bottom:30px; font-family:'Roboto', sans-serif; font-weight:bold;">
     🍓Découvrez nos produits et trouvez votre coup de cœur🍓
</p>



 <!-- Ton contenu principal ici -->
</main>



<!-- Script pour changer la couleur du logo toutes les secondes -->
<script>
    const logo = document.querySelector('.logo');

    function getRandomColor() {
        const letters = '0123456789ABCDEF';
        let color = '#';
        for(let i = 0; i < 6; i++) {
            color += letters[Math.floor(Math.random() * 16)];
        }
        return color;
    }

    setInterval(() => {
        logo.style.color = getRandomColor();
    }, 1000);
</script>
</body>
</html>
