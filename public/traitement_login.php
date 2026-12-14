<?php
session_start();
require_once __DIR__ . "/../src/bdd/connexion.php";
$pdo = connecterBase();

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: login.php");
    exit;
}

if (!isset($_POST["email"], $_POST["mot_de_passe"])) {
    header("Location: login.php?erreur=identifiants");
    exit;
}

$email = trim($_POST["email"]);
$motDePasse = $_POST["mot_de_passe"];

$sql = "SELECT id, prenom, mot_de_passe FROM compte WHERE email = :email";
$requete = $pdo->prepare($sql);
$requete->execute(["email" => $email]);
$utilisateur = $requete->fetch(PDO::FETCH_ASSOC);

if (!$utilisateur) {
    header("Location: login.php?erreur=identifiants");
    exit;
}

if (!password_verify($motDePasse, $utilisateur["mot_de_passe"])) {
    header("Location: login.php?erreur=identifiants");
    exit;
}

session_regenerate_id(true);
$_SESSION["utilisateur_id"] = $utilisateur["id"];
$_SESSION["prenom"] = $utilisateur["prenom"];

header("Location: activites.php", true, 303);
exit;