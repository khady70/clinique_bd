<?php
session_start();
include('../includes/db_connect.php');

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$email = $_SESSION['admin'];

// Récupérer les personnes connectées
$patients_connectes = mysqli_query($conn, "SELECT nom, email FROM patient WHERE est_connecte = 1");
$medecins_connectes = mysqli_query($conn, "SELECT nom, email FROM medecin WHERE est_connecte = 1");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord Administrateur</title>
    <link rel="stylesheet" href="style_admin.css">
</head>
<body>
<div class="dashboard">
    <h2>Tableau de bord de l’Administrateur 🧭</h2>
    <h3>Patients connectés</h3>
    <table>
        <tr><th>Nom</th><th>Email</th></tr>
        <?php while ($row = mysqli_fetch_assoc($patients_connectes)) { ?>
            <tr>
                <td><?php echo $row['nom']; ?></td>
                <td><?php echo $row['email']; ?></td>
            </tr>
        <?php } ?>
    </table>

    <h3>Médecins connectés</h3>
    <table>
        <tr><th>Nom</th><th>Email</th></tr>
        <?php while ($row = mysqli_fetch_assoc($medecins_connectes)) { ?>
            <tr>
                <td><?php echo $row['nom']; ?></td>
                <td><?php echo $row['email']; ?></td>
            </tr>
        <?php } ?>
    </table>
    <a href="../logout.php" class="btn">Se déconnecter</a>
</div>
</body>
</html>
