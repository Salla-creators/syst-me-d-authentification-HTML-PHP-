<?php
$connexion = new mysqli("localhost", "root", "", "mon_site");

if ($connexion->connect_error) {
    die("Connexion échouée : " . $connexion->connect_error);
}
echo "Connecté à la base avec succès !";
?>