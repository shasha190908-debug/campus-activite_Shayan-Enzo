<?php
session_start();
require_once __DIR__ . "/../src/bdd/connexion.php";
$pdo = connecterBase();

if (!isset($_SESSION["utilisateur_id"])) {
    header("Location: login.php?erreur=connexion_requise");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] != "POST" ||
    !isset($_POST["id_activite"]) ||
    !is_numeric($_POST["id_activite"])) {
    header("Location: activites.php");
    exit;
}

$idActivite = $_POST["id_activite"];
$idCompte = $_SESSION["utilisateur_id"];
$retour = "Location: activite.php?id=" . $idActivite . "&message=";

$sql = "SELECT capacite, etat, date_activite FROM activite WHERE id = :id";
$requete = $pdo->prepare($sql);
$requete->execute(["id" => $idActivite]);
$activite = $requete->fetch(PDO::FETCH_ASSOC);

if (!$activite) {
    header("Location: activites.php");
    exit;
}
if ($activite["etat"] != "ouverte") {
    header($retour . "annulee");
    exit;
}
if (strtotime($activite["date_activite"]) <= time()) {
    header($retour . "passee");
    exit;
}

$sql = "SELECT COUNT(*) FROM inscription WHERE id_activite = :id";
$requete = $pdo->prepare($sql);
$requete->execute(["id" => $idActivite]);
$nbInscrits = $requete->fetchColumn();
if ($nbInscrits >= $activite["capacite"]) {
    header($retour . "complet");
    exit;
}

$sql = "SELECT 1 FROM inscription WHERE id_compte = :compte AND id_activite = :activite";
$requete = $pdo->prepare($sql);
$requete->execute(["compte" => $idCompte, "activite" => $idActivite]);
if ($requete->fetch()) {
    header($retour . "deja_inscrit");
    exit;
}

$sql = "INSERT INTO inscription (id_compte, id_activite) VALUES (:compte, :activite)";
$requete = $pdo->prepare($sql);
$requete->execute(["compte" => $idCompte, "activite" => $idActivite]);

header($retour . "inscription_ok", true, 303);
exit;