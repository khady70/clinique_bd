<?php

$email='test@exemple.com';
$password='123456';
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $assword = $_POST['password'];

    if ($email == "test@exemple.com" && $password == "123456") {
        // Sauvegarde en session
        $_SESSION['email'] = $email;

        // Redirection vers la page tableau
        header("Location: medecin_dashboard.php");
        exit();
    } else {
        echo "<p style='color:red; text-align:center;'>Identifiants incorrects.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Médecin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="login-container">
    <h2>Connexion Médecin</h2>
    <?php if(isset($erreur)) echo "<p class='error'>$erreur</p>"; ?>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="mot_de_passe" placeholder="Mot de passe" required><br>
        <button type="submit" name="login">Se connecter</button>
    </form>
</div>


</body>
</html>
