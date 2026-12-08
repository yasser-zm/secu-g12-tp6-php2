<?php
// formDelete.php : formulaire de suppression d une personne (par son numero)


// ici on reprend la session, avant toute balise html (vu dans le slide 125)
session_start();

// ici on utilise une condition (slide 67) et isset (slide 130) : sans liste en session, retour a index.php
// avec header location (enonce du tp, slide 9)
if (!isset($_SESSION['persons'])) {
    header('Location: index.php');
    exit;
}

// ici on recupere les erreurs eventuelles laissees par deletePerson.php dans la session (slide 125)
// avec un operateur ternaire (slide 130), puis on les supprime pour ne les afficher qu une fois
// unset est une fonction native qui n est pas vue dans le cours
$erreurs = isset($_SESSION['erreurs']) ? $_SESSION['erreurs'] : [];
unset($_SESSION['erreurs']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="table_container" class="form_vertical">
        <h2>Supprimer une personne</h2>

        <?php
        // ici on utilise une condition (slide 67) et count (slide 65) pour afficher les erreurs
        if (count($erreurs) > 0) { ?>
            <ul class="erreurs">
                <?php
                // ici on utilise une boucle foreach (vu dans le slide 69)
                foreach ($erreurs as $message) { ?>
                    <?php // echo (slide 61), htmlspecialchars est une fonction native non vue en cours : elle evite l injection de code html (xss) ?>
                    <li><?php echo htmlspecialchars($message); ?></li>
                <?php } ?>
            </ul>
        <?php } ?>

        <?php // ici on envoie l identifiant avec la methode post vers deletePerson.php (vu dans les slides 91 a 93) ?>
        <form action="deletePerson.php" method="post">
            <div class="form_group">
                <label class="form_label" for="form_id">ID:</label>
                <input type="text" id="form_id" class="form_field" name="id"/>
            </div>

            <div class="form_buttons">
                <button type="submit" class="btn-valid">Supprimer</button>
                <?php // le bouton annuler retourne a index.php (enonce du tp, slide 9) ?>
                <a class="btn-cancel" href="index.php">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>