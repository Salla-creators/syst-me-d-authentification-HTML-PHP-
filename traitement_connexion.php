<?php
session_start();
$connexion = new mysqli("localhost", "root", "", "mon_site");

$email = $_POST['email'];
$mot_de_passe = $_POST['mot_de_passe'];

$requete = "SELECT * FROM utilisateurs WHERE email = ?";
$stmt = $connexion->prepare($requete);
$stmt->bind_param("s", $email);
$stmt->execute();

$resultat = $stmt->get_result();
$utilisateur = $resultat->fetch_assoc();

if ($utilisateur && password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {
    $_SESSION['utilisateur'] = $utilisateur['nom'];
    echo "Connexion réussie ! Bienvenue " . $utilisateur['nom'];
} else {
    echo "Email ou mot de passe incorrect";
}
?>