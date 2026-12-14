<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8') ?> | Campus activités</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<header class="site-header">
    <nav class="container site-nav" aria-label="Navigation principale">
        <a class="brand" href="index.php">Campus activités</a>
        <a href="activites.php">Catalogue</a>
        <?php if (isset($_SESSION["utilisateur_id"])) { ?>
            <a href="mes_inscriptions.php">Mes inscriptions</a>
            <span>Bonjour <?= htmlspecialchars($_SESSION["prenom"], ENT_QUOTES, "UTF-8") ?></span>
            <a href="deconnexion.php">Déconnexion</a>
        <?php } else { ?>
            <a href="login.php">Connexion</a>
            <a href="inscription.php">Créer un compte</a>
        <?php } ?>
    </nav>
</header>
