<?php
session_start();
include('../includes/db_connect.php');

if (!isset($_SESSION['medecin'])) {
    header("Location: login_medecin.php");
    exit();
}

$email = $_SESSION['medecin'];

// Récupérer les infos du médecin
$query = "SELECT * FROM medecin WHERE email='$email'";
$result = mysqli_query($conn, $query);
$medecin = mysqli_fetch_assoc($result);

// Récupérer les rendez-vous du médecin
$rendezvous = mysqli_query($conn, "SELECT * FROM rendezvous WHERE medecin_email='$email'");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord Médecin</title>
    <link rel="stylesheet" href="style_medecin.css">
</head>
<body>
<div class="dashboard">
    <h2>Bienvenue Dr. <?php echo $medecin['nom']; ?> 👨‍⚕️</h2>
    <p>Spécialité : <?php echo $medecin['specialite']; ?></p>
    <h3>Rendez-vous du jour</h3>
    <table>
        <tr><th>Patient</th><th>Date</th><th>Statut</th></tr>
        <?php while ($row = mysqli_fetch_assoc($rendezvous)) { ?>
            <tr>
                <td><?php echo $row['patient_nom']; ?></td>
                <td><?php echo $row['date_rdv']; ?></td>
                <td><?php echo $row['statut']; ?></td>
            </tr>
        <?php } ?>
    </table>
    <a href="../logout.php" class="btn">Se déconnecter</a>
</div>
</body>
</html>
