<?php
session_start();
require_once("../../../database/database.php");

// 1. SÉCURITÉ
if (!isset($_SESSION['login'])) {
    header('Location: ../../../index.php');
    exit();
}

// 2. SUPPRESSION
$id_lieu = filter_input(INPUT_GET, 'id_lieu', FILTER_VALIDATE_INT);

if ($id_lieu) {
    try {
        // "Je supprime le lieu ciblé par son ID."
        $query = "DELETE FROM LIEU WHERE id_lieu = :id";
        $stmt = $connexion->prepare($query);
        $stmt->execute([':id' => $id_lieu]);
        $_SESSION['success'] = "Lieu supprimé.";
    } catch (PDOException $e) {
        // "Gestion d'erreur : impossible de supprimer si le lieu est utilisé dans une épreuve."
        $_SESSION['error'] = "Erreur : Impossible de supprimer ce lieu (lié à une épreuve).";
    }
}

header('Location: manage-places.php');
exit();
?>