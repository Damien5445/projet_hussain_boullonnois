<?php
session_start();

include "config.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Produit introuvable");
}

$montre_id = $_GET['id'];
$user_id = $_SESSION['user']['id'];

/* Vérifier si déjà dans le panier */

$check = $pdo->prepare("
    SELECT * FROM panier
    WHERE user_id = ? AND montre_id = ?
");

$check->execute([$user_id, $montre_id]);

$item = $check->fetch();

if ($item) {

    /* augmenter quantité */

    $update = $pdo->prepare("
        UPDATE panier
        SET quantite = quantite + 1
        WHERE id = ?
    ");

    $update->execute([$item['id']]);

} else {

    /* ajouter au panier */

    $insert = $pdo->prepare("
        INSERT INTO panier (user_id, montre_id)
        VALUES (?, ?)
    ");

    $insert->execute([$user_id, $montre_id]);
}

header("Location: ../panier.php");
exit();
?>