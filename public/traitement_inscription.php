<?php
require_once __DIR__ . "/../src/bdd/connexion.php";
$pdo = connecterBase();

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: inscription.php");
    exit;
}

if (!isset($_POST["nom"], $_POST["prenom"], $_POST["email"],
    $_POST["mot_de_passe"], $_POST["confirmation"])) {
    header("Location: inscription.php?erreur=champs");
    exit;
}

$nom = trim($_POST["nom"]);
$prenom = trim($_POST["prenom"]);
$email = trim($_POST["email"]);
$motDePasse = $_POST["mot_de_passe"];
$confirmation = $_POST["confirmation"];

if ($nom == "" || $prenom == "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($motDePasse) < 8 ||
    $motDePasse != $confirmation) {
    header("Location: inscription.php?erreur=champs");
    exit;
}

$hachage = password_hash($motDePasse, PASSWORD_DEFAULT);

$sql = "INSERT INTO compte (nom, prenom, email, mot_de_passe)
        VALUES (:nom, :prenom, :email, :mot_de_passe)";
$requete = $pdo->prepare($sql);

try {
    $requete->execute([
        "nom" => $nom,
        "prenom" => $prenom,
        "email" => $email,
        "mot_de_passe" => $hachage
    ]);
} catch (PDOException $e) {
    header("Location: inscription.php?erreur=inscription_impossible");
    exit;
}

header("Location: login.php?message=inscription_ok", true, 303);
exit;