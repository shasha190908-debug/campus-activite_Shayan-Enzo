<?php
session_start();
require_once __DIR__ . "/../src/bdd/connexion.php";
$pdo = connecterBase();

if (!isset($_SESSION["utilisateur_id"])) {
    header("Location: login.php?erreur=connexion_requise");
    exit;
}

$sql = "SELECT a.id, a.titre, a.date_activite, a.lieu, a.etat
        FROM inscription i
        JOIN activite a ON a.id = i.id_activite
        WHERE i.id_compte = :compte
        ORDER BY a.date_activite";
$requete = $pdo->prepare($sql);
$requete->execute(["compte" => $_SESSION["utilisateur_id"]]);
$inscriptions = $requete->fetchAll(PDO::FETCH_ASSOC);

$titrePage = "Mes inscriptions";
require __DIR__ . "/../src/inclusions/entete.php";
?>
    <main class="container py-5">
        <h1>Mes inscriptions</h1>

        <?php
        if (isset($_GET["message"]) && $_GET["message"] == "desistement_ok") {
            echo '<div class="alert alert-success">Désistement enregistré, une place est libérée.</div>';
        }
        if (isset($_GET["erreur"]) && $_GET["erreur"] == "desistement_impossible") {
            echo '<div class="alert alert-danger">Désistement impossible pour cette activité.</div>';
        }
        ?>

        <?php if (count($inscriptions) == 0) { ?>
            <p>Vous n'êtes inscrit à aucune activité.</p>
            <a href="activites.php">Voir le catalogue</a>
        <?php } else { ?>
            <table class="table">
                <tr>
                    <th>Activité</th>
                    <th>Date</th>
                    <th>Lieu</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($inscriptions as $inscription) { ?>
                    <tr>
                        <td>
                            <a href="activite.php?id=<?= $inscription["id"] ?>"><?= htmlspecialchars($inscription["titre"], ENT_QUOTES, "UTF-8") ?></a>
                            <?php if ($inscription["etat"] != "ouverte") { ?>
                                (annulée)
                            <?php } ?>
                        </td>
                        <td><?= date("d/m/Y à H\hi", strtotime($inscription["date_activite"])) ?></td>
                        <td><?= htmlspecialchars($inscription["lieu"], ENT_QUOTES, "UTF-8") ?></td>
                        <td>
                            <?php if ($inscription["etat"] == "ouverte" && strtotime($inscription["date_activite"]) > time()) { ?>
                                <form method="post" action="traitement_desistement.php">
                                    <input type="hidden" name="id_activite" value="<?= $inscription["id"] ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Se désister</button>
                                </form>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        <?php } ?>
    </main>
<?php require __DIR__ . "/../src/inclusions/pied.php"; ?>