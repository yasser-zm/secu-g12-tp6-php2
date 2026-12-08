<?php

// addPerson.php : traitement (cote serveur) de l ajout d'une personne
// validation cote serveur obligatoire, puis redirection vers index.php


// ici on reprend la session pour modifier $persons depuis cette page (vu dans le slide 125)
session_start();

// ici on utilise une condition (slide 67) avec la superglobale $_SERVER (vu dans les slides 76 et 77)
// pour refuser tout acces qui n est pas une requete POST (vu dans les slides 91 a 93)
// operateurs logiques || et ! (vu dans le slide 66)
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['persons'])) {
    // redirection avec header location (enonce du tp, slide 8)
    header('Location: index.php');
    exit;
}

// ici on recupere les donnees envoyees par le formulaire avec la superglobale $_POST (vu dans les slides 78 et 91 a 93)
// on utilise l operateur ternaire (slide 130) avec isset (slide 130) et trim (slide 130) pour retirer les espaces inutiles
$nom    = isset($_POST['nom'])    ? trim($_POST['nom'])    : '';
$prenom = isset($_POST['prenom']) ? trim($_POST['prenom']) : '';
$points = isset($_POST['points']) ? trim($_POST['points']) : '';

// ici on declare un tableau indexe vide qui contiendra les messages d erreur (vu dans le slide 63)
$erreurs = [];


// ici on utilise des conditions (slide 67) et la fonction strlen (slide 130)
if (strlen($nom) === 0) {
    $erreurs[] = "Le nom est obligatoire.";          // ajout dans un tableau indexe (slide 63)
}
if (strlen($prenom) === 0) {
    $erreurs[] = "Le prénom est obligatoire.";
}

// ici on teste le type avec is_numeric (tests de type, vu dans le slide 130) et on utilise le casting (int) (vu dans le slide 62)
// avec les operateurs logiques || et ! (vu dans le slide 66)
// pour verifier que les points forment un entier positif ou nul
if (!is_numeric($points) || (int)$points != $points || (int)$points < 0) {
    $erreurs[] = "Les points doivent être un nombre entier positif ou nul.";
}

// ici on utilise count (slide 65) : s il y a des erreurs, on les garde dans la session (slide 125)
// ainsi que les valeurs saisies (tableau associatif, slide 64), puis on retourne au formulaire
if (count($erreurs) > 0) {
    $_SESSION['erreurs'] = $erreurs;
    $_SESSION['old'] = ["nom" => $nom, "prenom" => $prenom, "points" => $points];
    header('Location: formAdd.php');
    exit;
}

// ici on ajoute un nouveau tableau associatif (slide 64) a la fin du tableau $persons stocke en session (slides 63 et 125)
// le casting (int) (slide 62) garantit que les points sont stockes comme un entier
$_SESSION['persons'][] = [
    "nom"    => $nom,
    "prenom" => $prenom,
    "points" => (int)$points
];

// ici on redirige vers index.php avec header location (enonce du tp, slide 8)
header('Location: index.php');
exit;