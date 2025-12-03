<?php
session_start();
require_once("../../../database/database.php");

// 1. SÉCURITÉ : Vérification de connexion
if (!isset($_SESSION['login'])) {
    header('Location: ../../../index.php');
    exit();
}

// 2. TRAITEMENT DE LA SUPPRESSION
$id_admin = filter_input(INPUT_GET, 'id_admin', FILTER_VALIDATE_INT);

// "Je vérifie qu'on ne se supprime pas soi-même."
if ($id_admin && $id_admin != $_SESSION['id_admin']) {
    try {
        $query = "DELETE FROM ADMINISTRATEUR WHERE id_admin = :id";
        $statement = $connexion->prepare($query);
        $statement->execute([':id' => $id_admin]);
        $_SESSION['success'] = "Administrateur supprimé.";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Erreur lors de la suppression.";
    }
} else {
    $_SESSION['error'] = "Suppression impossible.";
}

// 3. REDIRECTION
header('Location: manage-users.php');
exit();
?>