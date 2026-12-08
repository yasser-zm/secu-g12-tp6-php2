<?php

// deletePerson.php : traitement (cote serveur) de la suppression d une personne
// validation cote serveur obligatoire, puis redirection vers index.php


// ici on reprend la session pour modifier $persons depuis cette page (vu dans le slide 125)
session_start();

// ici on utilise une condition (slide 67) avec la superglobale $_SERVER (slides 76 et 77)
// pour refuser tout acces qui n est pas une requete POST (slides 91 a 93)
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['persons'])) {
    header('Location: index.php');   // redirection (enonce du tp, slide 9)
    exit;
}

// ici on recupere la liste stockee en session (slide 125) et l identifiant envoye en POST (slides 78 et 91 a 93)
$persons = $_SESSION['persons'];
$id = isset($_POST['id']) ? trim($_POST['id']) : '';   // operateur ternaire, isset, trim (slide 130)

// ici on compte les lignes avec count (slide 65)
$lignes = count($persons);

// ---------------------------- validation cote serveur ----------------------------
// ici on utilise is_numeric (tests de type, slide 130), le casting (int) (slide 62) et les operateurs logiques/relationnels (slide 66)
// pour verifier que l id est un entier compris entre 1 et le nombre de lignes
if (!is_numeric($id) || (int)$id != $id || (int)$id < 1 || (int)$id > $lignes) {
    // ici on stocke le message d erreur dans la session (tableau indexe, slides 63 et 125) puis on retourne au formulaire
    $_SESSION['erreurs'] = ["L'ID doit être un entier compris entre 1 et " . $lignes . "."];
    header('Location: formDelete.php');
    exit;
}

// ---------------------------- suppression ----------------------------
// ici on utilise array_splice (fonction essentielle sur les tableaux, vu dans le slide 65) :
// elle retire 1 element a la position ($id - 1) et reindexe le tableau automatiquement
array_splice($persons, (int)$id - 1, 1);

// ici on remet la liste modifiee dans la session (slide 125)
$_SESSION['persons'] = $persons;

// ici on redirige vers index.php avec header location (enonce du tp, slide 9)
header('Location: index.php');
exit;