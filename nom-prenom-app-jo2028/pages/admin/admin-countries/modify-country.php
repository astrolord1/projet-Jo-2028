<?php
session_start();
require_once("../../../database/database.php");

// "Sécurité admin."
if (!isset($_SESSION['login'])) {
    header('Location: ../../../index.php');
    exit();
}

$id_pays = filter_input(INPUT_GET, 'id_pays', FILTER_VALIDATE_INT);

// "TRAITEMENT DE LA MISE À JOUR"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_pays = filter_input(INPUT_POST, 'id_pays', FILTER_VALIDATE_INT);
    $nom_pays = filter_input(INPUT_POST, 'nom_pays', FILTER_SANITIZE_SPECIAL_CHARS);

    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $_SESSION['error'] = "Token invalide.";
    } else {
        try {
            // "Vérification Anti-Doublon : est-ce que ce nom est déjà pris par un autre pays ?"
            $check = $connexion->prepare("SELECT id_pays FROM PAYS WHERE nom_pays = :nom AND id_pays != :id");
            $check->execute([':nom' => $nom_pays, ':id' => $id_pays]);

            if ($check->rowCount() > 0) {
                $_SESSION['error'] = "Ce pays existe déjà.";
            } else {
                // "Je mets à jour le nom du pays."
                $query = "UPDATE PAYS SET nom_pays = :nom WHERE id_pays = :id";
                $stmt = $connexion->prepare($query);
                $stmt->execute([':nom' => $nom_pays, ':id' => $id_pays]);
                
                $_SESSION['success'] = "Pays modifié.";
                header("Location: manage-countries.php");
                exit();
            }
        } catch (PDOException $e) {
            $_SESSION['error'] = "Erreur : " . $e->getMessage();
        }
    }
}

// "RÉCUPÉRATION DU PAYS À MODIFIER (pour l'affichage)"
try {
    $stmt = $connexion->prepare("SELECT * FROM PAYS WHERE id_pays = :id");
    $stmt->execute([':id' => $id_pays]);
    $pays = $stmt->fetch(PDO::FETCH_ASSOC);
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
    <title>Modifier un Pays</title>
</head>
<body>
    <header>
        <nav>
            <ul class="menu">
                <li><a href="../admin.php">Accueil Administration</a></li>
                <li><a href="../admin-users/manage-users.php">Gestion Utilisateurs</a></li>
                <li><a href="../admin-sports/manage-sports.php">Gestion Sports</a></li>
                <li><a href="../admin-places/manage-places.php">Gestion Lieux</a></li>
                <li><a href="manage-countries.php">Gestion Pays</a></li>
                <li><a href="../admin-events/manage-events.php">Gestion Calendrier</a></li>
                <li><a href="../admin-athletes/manage-athletes.php">Gestion Athlètes</a></li>
                <li><a href="../admin-results/manage-results.php">Gestion Résultats</a></li>
                <li><a href="../../logout.php">Déconnexion</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1>Modifier un Pays</h1>
        <?php if (isset($_SESSION['error'])) { echo '<p style="color: red;">' . $_SESSION['error'] . '</p>'; unset($_SESSION['error']); } ?>

        <form action="modify-country.php" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <input type="hidden" name="id_pays" value="<?php echo $pays['id_pays']; ?>">

            <label>Nom du Pays :</label>
            <input type="text" name="nom_pays" value="<?php echo htmlspecialchars($pays['nom_pays']); ?>" required>

            <input type="submit" value="Modifier">
        </form>
    </main>
    <footer>
        <figure><img src="../../../img/logo-jo.png" alt="logo JO"></figure>
    </footer>
</body>
</html