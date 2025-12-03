<?php
session_start();
require_once("../../../database/database.php");

// "Vérification de sécurité."
if (!isset($_SESSION['login'])) {
    header('Location: ../../../index.php');
    exit();
}

// "SUPPRESSION : Je récupère les deux ID nécessaires pour identifier la ligne."
$id_athlete = filter_input(INPUT_GET, 'id_athlete', FILTER_VALIDATE_INT);
$id_epreuve = filter_input(INPUT_GET, 'id_epreuve', FILTER_VALIDATE_INT);

// "Si j'ai bien les deux ID..."
if ($id_athlete && $id_epreuve) {
    try {
        // "Je supprime la ligne correspondante dans la table PARTICIPER."
        $query = "DELETE FROM PARTICIPER WHERE id_athlete = :id_athlete AND id_epreuve = :id_epreuve";
        $stmt = $connexion->prepare($query);
        $stmt->execute([':id_athlete' => $id_athlete, ':id_epreuve' => $id_epreuve]);
        $_SESSION['success'] = "Résultat supprimé.";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Erreur lors de la suppression : " . $e->getMessage();
    }
}

// "Je redirige vers la liste des résultats."
header('Location: manage-results.php');
exit();
?>