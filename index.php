<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: php/login.php");
    exit();
}

include "php/config.php"; 

// Récupérer les montres
$req = $pdo->query("SELECT * FROM montres");
$montres = $req->fetchAll();

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Boutique de Montres</title>
    <link rel="stylesheet" href="module/style.css">
</head>
<body>

<header>
    <h1>Boutique de Montres</h1>
    <br>
    <div class="header-right">
        <span>
            Bienvenue <?= htmlspecialchars($_SESSION['user']['email']) ?>
        </span>
        <a href="panier.php" class="cart-btn">
            🛒Panier
        </a>
        <br>
        <a href="php/logout.php" class="logout-btn">
            Se déconnecter
        </a>
    </div>
</header>
    <br>
<section class="hero">
    <h2>Découvrez nos montres de luxe</h2>
    <p>Élégance • Performance • Prestige</p>
    <br><br>
</section>

<div class="products">

    <?php foreach($montres as $montre): ?>

        <div class="card">
            <h3><?= htmlspecialchars($montre['nom']) ?></h3>

            <img src="<?= $montre['image'] ?>" alt="Montre">

            <p>
                <?= htmlspecialchars($montre['description']) ?>
            </p>

            <div class="price">
                <?= $montre['prix'] ?> €
            </div>

            <a href="produit.php?id=<?= $montre['id'] ?>">
                <button>Acheter</button>
            </a>

        </div>

    <?php endforeach; ?>

</div>

</body>
</html>

