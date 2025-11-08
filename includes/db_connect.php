<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "clinique_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}
?>
