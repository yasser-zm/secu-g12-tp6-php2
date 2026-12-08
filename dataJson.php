<?php

// dataJson.php : affiche le contenu du tableau au format json (console tableau)

// ici on reprend la session pour lire $persons (vu dans le slide 125)
session_start();

// ici on utilise une condition (slide 67) et isset (slide 130) : sans liste en session, retour a index.php
if (!isset($_SESSION['persons'])) {
    header('Location: index.php');   // redirection (enonce du tp, slide 10)
    exit;
}

//  on lit la liste dans la session (slide 125) : tableau indexe de tableaux associatifs (slides 63 et 64)
$persons = $_SESSION['persons'];

// ici on utilise count (slide 65) pour obtenir $lignes
$lignes = count($persons);

// on initialise $points (affectation, slide 59) puis on cumule avec foreach (slide 69)
// et l addition (slide 66) avec l affectation (slide 59)
$points = 0;
foreach ($persons as $person) {
    $points += $person["points"];
}

//  on utilise json_encode (vu dans les slides 131 et 132) pour encoder les 3 variables
// $persons, $lignes et $points dans un tableau associatif (slide 64)
// json_pretty_print rend le resultat lisible (comme dans le slide 132)
$json = json_encode([
    "data"   => $persons,
    "lignes" => $lignes,
    "points" => $points
], JSON_PRETTY_PRINT);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>dataJson</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="table_container" class="form_vertical">
        <?php //  on affiche le json dans une balise pre avec echo (vu dans les slides 61 et 132) ?>
        <?php echo "<pre>" . $json . "</pre>"; ?>

        <div class="form_buttons">
            <?php // le bouton retour revient a index.php (enonce du tp, slide 10) ?>
          <a class="btn-valid" href="index.php">Retour</a>
        </div>
    </div>
</body>
</html>