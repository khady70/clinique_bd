<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if ($email == "test@exemple.com" && $password == "123456") {
        // Sauvegarde en session
        $_SESSION['email'] = $email;

        // Redirection vers la page tableau
        header("Location: Administration.php");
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
    <title>Connexion Patient</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>


    <div class="login-container">
        <h2>Connexion Patient</h2>
        <?php if(isset($erreur)) echo "<p class='error'>$erreur</p>"; ?>
        <form method="POST">
            <input type="texte" name="nom" placeholder="Votre nom" required><br>
            <input type="texte" name="prenom" placeholder="Votre prenom" required><br>
            <input type="email" name="email" placeholder="Votre email" required><br>
            <input type="password" name="mot_de_passe" placeholder="Votre mot de passe" required><br>
            <button type="submit" name="login">Se connecter</button>
        </form>
    </div>
</body>
</html>
