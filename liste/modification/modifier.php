<?php
$niveau = '../';
include($niveau . $niveau . 'inc/config.inc.php');
include($niveau . $niveau . 'inc/(obsolete) checkcontrast.php');
$strfichiertexte = file_get_contents($niveau . $niveau . 'objJSONMessages.json');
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
$jsonMessageErreur = json_decode($strfichiertexte);
$strcodeOperation = "affichage";
switch (isset($_GET['btn_modifier_participant'])) {
    case true:
        $strcodeOperation = "modifier";
        break;
    default:
        $strcodeOperation = "affichage";
        break;
}
$id_liste = 0;
if (isset($_GET['id_liste'])) {
    $id_liste = (int)$_GET['id_liste'];
}
if (isset($_GET['id_couleur'])) {
    $id_couleur = (int)$_GET['id_couleur'];
}
$regexNomListe = "/^.{1,55}$/u";
$style_hexadecimale = '';
?>

<!doctype html>
<html lang="fr-CA">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="../../styles.css" />

    <title>Modification — Espace membre</title>
</head>

<body>
    <?php
    $strrequeteUtilisateur = "SELECT * FROM t_utilisateur";
    $resultatUtilisateur = $pdoConnexion->query($strrequeteUtilisateur);
    $ligneUtilisateur = $resultatUtilisateur->fetchAll(PDO::FETCH_ASSOC);
    if ($id_liste > 0) {
        $strRequete = "SELECT t_liste.id_liste AS id_liste, t_liste.nom_liste, t_liste.id_couleur, t_couleur.hexadecimale, t_couleur.nom_couleur_fr, t_utilisateur.id_utilisateur FROM t_liste inner join t_couleur on t_liste.id_couleur = t_couleur.id_couleur inner join t_utilisateur on t_liste.id_utilisateur = t_utilisateur.id_utilisateur WHERE t_liste.id_liste = :id_liste";
    }


    $resultatCouleur = $pdoConnexion->prepare("SELECT * FROM t_couleur LIMIT 20");
    $resultatCouleur->execute();
    $resultat = $pdoConnexion->prepare($strRequete);
    $resultat->bindParam(':id_liste', $id_liste);
    $resultat->execute();
    $ligne = $resultat->fetchAll(PDO::FETCH_ASSOC);

    $ligneCouleur = $resultatCouleur->fetchAll(PDO::FETCH_ASSOC);

    $arrListe = array();
    if ($strcodeOperation === "modifier" && isset($_GET["nom_liste"]) && preg_match($regexNomListe, $_GET["nom_liste"]) && isset($_GET["id_couleur"])) {
        $arrListe["nom_liste"] = $_GET["nom_liste"];
        $arrListe["id_couleur"] = $_GET["id_couleur"];
        $arrListe["id_liste"] = $_GET["id_liste"];

        $strRequete = "UPDATE t_liste SET " . "nom_liste = :nom_liste, " . "id_couleur = :id_couleur " . "WHERE id_liste = :id_liste";
        $pdosResultat = $pdoConnexion->prepare($strRequete);
        $pdosResultat->bindParam(':nom_liste', $arrListe["nom_liste"]);
        $pdosResultat->bindValue(':id_couleur', (int)$arrListe["id_couleur"]);
        $pdosResultat->bindValue(':id_liste', (int)$arrListe["id_liste"]);
        $pdosResultat->execute();
        $pdoErreur = $pdoConnexion->errorCode();

        header("Location: ../../index.php");
        exit;
    ?>
    <?php
    }
    ?>
    <header class="header">
        <form action="../../index.php" method="get" style="display: inline;">
            <input class="custom-button" type="submit" value="annuler">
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

    <main class="contenu">

        <h2> modifier la liste <?php if (isset($ligne[0]["nom_liste"]) && $ligne[0]["nom_liste"]) {
                                    echo $ligne[0]["nom_liste"];
                                } ?></h2>
        <ul>
            <form <?php echo 'action="modifier.php?id_liste=' . $id_liste . '"'; ?> method="get">
                <input type="hidden" name="id_liste" value="<?php echo $id_liste; ?>">
                <label for="nom_liste">Nom de la liste :</label>
                <input type="text" id="nom_liste" name="nom_liste" value="<?php echo $ligne[0]['nom_liste']; ?>" novalidate>
                <?php if (empty($ligne[0]['nom_liste'])) {
                    echo '<p>' . htmlspecialchars($jsonMessageErreur["nom_item"]["erreurs"]["vide"]) . "</p>";
                } else if (!preg_match($regexNomListe, $ligne[0]['nom_liste'])) {
                    echo '<p>' . htmlspecialchars($jsonMessageErreur["nom_item"]["erreurs"]["motif"]) . "</p>";
                }
                ?>

                <label for="id_couleur">Couleur :</label>
                <div class="couleurs_options">
                    <?php for ($i = 0; $i < 20; $i++) {
                        echo "<div class='couleur_option_layout'>";
                        $couleur = $ligneCouleur[$i];
                    ?>

                        <input class="radio_custom" type="radio" id="id_couleur_<?php echo $couleur['id_couleur']; ?>" name="id_couleur" value="<?php echo $couleur['id_couleur']; ?>" <?php if (isset($ligne[0]['id_couleur']) && $ligne[0]['id_couleur'] == $couleur['id_couleur']) echo 'checked'; ?>>
                        <label class="radio_custom_label" for="id_couleur_<?php echo $couleur['id_couleur']; ?>" style="background-color: <?php echo '#' . $couleur['hexadecimale']; ?>;"> <?php echo htmlspecialchars($couleur['nom_couleur_fr']); ?></label>

                </div>
            <?php } ?>
            </div>
            <?php
            if (!isset($ligne[0]['id_couleur'])) {
                echo '<p>' . htmlspecialchars($jsonMessageErreur["couleurs"]["erreurs"]["vide"]) . "</p>";
            }
            ?>

            <input class="custom-button" type="submit" name="btn_modifier_participant" value="Modifier">
            </form>
    </main>
    <footer>
        <div class="footer-content-upper">
            <h2 class="footer-title "> GESCO - une Application Web de Gestion de Listes</h2>
            <div class="footer-sociaux-layout">
                <h3 class="footer-subtitle">Suivez-nous sur les réseaux sociaux</h3>
                <ul class="footer-sociaux">
                    <li class="footer-sociaux-item"><a class="footer-sociaux-link" href="https://www.x.com/nojustsugalaxia" target="_blank"> <img class="icon-normal" src="../../images/twitter-svgrepo-com-normal.svg" alt="X"> <img class="icon-hover" src="../../images/twitter-svgrepo-com-hover.svg" alt="X"> X</a></li>
                    <li class="footer-sociaux-item"><a class="footer-sociaux-link" href="https://www.facebook.com/emile.germain.773" target="_blank"> <img class="icon-normal" src="../../images/facebook-svgrepo-com-normal.svg" alt="Facebook"> <img class="icon-hover" src="../../images/facebook-svgrepo-com-hover.svg" alt="Facebook"> Facebook</a></li>
                    <li class="footer-sociaux-item"><a class="footer-sociaux-link" href="https://www.github.com/Et-1000" target="_blank"><img class="icon-normal" src="../../images/github-svgrepo-com-normal.svg" alt="GitHub"> <img class="icon-hover" src="../../images/github-svgrepo-com-hover.svg" alt="GitHub"> GitHub</a></li>
                </ul>
            </div>
        </div>


        <p style="text-align: center;">&copy; <?php echo $arrmois[(int)date("m")] . '' . date("Y"); ?> Application Web Gestion de Listes, Emile Germain
            Tous droits réservés.</p>
    </footer>
</body>


</html>