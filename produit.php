<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: php/login.php");
    exit();
}

include "php/config.php";

if (!isset($_GET['id'])) {
    die("Produit introuvable");
}

$id = $_GET['id'];

$req = $pdo->prepare("SELECT * FROM montres WHERE id = ?");
$req->execute([$id]);

$montre = $req->fetch();

if (!$montre) {
    die("Montre introuvable");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $montre['nom'] ?></title>
    <link rel="stylesheet" href="module/style.css">
</head>

<script>

const mainImg = document.querySelector(".main-img");

const smallImages = document.querySelectorAll(".small-images img");

smallImages.forEach(img => {

    img.addEventListener("click", () => {

        mainImg.src = img.src;

    });

});

</script>

<body>

<header>
    <h1><?= htmlspecialchars($montre['nom']) ?></h1>

    <a href="panier.php" class="cart-btn">
        🛒Panier
    </a>
    <br>
    <a href="index.php" class="logout-btn">
        Retour
    </a>
</header>
<br>
<div class="product-page">

    <div class="gallery">

        <img src="<?= $montre['image'] ?>" class="main-img">

        <div class="small-images">
            <img src="<?= $montre['image2'] ?>">
            <img src="<?= $montre['image3'] ?>">
            <img src="<?= $montre['image4'] ?>">
        </div>

    </div>

    <div class="product-info">

        <h2><?= htmlspecialchars($montre['nom']) ?></h2>

        <div class="price">
            <?= $montre['prix'] ?> €
        </div>

        <p>
            <?= htmlspecialchars($montre['description']) ?>
        </p>

        <h3>Spécifications</h3>

        <ul>
            <li><strong>Marque :</strong> <?= $montre['marque'] ?></li>
            <li><strong>Mouvement :</strong> <?= $montre['mouvement'] ?></li>
            <li><strong>Boîtier :</strong> <?= $montre['boitier'] ?></li>
            <li><strong>Étanchéité :</strong> <?= $montre['etancheite'] ?></li>
        </ul>

        <button>Acheter maintenant</button>

        <a href="php/ajouter_panier.php?id=<?= $montre['id'] ?>">
            <button>Ajouter au panier</button>
        </a>

    </div>

</div>

</body>
</html>