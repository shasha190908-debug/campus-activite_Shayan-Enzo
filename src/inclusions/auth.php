<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function estConnecte(): bool
{
    return isset($_SESSION['id_compte']);
}
function exigerConnexion(): void
{
    if (!estConnecte()) {
        header('Location: connexion.php');
        exit;
    }
}