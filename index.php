<?php

include('inc/config.inc.php');

$id_couleur = 0;
if (isset($_GET['id_couleur'])) {
    $id_couleur = (int)$_GET['id_couleur'];
}
$id_liste = 0;
if (isset($_GET['id_liste'])) {
    $id_liste = (int)$_GET['id_liste'];
}
$arrmois = array(
    1 => "janvier",
    2 => "février",
    3 => "mars",
    4 => "avril",
    5 => "mai",
    6 => "juin",
    7 => "juillet",
    8 => "août",
    9 => "septembre",
    10 => "octobre",
    11 => "novembre",
    12 => "décembre"
);
?>
<!doctype html>
<html lang="fr-CA">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Accueil — Espace membre</title>
    <link rel="stylesheet" href="styles.css" />
    <script defer src="app.js"></script>
</head>


<body>

    <?php

    $strrequeteUtilisateur = "SELECT * FROM t_utilisateur";
    $resultatUtilisateur = $pdoConnexion->query($strrequeteUtilisateur);
    $ligneUtilisateur = $resultatUtilisateur->fetchAll(PDO::FETCH_ASSOC);
    $strRequete = "SELECT t_liste.id_liste, t_liste.nom_liste, t_liste.id_couleur, t_couleur.hexadecimale, t_couleur.nom_couleur_fr, t_utilisateur.id_utilisateur FROM t_liste inner join t_couleur on t_liste.id_couleur = t_couleur.id_couleur inner join t_utilisateur on t_liste.id_utilisateur = t_utilisateur.id_utilisateur order by t_liste.id_liste";

    $strRequeteCount = "SELECT id_liste, COUNT(*) as nb_items FROM t_item GROUP BY id_liste";
    $resultatCount = $pdoConnexion->query($strRequeteCount);
    $ligneCount = $resultatCount->fetchAll(PDO::FETCH_ASSOC);
    $countItems = [];
    foreach ($ligneCount as $item) {
        $countItems[$item['id_liste']] = $item['nb_items'];
    }

    $resultat = $pdoConnexion->query($strRequete);
    $ligne = $resultat->fetchAll(PDO::FETCH_ASSOC);


    ?>
    <header class="header">
        <h1>GESCO </h1>
        <p>Bienvenue, <?php echo htmlspecialchars($ligneUtilisateur[0]['prenom']) . ' ' . htmlspecialchars($ligneUtilisateur[0]['nom']);
                        echo '<button class="custom-button" type="button">se déconnecter</button>';
                        if (isset($_GET['btn_deconnexion'])) {
                            // Log out logic here
                            session_destroy();
                        }
                        ?></p>
    </header>
    <main class="contenu">
        <div class=section-titre>
            <h1 class="titre-principal">Tous les Listes </h1>

            <form action="liste/modification/ajouter.php" method="get">
                <input class="custom-button" type="submit" name="btn_ajouter" value="Ajouter une liste">
            </form>
        </div>
        <section class="liste-items" aria-label="Liste des items">
            <?php foreach ($ligne as $membre) {


                echo '<div class="liste-item">';
                echo '<div class="liste-item_haut">' . htmlspecialchars($membre['nom_liste']) . ' ';
                echo '<span style="background-color:#' .  $membre['hexadecimale'] . '; border-radius: 50%; border: 1px solid #000; width: 20px; height: 20px; display: inline-block;"></span>';
                echo '</div>';
                echo '<div class="liste-item_millieu">';
                echo '<p> ' . 'Nombre d\'items: ' . ($countItems[$membre['id_liste']] ?? 0) . '</p>';
                echo '<form action="index.php" method="get">' . '<button type="button" class="btn btn-danger btn-open-modal" name="btn_danger"      data-item-name="' . $membre['nom_liste'] . '" data-id="' . $membre['id_liste'] . '" value="danger">' . "Supprimer" . ' <img class="icon-supprimer" src="images/supprimer.svg" alt="Supprimer"/>' . '</button>' . ' </form>';
                echo '</div>';
                echo '<div class="liste-item_bas">';
                echo "<a class='link__consulter' href='liste/liste.php?id_liste={$membre['id_liste']}'> consulter <img class='icon-consulter' src='images/consulter.png' alt='Consulter'/></a>";
                echo "<a class='lien_modifier' href='liste/modification/modifier.php?id_liste={$membre['id_liste']}'> Modifier <img class='icon-pencil' src='images/pencil.png' alt='Modifier'/></a>";
                echo '</div>';

                echo '</div>';
            ?>
            <?php } ?>

        </section>
        <dialog id="confirmDialog" class="modal-confirm" aria-labelledby="dialogTitle" aria-describedby="dialogDesc">
            <div class="modal-content">
                <div class="modal-header">
                    <span aria-hidden="true" style="font-size: 1.5rem;">⚠️</span>
                    <h2 id="dialogTitle">Confirmer la suppression</h2>
                </div>

                <p id="dialogDesc" class="modal-body">
                    Êtes-vous sûr de vouloir supprimer cette liste ? Cette action est irréversible.
                </p>

                <div class="modal-footer">
                    <button type="button" id="cancelBtn" class="btn">Annuler</button>
                    <button type="button" class="btn btn-danger btn-confirm" id="confirmBtn"> supprimer définitivement</button>
                    <?php
                    if (isset($_GET['btn_confirm']) && isset($_GET['id_liste'])) {
                        $id_liste = (int)$_GET['id_liste'];
                        $strRequeteSupprimer = "DELETE FROM t_liste WHERE id_liste = $id_liste";
                        $pdoConnexion->exec($strRequeteSupprimer);
                    }
                    ?>

                </div>
            </div>
        </dialog>
    </main>
    <footer>
        <div class="footer-content-upper">
            <h2 class="footer-title "> GESCO - une Application Web de Gestion de Listes</h2>
            <div class="footer-sociaux-layout">
                <h3 class="footer-subtitle">Suivez-nous sur les réseaux sociaux</h3>
                <ul class="footer-sociaux">
                    <li class="footer-sociaux-item"><a class="footer-sociaux-link" href="https://www.x.com/nojustsugalaxia" target="_blank"> <img class="icon-normal" src="images/twitter-svgrepo-com-normal.svg" alt="X"> <img class="icon-hover" src="images/twitter-svgrepo-com-hover.svg" alt="X"> X</a></li>
                    <li class="footer-sociaux-item"><a class="footer-sociaux-link" href="https://www.facebook.com/emile.germain.773" target="_blank"> <img class="icon-normal" src="images/facebook-svgrepo-com-normal.svg" alt="Facebook"> <img class="icon-hover" src="images/facebook-svgrepo-com-hover.svg" alt="Facebook"> Facebook</a></li>
                    <li class="footer-sociaux-item"><a class="footer-sociaux-link" href="https://www.github.com/Et-1000" target="_blank"> <img class="icon-normal" src="images/github-svgrepo-com-normal.svg" alt="GitHub"> <img class="icon-hover" src="images/github-svgrepo-com-hover.svg" alt="GitHub"> GitHub</a></li>
                </ul>
            </div>
        </div>
        <p style="text-align: center;">&copy; <?php echo $arrmois[(int)date("m")] . ' ' . date("Y"); ?> Application Web Gestion de Listes, Emile Germain
            Tous droits réservés.</p>
    </footer>
</body>

</html>