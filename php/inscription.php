<?php include "config.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Incription</title>
    <link rel="stylesheet" href="../module/style.css">
</head>
<body>

<header>
    <h1>Inscription</h1>
</header>

<div class="container">
    
<form method="POST">
    <label>Email :</label>
    <input type="email" name="email" required>

    <label>Mot de passe :</label>
    <input type="password" name="mdp" required>

    <button type="submit">S'inscrire</button>

    <p> Vous avez déjà un compte ? <a href="login.php">Se connecter</a></p>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $mdp = $_POST['mdp'];

    // Vérifier si l'utilisateur existe déjà
    $check = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $check->execute([$email]);

    if ($check->rowCount() > 0) {
        echo "<p style='color:red;'>Cet email est déjà utilisé</p>";
    } else {
        // Hasher le mot de passe (TRÈS IMPORTANT)
        $mdpHash = password_hash($mdp, PASSWORD_DEFAULT);

        // Insérer dans la base
        $req = $pdo->prepare("INSERT INTO users (email, mdp) VALUES (?, ?)");
        $req->execute([$email, $mdpHash]);

        echo "<p style='color:green;'>Inscription réussie !</p>";
    }
}
?>

</div>
</body>
</html>