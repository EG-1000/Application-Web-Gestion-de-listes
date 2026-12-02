<?php
$niveau = '../';
include($niveau . $niveau . 'inc/config.inc.php');
$strcodeOperation = "affichage";
switch (isset($_GET['btn_modifier_participant'])) {
    case true:
        $strcodeOperation = "modifier";
        break;
    default:
        $strcodeOperation = "affichage";
        break;
}
?>

<!doctype html>
<html lang="fr-CA">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Modification — Espace membre</title>
</head>

<body>
    <?php
    $strRequete = "SELECT t_liste.id_liste, t_liste.nom_liste, t_liste.id_couleur, t_couleur.hexadecimale, t_couleur.nom_couleur_fr, t_utilisateur.id_utilisateur FROM t_liste inner join t_couleur on t_liste.id_couleur = t_couleur.id_couleur inner join t_utilisateur on t_liste.id_utilisateur = t_utilisateur.id_utilisateur order by t_liste.id_liste";
    $resultat = $pdoConnexion->query($strRequete);
    $ligne = $resultat->fetchAll(PDO::FETCH_ASSOC);

    $arrListe = array();
    if ($strcodeOperation === "modifier") {
        $arrListe["nom_liste"] = $_GET["nom"];
        $arrListe["nom_couleur_fr"] = $_GET["nom_couleur"];
        $arrListe["hexadecimale"] = $_GET["hexadecimale"];

        $strRequete = "UPDATE t_liste SET" . "nom_liste' = :nom_liste. '" . "WHERE id_liste =" . ":id_liste";
        $pdosResultat = $pdoConnexion->prepare($strRequete);

    ?>
    <?php } ?>
    <main class="contenu">

    </main>
</body>

</html>