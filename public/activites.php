<?php
session_start();
require_once __DIR__ . "/../src/bdd/connexion.php";
$pdo = connecterBase();

$sql = "SELECT id, libelle FROM categorie ORDER BY libelle";
$requete = $pdo->query($sql);
$categories = $requete->fetchAll(PDO::FETCH_ASSOC);

$idCategorie = "";
if (isset($_GET["categorie"]) && is_numeric($_GET["categorie"])) {
    $idCategorie = $_GET["categorie"];
}

if ($idCategorie != "") {
    $sql = "SELECT a.id, a.titre, a.description, a.date_activite, a.lieu, c.libelle AS categorie
            FROM activite a
            LEFT JOIN categorie c ON c.id = a.id_categorie
            WHERE a.date_activite >= NOW() AND a.id_categorie = :categorie
            ORDER BY a.date_activite";
    $requete = $pdo->prepare($sql);
    $requete->execute(["categorie" => $idCategorie]);
} else {
    $sql = "SELECT a.id, a.titre, a.description, a.date_activite, a.lieu, c.libelle AS categorie
            FROM activite a
            LEFT JOIN categorie c ON c.id = a.id_categorie
            WHERE a.date_activite >= NOW()
            ORDER BY a.date_activite";
    $requete = $pdo->prepare($sql);
    $requete->execute();
}
$activites = $requete->fetchAll(PDO::FETCH_ASSOC);

$titrePage = "Catalogue";
require __DIR__ . "/../src/inclusions/entete.php";
?>
    <main class="container my-5">
        <h1>Catalogue des activités</h1>

        <form method="get" action="activites.php" class="mb-4">
            <label for="categorie">Catégorie :</label>
            <select name="categorie" id="categorie" class="form-select mb-2">
                <option value="">Toutes</option>
                <?php foreach ($categories as $categorie) { ?>
                    <option value="<?= $categorie["id"] ?>" <?php if ($idCategorie == $categorie["id"]) { echo "selected"; } ?>>
                        <?= htmlspecialchars($categorie["libelle"], ENT_QUOTES, "UTF-8") ?>
                    </option>
                <?php } ?>
            </select>
            <button type="submit" class="btn btn-primary">Filtrer</button>
        </form>

        <?php if (count($activites) == 0) { ?>
            <p>Aucune activité à venir pour le moment.</p>
        <?php } else { ?>
            <div class="row g-4">
                <?php foreach ($activites as $activite) { ?>
                    <article class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <p class="text-secondary"><?= htmlspecialchars($activite["categorie"], ENT_QUOTES, "UTF-8") ?></p>
                                <h2 class="card-title h5"><?= htmlspecialchars($activite["titre"], ENT_QUOTES, "UTF-8") ?></h2>
                                <p class="card-text"><?= htmlspecialchars($activite["description"], ENT_QUOTES, "UTF-8") ?></p>
                                <p><strong><?= date("d/m/Y à H\hi", strtotime($activite["date_activite"])) ?></strong><br>
                                    <?= htmlspecialchars($activite["lieu"], ENT_QUOTES, "UTF-8") ?></p>
                                <a href="activite.php?id=<?= $activite["id"] ?>" class="btn btn-primary">Voir la fiche</a>
                            </div>
                        </div>
                    </article>
                <?php } ?>
            </div>
        <?php } ?>
    </main>
<?php require __DIR__ . "/../src/inclusions/pied.php"; ?>