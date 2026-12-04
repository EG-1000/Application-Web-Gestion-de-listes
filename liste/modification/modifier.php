<?php
$niveau = '../';
include($niveau . $niveau . 'inc/config.inc.php');
$strfichiertexte = file_get_contents($niveau . $niveau . 'objJSONMessageserreur.json');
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
if (isset($_GET['id_couleur'])) {
    $id_couleur = (int)$_GET['id_couleur'];
}
?>

<!doctype html>
<html lang="fr-CA">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="../../style.css" />
    <title>Modification — Espace membre</title>
</head>

<body>
    <?php
    if ($strcodeOperation == "affichage") {
        $strRequete = "SELECT t_liste.id_liste, t_liste.nom_liste, t_liste.id_couleur, t_couleur.hexadecimale, t_couleur.nom_couleur_fr, t_utilisateur.id_utilisateur FROM t_liste inner join t_couleur on t_liste.id_couleur = t_couleur.id_couleur inner join t_utilisateur on t_liste.id_utilisateur = t_utilisateur.id_utilisateur order by t_liste.id_liste";
        $strRequeteCouleur = "SELECT * FROM t_couleur LIMIT 20";
    }
    $resultatCouleur = $pdoConnexion->query($strRequeteCouleur);
    $resultat = $pdoConnexion->query($strRequete);
    $ligne = $resultat->fetchAll(PDO::FETCH_ASSOC);

    $ligneCouleur = $resultatCouleur->fetchAll(PDO::FETCH_ASSOC);

    $arrListe = array();
    if ($strcodeOperation === "modifier") {
        $arrListe["nom_liste"] = $_GET["nom"];
        $arrListe["nom_couleur_fr"] = $_GET["nom_couleur"];
        $arrListe["hexadecimale"] = $_GET["hexadecimale"];

        $strRequete = "UPDATE t_liste SET" . "nom_liste' = :nom_liste. '" . "id_couleur' = :id_couleur. '" . "hexadecimale' = :hexadecimale. '" . "WHERE id_liste =" . ":id_liste";
        $pdosResultat = $pdoConnexion->prepare($strRequete);

        $pdosResultat->execute();
        $pdoErreur = $pdoConnexion->errorCode();

    ?>
    <?php } ?>
    <header>
        <?php
        echo '<form action="../../index.php" method="get">' . '<input type="submit" value="annuler" class="bouton_de_retour">' . " annuler</input>" . '</form>';
        ?>
    </header>
    <?php

    ?>
    <main class="contenu">
        <form <?php echo 'action="index.php?id_liste=' . $id_liste . '"'; ?> method="get">
            <input type="hidden" name="id_liste" value="<?php echo $id_liste; ?>">
            <label for="nom_liste">Nom de la liste :</label>
            <input type="text" id="nom_liste" name="nom_liste" required>
            <label for="id_couleur">Couleur :</label>
            <?php for ($i = 0; $i < 20; $i++) {
                $couleur = $ligneCouleur[$i];
            ?>
                <input type="radio" id="id_couleur_<?php echo $couleur['id_couleur']; ?>" name="id_couleur" value="<?php echo $couleur['id_couleur']; ?>" <?php if (isset($id_couleur) && $id_couleur == $couleur['id_couleur']) echo 'checked';
                                                                                                                                                            else {
                                                                                                                                                                echo '';
                                                                                                                                                            } ?> required>
                <label for="id_couleur_<?php echo $couleur['id_couleur']; ?>"><?php echo htmlspecialchars($couleur['nom_couleur_fr']); ?></label>
            <?php } ?>
            <input type="submit" name="btn_modifier_participant" value="Modifier">
        </form>
    </main>
</body>

</html>