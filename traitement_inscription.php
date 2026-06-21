<?php

    $connexion = new mysqli("localhost", "root", "", "mon_site");

    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $mot_de_passe = $_POST['mot_de_passe'];

    $mot_de_passe_crypt = password_hash($mot_de_passe, PASSWORD_DEFAULT);

    $requete = "INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (?, ?, ?)";

    $stmt = $connexion->prepare($requete);
    $stmt->bind_param("sss", $nom, $email, $mot_de_passe_crypt);
    if ($stmt->execute()) {
    echo "Inscription réussie ! <a href='connexion.html'>Se connecter</a>";
} else {
    echo "Erreur : " . $stmt->error;
}

?>