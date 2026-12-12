<?php
include('../inc/(obsolete) checkcontrast.php');
include('../inc/config.inc.php');
$id_liste = 0;
if (isset($_GET['id_liste'])) {
    $id_liste = (int)$_GET['id_liste'];
}

?>
<?php
$strRequete = "SELECT t_liste.id_liste, t_liste.nom_liste, t_liste.id_couleur, t_couleur.hexadecimale, t_couleur.nom_couleur_fr, t_utilisateur.id_utilisateur FROM t_liste inner join t_couleur on t_liste.id_couleur = t_couleur.id_couleur inner join t_utilisateur on t_liste.id_utilisateur = t_utilisateur.id_utilisateur WHERE t_liste.id_liste = $id_liste";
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
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste</title>
    <link rel="stylesheet" href="../styles.css" />
    <script defer src="../app.js"></script>
</head>
<?php
$strrequeteUtilisateur = "SELECT * FROM t_utilisateur";
$resultatUtilisateur = $pdoConnexion->query($strrequeteUtilisateur);
$ligneUtilisateur = $resultatUtilisateur->fetchAll(PDO::FETCH_ASSOC);
$strrequete_items = "SELECT * FROM t_item where id_liste = " . $ligne[0]['id_liste'];
$resultat_items = $pdoConnexion->query($strrequete_items);
$ligne_items = $resultat_items->fetchAll(PDO::FETCH_ASSOC);
?>
<?php $arrmois = array(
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
); ?>

<body>
    <header>
        <form action="../index.php" method="get" style="display: inline;">
            <input class="custom-button" type="submit" value="retour">
        </form>
        <h1>GESCO </h1>
        <p>Bienvenue, <?php echo htmlspecialchars($ligneUtilisateur[0]['prenom']) . ' ' . htmlspecialchars($ligneUtilisateur[0]['nom']);
                        echo '<button class="custom-button" type="button">se déconnecter</button>';
                        if (isset($_GET['btn_deconnexion'])) {
                            // Log out logic here
                            session_destroy();
                        }
                        ?></p>
    </header>
    <h1>Liste des listes</h1>
    <ul>
        <?php $liste = $ligne[0]; ?>

        <div style="background-color: <?php echo  '#' . $liste['hexadecimale'] . ';' ?>">

            <h1 style="color: <?php echo meilleurContraste($liste['hexadecimale']); ?>;"> <?php echo htmlspecialchars($liste['nom_liste']); ?> </h1>

        </div>
        (<?php echo isset($countItems[$liste['id_liste']]) ? $countItems[$liste['id_liste']] : 0; ?> items)


    </ul>
    <?php foreach ($ligne_items as $item): ?>
        <p><?php echo htmlspecialchars($item['item']); ?></p>
    <?php endforeach; ?>
    <footer>
        <div class="footer-content-upper">
            <div class="footer-sociaux-layout">
                <h2 class="footer-title "> GESCO - une Application Web de Gestion de Listes</h2>
                <h3 class="footer-subtitle">Suivez-nous sur les réseaux sociaux</h3>
                <ul class="footer-sociaux">
                    <li class="footer-sociaux-item"><a class="footer-sociaux-link" href="https://www.x.com/nojustsugalaxia" target="_blank"> <img class="icon-normal" src="../images/twitter-svgrepo-com-normal.svg" alt="X"> <img class="icon-hover" src="../images/twitter-svgrepo-com-hover.svg" alt="X"> X</a></li>
                    <li class="footer-sociaux-item"><a class="footer-sociaux-link" href="https://www.facebook.com/emile.germain.773" target="_blank"> <img class="icon-normal" src="../images/facebook-svgrepo-com-normal.svg" alt="Facebook"> <img class="icon-hover" src="../images/facebook-svgrepo-com-hover.svg" alt="Facebook"> Facebook</a></li>
                    <li class="footer-sociaux-item"><a class="footer-sociaux-link" href="https://www.github.com/Et-1000" target="_blank"> <img class="icon-normal" src="../images/github-svgrepo-com-normal.svg" alt="GitHub"> <img class="icon-hover" src="../images/github-svgrepo-com-hover.svg" alt="GitHub"> GitHub</a></li>
                </ul>
            </div>
        </div>
        <p style="text-align: center;">&copy; <?php echo $arrmois[(int)date("m")] . '' . date("Y"); ?> Application Web Gestion de Listes, Emile Germain
            Tous droits réservés.</p>
    </footer>
</body>

</html>