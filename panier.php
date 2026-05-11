<?php
session_start();

include "php/config.php";

if (!isset($_SESSION['user'])) {
    header("Location: php/login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];

$req = $pdo->prepare("
    SELECT panier.*, montres.nom, montres.prix, montres.image
    FROM panier
    JOIN montres ON panier.montre_id = montres.id
    WHERE panier.user_id = ?
");

$req->execute([$user_id]);

$articles = $req->fetchAll();

$total = 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Panier</title>
    <link rel="stylesheet" href="module/style.css">
</head>
<body>

<header>
    <h1>Votre panier</h1>

    <a href="index.php" class="logout-btn">
        Retour boutique
    </a>
</header>

<br> <br>
<div class="panier-container">

<?php foreach($articles as $article): ?>

    <?php $sousTotal = $article['prix'] * $article['quantite']; ?>
    <?php $total += $sousTotal; ?>

    <div class="panier-card">

        <img src="<?= $article['image'] ?>">

        <div class="panier-info">

            <h2><?= $article['nom'] ?></h2>

            <p>Prix : <?= $article['prix'] ?> €</p>

            <p>Quantité : <?= $article['quantite'] ?></p>

            <p>
                Sous-total :
                <?= $sousTotal ?> €
            </p>

            <a href="php/supprimer_panier.php?id=<?= $article['id'] ?>">
                <button class="remove-btn">
                    Retirer
                </button>
            </a>

        </div>

    </div>

<?php endforeach; ?>

<?php
if($total == 0){
    echo "<div class='empty-cart'>
            Il n'y a aucun article dans votre panier.
          </div>";
}
?>
<br><br>
<div class="total">

    Total :
    <?= $total ?> €

</div>

<button class="buy-btn">
    Passer commande
</button>

</div>

</body>
</html>