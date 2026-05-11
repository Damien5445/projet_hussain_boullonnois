<?php
session_start();
include "config.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="../module/style.css">
</head>
<body>

<header>
    <h1>Connexion</h1>
</header>

<div class="container">

<form method="POST">
    <label>Email :</label>
    <input type="email" name="email" required>

    <label>Mot de passe :</label>
    <input type="password" name="mdp" required>

    <button type="submit">Se connecter</button>

    <p> Vous n'avez pas de compte ? <a href="inscription.php">S'inscrire</a></p>
</form>



<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $mdp = $_POST['mdp'];

    $req = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $req->execute([$email]);
    $user = $req->fetch();

    if ($user && password_verify($mdp, $user['mdp'])) {
        $_SESSION['user'] = $user;
        header("Location: ../index.php");
    } else {
        echo "<p style='color:red;'>Identifiants incorrects</p>";
    }
}
?>

</div>
</body>
</html>