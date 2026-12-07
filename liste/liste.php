<?php
include('../inc/checkcontrast.php');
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
$strrequete_items = "SELECT * FROM t_item where id_liste = " . $ligne[0]['id_liste'];
$resultat_items = $pdoConnexion->query($strrequete_items);
$ligne_items = $resultat_items->fetchAll(PDO::FETCH_ASSOC);
?>


<body>
    <header>
        <?php echo '<form action="../index.php" method="post">' . '<input type="submit" value="retour">' . '</form>'; ?>
    </header>
    <h1>Liste des listes</h1>
    <ul>
        <?php $liste = $ligne[0]; ?>

        <div style="background-color: <?php echo  '#' . $liste['hexadecimale'] . ';' ?>">
            <h1 style="color: <?php echo meilleurContraste('#' . $liste['hexadecimale']) . ';' ?>"> <?php echo htmlspecialchars($liste['nom_liste']); ?> </h1>
        </div>

        (<?php echo isset($countItems[$liste['id_liste']]) ? $countItems[$liste['id_liste']] : 0; ?> items)


    </ul>
    <?php foreach ($ligne_items as $item): ?>
        <p><?php echo htmlspecialchars($item['item']); ?></p>
    <?php endforeach; ?>
</body>

</html>