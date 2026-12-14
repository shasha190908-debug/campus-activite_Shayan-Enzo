<?php
session_start();
$titrePage = "Connexion";
require __DIR__ . "/../src/inclusions/entete.php";
?>
    <main class="container py-5" style="max-width: 480px;">
        <h1>Connexion</h1>

        <?php
        if (isset($_GET["erreur"]) && $_GET["erreur"] == "connexion_requise") {
            echo '<div class="alert alert-warning">Vous devez être connecté pour accéder à cette page.</div>';
        }
        if (isset($_GET["erreur"]) && $_GET["erreur"] == "identifiants") {
            echo '<div class="alert alert-danger">Identifiants incorrects.</div>';
        }
        if (isset($_GET["message"]) && $_GET["message"] == "inscription_ok") {
            echo '<div class="alert alert-success">Compte créé. Vous pouvez vous connecter.</div>';
        }
        if (isset($_GET["message"]) && $_GET["message"] == "deconnexion") {
            echo '<div class="alert alert-success">Vous êtes déconnecté.</div>';
        }
        ?>

        <form method="post" action="traitement_login.php">
            <label for="email">E-mail :</label>
            <input type="email" name="email" id="email" class="form-control mb-3" required>

            <label for="mot_de_passe">Mot de passe :</label>
            <input type="password" name="mot_de_passe" id="mot_de_passe" class="form-control mb-3" required>

            <button type="submit" class="btn btn-primary">Se connecter</button>
        </form>
        <p class="mt-3"><a href="inscription.php">Créer un compte</a></p>
    </main>
<?php require __DIR__ . "/../src/inclusions/pied.php"; ?>