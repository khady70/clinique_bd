<?php
session_start();
include('../includes/db_connect.php');

if (!isset($_SESSION['patient'])) {
    header("Location: login_patient.php");
    exit();
}

$email = $_SESSION['patient'];

// Récupérer les infos du patient
$query = "SELECT * FROM patient WHERE email='$email'";
$result = mysqli_query($conn, $query);
$patient = mysqli_fetch_assoc($result);

// Récupérer les rendez-vous du patient
$rendezvous = mysqli_query($conn, "SELECT * FROM rendezvous WHERE patient_email='$email'");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord Patient</title>
    <link rel="stylesheet" href="style_patient.css">
</head>
<body>
<div class="dashboard">
    <h2>Bienvenue, <?php echo $patient['nom']; ?> 👋</h2>
    <p>Email : <?php echo $patient['email']; ?></p>
    <h3>Mes rendez-vous</h3>
    <table>
        <tr><th>Date</th><th>Médecin</th><th>Statut</th></tr>
        <?php while ($row = mysqli_fetch_assoc($rendezvous)) { ?>
            <tr>
                <td><?php echo $row['date_rdv']; ?></td>
                <td><?php echo $row['medecin_nom']; ?></td>
                <td><?php echo $row['statut']; ?></td>
            </tr>
        <?php } ?>
    </table>
    <a href="../logout.php" class="btn">Se déconnecter</a>
</div>
</body>
</html>
