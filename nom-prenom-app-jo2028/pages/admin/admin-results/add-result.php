<?php
session_start();
require_once("../../../database/database.php");

// "Vérification de sécurité : on s'assure que c'est bien un admin."
if (!isset($_SESSION['login'])) {
    header('Location: ../../../index.php');
    exit();
}

// "TRAITEMENT DU FORMULAIRE : On rentre ici quand on clique sur 'Ajouter'."
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // "Je récupère les ID de l'athlète et de l'épreuve choisis dans les listes."
    $id_athlete = filter_input(INPUT_POST, 'id_athlete', FILTER_VALIDATE_INT);
    $id_epreuve = filter_input(INPUT_POST, 'id_epreuve', FILTER_VALIDATE_INT);
    
    // "Je récupère le résultat saisi et je le nettoie (suppression des balises HTML)."
    $resultat = filter_input(INPUT_POST, 'resultat', FILTER_SANITIZE_SPECIAL_CHARS);

    // "Je génère ou récupère le token CSRF pour la sécurité."
    if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }

    // "Je vérifie que le token est valide pour empêcher les attaques CSRF."
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $_SESSION['error'] = "Token invalide.";
    } elseif (empty($id_athlete) || empty($id_epreuve) || empty($resultat)) {
        // "Je vérifie que tous les champs sont bien remplis."
        $_SESSION['error'] = "Tous les champs sont obligatoires.";
    } else {
        try {
            // "Je vérifie d'abord si ce couple Athlète/Épreuve existe déjà."
            // "Un athlète ne peut pas avoir deux résultats pour la même épreuve."
            $check = $connexion->prepare("SELECT * FROM PARTICIPER WHERE id_athlete = :id_athlete AND id_epreuve = :id_epreuve");
            $check->execute([':id_athlete' => $id_athlete, ':id_epreuve' => $id_epreuve]);

            if ($check->rowCount() > 0) {
                $_SESSION['error'] = "Cet athlète a déjà un résultat pour cette épreuve.";
            } else {
                // "Si c'est bon, j'insère le résultat dans la table d'association PARTICIPER."
                $query = "INSERT INTO PARTICIPER (id_athlete, id_epreuve, resultat) VALUES (:id_athlete, :id_epreuve, :resultat)";
                $stmt = $connexion->prepare($query);
                $stmt->execute([':id_athlete' => $id_athlete, ':id_epreuve' => $id_epreuve, ':resultat' => $resultat]);
                
                $_SESSION['success'] = "Résultat ajouté.";
                header("Location: manage-results.php");
                exit();
            }
        } catch (PDOException $e) {
            $_SESSION['error'] = "Erreur : " . $e->getMessage();
        }
    }
}

// "PRÉPARATION DE L'AFFICHAGE : Je dois charger les données pour les menus déroulants."
try {
    // "Je récupère la liste de tous les athlètes."
    $athletes = $connexion->query("SELECT * FROM ATHLETE ORDER BY nom_athlete")->fetchAll(PDO::FETCH_ASSOC);
    // "Je récupère la liste de toutes les épreuves."
    $epreuves = $connexion->query("SELECT * FROM EPREUVE ORDER BY nom_epreuve")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $_SESSION['error'] = "Erreur chargement données : " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../../../css/normalize.css">
    <link rel="stylesheet" href="../../../css/styles-computer.css">
    <link rel="stylesheet" href="../../../css/styles-responsive.css">
    <title>Ajouter un Résultat</title>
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
        <h1>Ajouter un Résultat</h1>
        <?php if (isset($_SESSION['error'])) { echo '<p style="color: red;">' . $_SESSION['error'] . '</p>'; unset($_SESSION['error']); } ?>

        <form action="add-result.php" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            
            <label>Athlète :</label>
            <select name="id_athlete" required>
                <option value="">Sélectionnez un athlète</option>
                <?php foreach ($athletes as $athlete): ?>
                    <option value="<?php echo $athlete['id_athlete']; ?>"><?php echo htmlspecialchars($athlete['nom_athlete'] . " " . $athlete['prenom_athlete']); ?></option>
                <?php endforeach; ?>
            </select>

            <label>Épreuve :</label>
            <select name="id_epreuve" required>
                <option value="">Sélectionnez une épreuve</option>
                <?php foreach ($epreuves as $epreuve): ?>
                    <option value="<?php echo $epreuve['id_epreuve']; ?>"><?php echo htmlspecialchars($epreuve['nom_epreuve']); ?></option>
                <?php endforeach; ?>
            </select>

            <label>Résultat :</label>
            <input type="text" name="resultat" required>

            <input type="submit" value="Ajouter">
        </form>
    </main>
    <footer>
        <figure><img src="../../../img/logo-jo.png" alt="logo JO"></figure>
    </footer>
</body>
</html>