<?php
session_start();
include('../connexion.php');

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $mot_de_passe = sha1($_POST['mot_de_passe']);

    $sql = "SELECT * FROM admin WHERE email='$email' AND mot_de_passe='$mot_de_passe'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $admin = mysqli_fetch_assoc($result);
        $_SESSION['admin'] = $admin['id_admin'];
        header("Location: admin_dashboard.php");
        exit;
    } else {
        $erreur = "Email ou mot de passe incorrect.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Administrateur</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="login-container">
    <h2>Connexion Administrateur</h2>
    <?php if(isset($erreur)) echo "<p class='error'>$erreur</p>"; ?>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="mot_de_passe" placeholder="Mot de passe" required><br>
        <button type="submit" name="login">Se connecter</button>
    </form>
</div>
</body>
</html>
