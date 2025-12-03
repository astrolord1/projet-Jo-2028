<?php
session_start();
require_once("../../../database/database.php");

// "Sécurité admin."
if (!isset($_SESSION['login'])) {
    header('Location: ../../../index.php');
    exit();
}

// "SUPPRESSION"
$id_pays = filter_input(INPUT_GET, 'id_pays', FILTER_VALIDATE_INT);

if ($id_pays) {
    try {
        // "Je supprime le pays ciblé."
        $query = "DELETE FROM PAYS WHERE id_pays = :id";
        $stmt = $connexion->prepare($query);
        $stmt->execute([':id' => $id_pays]);
        $_SESSION['success'] = "Pays supprimé.";
    } catch (PDOException $e) {
        // "Si le pays est lié à un athlète, la suppression est impossible."
        $_SESSION['error'] = "Erreur : Impossible de supprimer ce pays (utilisé par un athlète).";
    }
}

header('Location: manage-countries.php');
exit();
?>