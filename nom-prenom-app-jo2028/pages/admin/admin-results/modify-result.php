<?php
session_start();
require_once("../../../database/database.php");

// "Vérification de sécurité habituelle."
if (!isset($_SESSION['login'])) {
    header('Location: ../../../index.php');
    exit();
}

// "Je récupère les deux ID (Athlète et Épreuve) depuis l'URL pour savoir quoi modifier."
$id_athlete = filter_input(INPUT_GET, 'id_athlete', FILTER_VALIDATE_INT);
$id_epreuve = filter_input(INPUT_GET, 'id_epreuve', FILTER_VALIDATE_INT);

// "TRAITEMENT DE LA MISE À JOUR : Quand on valide le formulaire."
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // "Je récupère les ID cachés dans le formulaire."
    $id_athlete = filter_input(INPUT_POST, 'id_athlete', FILTER_VALIDATE_INT);
    $id_epreuve = filter_input(INPUT_POST, 'id_epreuve', FILTER_VALIDATE_INT);
    
    // "Je récupère le nouveau résultat (performance)."
    $resultat = filter_input(INPUT_POST, 'resultat', FILTER_SANITIZE_SPECIAL_CHARS);

    // "Vérification du token CSRF."
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $_SESSION['error'] = "Token invalide.";
    } else {
        try {
            // "Je mets à jour uniquement le champ 'resultat' pour ce couple Athlète/Épreuve précis."
            $query = "UPDATE PARTICIPER SET resultat = :resultat WHERE id_athlete = :id_athlete AND id_epreuve = :id_epreuve";
            $stmt = $connexion->prepare($query);
            $stmt->execute([':resultat' => $resultat, ':id_athlete' => $id_athlete, ':id_epreuve' => $id_epreuve]);
            
            $_SESSION['success'] = "Résultat modifié.";
            header("Location: manage-results.php");
            exit();
        } catch (PDOException $e) {
            $_SESSION['error'] = "Erreur : " . $e->getMessage();
        }
    }
}

// "PRÉPARATION DE L'AFFICHAGE : Je récupère les infos actuelles pour pré-remplir le formulaire."
try {
    // "Je fais une requête pour obtenir les noms et le résultat actuel."
    $query = "SELECT * FROM PARTICIPER 
              INNER JOIN ATHLETE ON PARTICIPER.id_athlete = ATHLETE.id_athlete 
              INNER JOIN EPREUVE ON PARTICIPER.id_epreuve = EPREUVE.id_epreuve 
              WHERE PARTICIPER.id_athlete = :id_athlete AND PARTICIPER.id_epreuve = :id_epreuve";
    $stmt = $connexion->prepare($query);
    $stmt->execute([':id_athlete' => $id_athlete, ':id_epreuve' => $id_epreuve]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $_SESSION['error'] = "Erreur : " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../../../css/normalize.css">
    <link rel="stylesheet" href="../../../css/styles-computer.css">
    <link rel="stylesheet" href="../../../css/styles-responsive.css">
    <title>Modifier un Résultat</title>
</head>
<body>
    <header>
        <nav>
            <ul class="menu">
                <li><a href="../admin.php">Accueil</a></li>
                <li><a href="manage-results.php">Gestion Résultats</a></li>
                <li><a href="../../logout.php">Déconnexion</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1>Modifier un Résultat</h1>
        <?php if (isset($_SESSION['error'])) { echo '<p style="color: red;">' . $_SESSION['error'] . '</p>'; unset($_SESSION['error']); } ?>

        <form action="modify-result.php" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            
            <input type="hidden" name="id_athlete" value="<?php echo $row['id_athlete']; ?>">
            <input type="hidden" name="id_epreuve" value="<?php echo $row['id_epreuve']; ?>">

            <p><strong>Athlète :</strong> <?php echo htmlspecialchars($row['nom_athlete'] . " " . $row['prenom_athlete']); ?></p>
            <p><strong>Épreuve :</strong> <?php echo htmlspecialchars($row['nom_epreuve']); ?></p>

            <label>Résultat :</label>
            <input type="text" name="resultat" value="<?php echo htmlspecialchars($row['resultat']); ?>" required>

            <input type="submit" value="Modifier">
        </form>
    </main>
    <footer>
        <figure><img src="../../../img/logo-jo.png" alt="logo JO"></figure>
    </footer>
</body>
</html>