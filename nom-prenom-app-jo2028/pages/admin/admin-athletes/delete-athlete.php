<?php
session_start();
require_once("../../../database/database.php");

// "Vérification de sécurité."
if (!isset($_SESSION['login'])) {
    header('Location: ../../../index.php');
    exit();
}

// "Je récupère l'ID de l'athlète à supprimer qui est passé dans l'URL."
$id_athlete = filter_input(INPUT_GET, 'id_athlete', FILTER_VALIDATE_INT);

// "Si j'ai bien un ID valide..."
if ($id_athlete) {
    try {
        // "Je prépare une requête de suppression (DELETE)."
        $query = "DELETE FROM ATHLETE WHERE id_athlete = :id";
        $stmt = $connexion->prepare($query);
        // "J'exécute la suppression."
        $stmt->execute([':id' => $id_athlete]);
        $_SESSION['success'] = "Athlète supprimé.";
    } catch (PDOException $e) {
        // "Si la suppression échoue (souvent à cause d'une contrainte de clé étrangère dans la table PARTICIPER), j'affiche une erreur."
        $_SESSION['error'] = "Erreur : Impossible de supprimer (des résultats sont peut-être liés).";
    }
}

// "Je redirige l'utilisateur vers la liste des athlètes."
header('Location: manage-athletes.php');
exit();
?>