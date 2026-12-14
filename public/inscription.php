<?php
session_start();
$titrePage = "Créer un compte";
require __DIR__ . "/../src/inclusions/entete.php";
?>
    <main class="container py-5" style="max-width: 480px;">
        <h1>Créer un compte</h1>

        <?php
        if (isset($_GET["erreur"]) && $_GET["erreur"] == "champs") {
            echo '<div class="alert alert-danger">Vérifiez les champs : nom et prénom remplis, e-mail valide, mot de passe de 8 caractères minimum et identique à la confirmation.</div>';
        }
        if (isset($_GET["erreur"]) && $_GET["erreur"] == "inscription_impossible") {
            echo '<div class="alert alert-danger">Inscription impossible. Cette adresse est peut-être déjà utilisée.</div>';
        }
        ?>

        <form method="post" action="traitement_inscription.php">
            <label for="nom">Nom :</label>
            <input type="text" name="nom" id="nom" class="form-control mb-3">

            <label for="prenom">Prénom :</label>
            <input type="text" name="prenom" id="prenom" class="form-control mb-3">

            <label for="email">E-mail :</label>
            <input type="email" name="email" id="email" class="form-control mb-3">

            <label for="mot_de_passe">Mot de passe :</label>
            <input type="password" name="mot_de_passe" id="mot_de_passe" class="form-control mb-3">

            <label for="confirmation">Confirmation :</label>
            <input type="password" name="confirmation" id="confirmation" class="form-control mb-3">

            <button type="submit" class="btn btn-primary">Créer mon compte</button>
        </form>
    </main>
<?php require __DIR__ . "/../src/inclusions/pied.php"; ?>