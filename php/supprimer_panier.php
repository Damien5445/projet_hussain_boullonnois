<?php
session_start();

include "config.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Article introuvable");
}

$id = $_GET['id'];

$user_id = $_SESSION['user']['id'];

/* sécurité : supprimer seulement
   les articles du panier de l'utilisateur */

$delete = $pdo->prepare("
    DELETE FROM panier
    WHERE id = ? AND user_id = ?
");

$delete->execute([$id, $user_id]);

header("Location: ../panier.php");
exit();
?>