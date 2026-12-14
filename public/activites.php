<?php
session_start();
require_once __DIR__ . "/../src/bdd/connexion.php";
$pdo = connecterBase();

$activite = false;
$dejaInscrit = false;
$placesRestantes = 0;

if (isset($_GET["id"]) && is_numeric($_GET["id"])) {
    $sql = "SELECT a.id, a.titre, a.description, a.date_activite, a.lieu,
                   a.capacite, a.etat, c.libelle AS categorie
            FROM activite a
            LEFT JOIN categorie c ON c.id = a.id_categorie
            WHERE a.id = :id";
    $requete = $pdo->prepare($sql);
    $requete->execute(["id" => $_GET["id"]]);
    $activite = $requete->fetch(PDO::FETCH_ASSOC);
}

if ($activite) {
    $sql = "SELECT COUNT(*) FROM inscription WHERE id_activite = :id";
    $requete = $pdo->prepare($sql);
    $requete->execute(["id" => $activite["id"]]);
    $nbInscrits = $requete->fetchColumn();
    $placesRestantes = $activite["capacite"] - $nbInscrits;

    if (isset($_SESSION["utilisateur_id"])) {
        $sql = "SELECT 1 FROM inscription WHERE id_compte = :compte AND id_activite = :activite";
        $sql = "SELECT 1 FROM inscription WHERE id_compte = :compte AND id_activite = :activite";
        $requete = $pdo->prepare($sql);
        $requete->execute([
                "compte" => $_SESSION["utilisateur_id"],
                "activite" => $activite["id"]
        ]);
        if ($requete->fetch()) {
            $dejaInscrit = true;
        }
    }
}

$titrePage = "Fiche activité";
require __DIR__ . "/../src/inclusions/entete.php";
?>
    <main class="container py-5">
        <?php
        if (isset($_GET["message"])) {
            if ($_GET["message"] == "inscription_ok") {
                echo '<div class="alert alert-success">Inscription enregistrée.</div>';
            }
            if ($_GET["message"] == "complet") {
                echo '<div class="alert alert-danger">Cette activité est complète.</div>';
            }
            if ($_GET["message"] == "deja_inscrit") {
                echo '<div class="alert alert-warning">Vous êtes déjà inscrit à cette activité.</div>';
            }
            if ($_GET["message"] == "passee") {
                echo '<div class="alert alert-danger">Cette activité est déjà passée.</div>';
            }
            if ($_GET["message"] == "annulee") {
                echo '<div class="alert alert-danger">Cette activité est annulée.</div>';
            }
        }
        ?>

        <?php if (!$activite) { ?>
            <h1>Activité introuvable</h1>
            <p>Cette activité n'existe pas.</p>
            <a href="activites.php">Retour au catalogue</a>
        <?php } else { ?>
            <p class="text-secondary"><?= htmlspecialchars($activite["categorie"], ENT_QUOTES, "UTF-8") ?></p>
            <h1><?= htmlspecialchars($activite["titre"], ENT_QUOTES, "UTF-8") ?></h1>
            <p><?= htmlspecialchars($activite["description"], ENT_QUOTES, "UTF-8") ?></p>
            <p><strong><?= date("d/m/Y à H\hi", strtotime($activite["date_activite"])) ?></strong></p>
            <p><?= htmlspecialchars($activite["lieu"], ENT_QUOTES, "UTF-8") ?></p>
            <p>Places restantes : <strong><?= $placesRestantes ?></strong> sur <?= $activite["capacite"] ?></p>

            <?php if ($activite["etat"] != "ouverte") { ?>
                <p><strong>Activité annulée</strong></p>
            <?php } elseif (!isset($_SESSION["utilisateur_id"])) { ?>
                <a class="btn btn-primary" href="login.php">Se connecter pour s'inscrire</a>
            <?php } elseif ($dejaInscrit) { ?>
                <p><strong>Vous êtes inscrit.</strong></p>
            <?php } elseif ($placesRestantes > 0 && strtotime($activite["date_activite"]) > time()) { ?>
                <form method="post" action="traitement_participation.php">
                    <input type="hidden" name="id_activite" value="<?= $activite["id"] ?>">
                    <button type="submit" class="btn btn-primary">S'inscrire</button>
                </form>
            <?php } ?>

            <p class="mt-3"><a href="activites.php">Retour au catalogue</a></p>
        <?php } ?>
    </main>
<?php require __DIR__ . "/../src/inclusions/pied.php"; ?>