<?php

// index.php : page principale (affichage du tableau des personnes)


// ici on ouvre ou reprend une session pour que $persons survive d une page a l autre
// et on le fait avant toute balise html (vu dans le slide 125 : session_start)
session_start();


// ici on utilise une condition if et la fonction native isset (vu dans le slide 67 et le slide 130)
// pour savoir si la liste existe deja dans la session (sinon c est la premiere visite)
if (!isset($_SESSION['persons'])) {

    // ici on declare le tableau $persons : un tableau indexe (vu dans le slide 63)
    // qui contient des tableaux associatifs nom/prenom/points (vu dans le slide 64)
    $persons = [
        ["nom" => "nom1", "prenom" => "prenom1", "points" => 5],
        ["nom" => "nom2", "prenom" => "prenom2", "points" => 10],
        ["nom" => "nom3", "prenom" => "prenom3", "points" => 15]
    ];

    // ici on stocke $persons dans la variable superglobale $_SESSION (vu dans les slides 76 et 125)
    // afin que formAdd, addPerson et deletePerson puissent la modifier (principe des sessions, enonce du tp slide 8)
    $_SESSION['persons'] = $persons;

} else {
    // ici on recupere la liste deja stockee dans la session (vu dans le slide 125 : lecture de $_SESSION)
    $persons = $_SESSION['persons'];
}

// ici on utilise la fonction native count pour compter les lignes (vu dans le slide 65)
$lignes = count($persons);

// ici on initialise une variable numerique (affectation, vu dans le slide 59)
$points = 0;

// ici on utilise une boucle foreach (vu dans le slide 69) pour parcourir $persons
// puis l addition (slide 66) et l affectation (slide 59) pour cumuler le total des points
foreach ($persons as $person) {
    $points += $person["points"];
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CRUD-Persons - TP6 PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- tout est dans un conteneur div avec l identifiant table_container (meme structure que le tp4) -->
    <div id="table_container">

        <table>
            <tr>
                <th>N°</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Points</th>
                <th>Select</th>
            </tr>
            <?php
            // ici php est melange avec du html (vu dans le slide 27) : le serveur genere autant de lignes tr
            // que d elements dans $persons (html genere dynamiquement cote serveur, vu dans le slide 28)
            // on utilise une boucle foreach avec cle => valeur (vu dans le slide 69)
            foreach ($persons as $index => $person) { ?>
            <tr class="row">
                <?php // ici on utilise echo (vu dans les slides 25 et 61) ; le numero est calcule dynamiquement : index + 1 (operateur, slide 66) ?>
                <td class="col_number"><?php echo $index + 1; ?></td>
                <?php // htmlspecialchars est une fonction native non vue en cours : elle neutralise le html saisi par l utilisateur ?>
                <td class="col_text"><?php echo htmlspecialchars($person["nom"]); ?></td>
                <td class="col_text"><?php echo htmlspecialchars($person["prenom"]); ?></td>
                <td class="col_number"><?php echo $person["points"]; ?></td>
                <td class="col_chkbox"><input type="checkbox"></td>
            </tr>
            <?php } // fin de la boucle foreach (slide 69) ?>
        </table>

        <!-- espace resume sous le tableau : p1 = nombre de lignes, p3 = total des points -->
        <div id="container_summary">
            <?php // ici on affiche les variables $lignes et $points avec echo (vu dans le slide 61) ?>
            <p id="p1"><?php echo $lignes; ?> ligne(s)</p>
            <p id="p2"></p>
            <p id="p3">Total point(s)= <?php echo $points; ?></p>
        </div>

        <?php // boutons de controle : chaque bouton ouvre une autre page php (enonce du tp, slides 8, 9 et 10) ?>
        <div id="container_btn">
            <a class="btn-consol" href="dataJson.php">Console Tableau</a>
            <a class="btn-del" href="formDelete.php">Supprimer</a>
            <a class="btn-add" href="formAdd.php">Ajouter</a>
        </div>

    </div>
</body>
</html>