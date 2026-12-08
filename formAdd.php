<?php

// formAdd.php : formulaire d insertion d une nouvelle personne


// ici on reprend la session, avant toute balise html (vu dans le slide 125)
session_start();

// ici on utilise une condition (slide 67) et isset (slide 130) : si la liste n existe pas encore,
// on renvoie l utilisateur vers index.php avec header location (enonce du tp, slide 8)
if (!isset($_SESSION['persons'])) {
    header('Location: index.php');
    exit;
}


// ici on recupere les eventuelles erreurs de validation laissees par addPerson.php
// dans la session (vu dans le slide 125) avec l operateur ternaire (vu dans le slide 130)
$erreurs = isset($_SESSION['erreurs']) ? $_SESSION['erreurs'] : [];

// ici on recupere les anciennes valeurs saisies pour ne pas vider le formulaire en cas d erreur (slides 64 et 125)
$old = isset($_SESSION['old']) ? $_SESSION['old'] : ["nom" => "", "prenom" => "", "points" => ""];

// ici on supprime ces variables de la session pour qu elles ne s affichent qu une seule fois
// unset est une fonction native qui n est pas vue dans le cours
unset($_SESSION['erreurs'], $_SESSION['old']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="table_container" class="form_vertical">
        <h2>Ajouter une personne</h2>

        <?php
        // ici on utilise une condition if (slide 67) et count (slide 65) pour afficher les erreurs s il y en a
        if (count($erreurs) > 0) { ?>
            <ul class="erreurs">
                <?php
                // ici on utilise une boucle foreach (vu dans le slide 69) pour afficher chaque message d erreur
                foreach ($erreurs as $message) { ?>
                    <?php // echo (slide 61), htmlspecialchars est une fonction native non vue en cours : elle evite l injection de code html (xss) ?>
                    <li><?php echo htmlspecialchars($message); ?></li>
                <?php } ?>
            </ul>
        <?php } ?>

        <?php // ici on envoie les donnees avec la methode post vers addPerson.php (vu dans les slides 91 a 93) ?>
        <form action="addPerson.php" method="post">
            <div class="form_group">
                <label class="form_label" for="form_nom">Nom:</label>
                <input type="text" id="form_nom" class="form_field" name="nom" value="<?php echo htmlspecialchars($old["nom"]); ?>"/>
            </div>
            <div class="form_group">
         <label class="form_label" for="form_prenom">Prénom:</label>
        <input type="text" id="form_prenom" class="form_field" name="prenom" value="<?php echo htmlspecialchars($old["prenom"]); ?>"/>
            </div>
            <div class="form_group">
                <label class="form_label" for="form_points">Points:</label>
                <input type="text" id="form_points" class="form_field" name="points" value="<?php echo htmlspecialchars($old["points"]); ?>"/>
            </div>

            <div class="form_buttons">
                <button type="submit" class="btn-valid">Ajouter</button>
                <?php // le bouton annuler retourne simplement a index.php (enonce du tp, slide 8) ?>
                <a class="btn-cancel" href="index.php">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>