<?php
session_start();
require_once("../../../database/database.php");

// 1. SÉCURITÉ
if (!isset($_SESSION['login'])) {
    header('Location: ../../../index.php');
    exit();
}

// 2. SUPPRESSION
// "Je récupère l'ID de l'épreuve à supprimer dans l'URL."
$id_epreuve = filter_input(INPUT_GET, 'id_epreuve', FILTER_VALIDATE_INT);

if ($id_epreuve) {
    try {
        // "Je demande à la base de supprimer la ligne correspondante."
        $query = "DELETE FROM EPREUVE WHERE id_epreuve = :id";
        $stmt = $connexion->prepare($query);
        $stmt->execute([':id' => $id_epreuve]);
        $_SESSION['success'] = "Épreuve supprimée.";
    } catch (PDOException $e) {
        // "Si ça échoue (souvent car des athlètes sont déjà inscrits à cette épreuve), j'affiche une erreur."
        $_SESSION['error'] = "Erreur : Impossible de supprimer (des résultats sont peut-être liés).";
    }
}

// "Je redirige vers la liste des épreuves."
header('Location: manage-events.php');
exit();
?>