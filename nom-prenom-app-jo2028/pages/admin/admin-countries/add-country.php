<?php
session_start();
require_once("../../../database/database.php");

// "Sécurité admin."
if (!isset($_SESSION['login'])) {
    header('Location: ../../../index.php');
    exit();
}

// "TRAITEMENT DU FORMULAIRE D'AJOUT"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // "Je nettoie le nom du pays reçu."
    $nom_pays = filter_input(INPUT_POST, 'nom_pays', FILTER_SANITIZE_SPECIAL_CHARS);

    // "Je vérifie le token CSRF."
    if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }

    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $_SESSION['error'] = "Token invalide.";
    } elseif (empty($nom_pays)) {
        $_SESSION['error'] = "Le nom du pays est vide.";
    } else {
        try {
            // "Je vérifie si le pays existe déjà (Anti-Doublon)."
            $check = $connexion->prepare("SELECT id_pays FROM PAYS WHERE nom_pays = :nom");
            $check->execute([':nom' => $nom_pays]);

            if ($check->rowCount() > 0) {
                $_SESSION['error'] = "Ce pays existe déjà.";
            } else {
                // "J'insère le nouveau pays dans la base."
                $query = "INSERT INTO PAYS (nom_pays) VALUES (:nom)";
                $stmt = $connexion->prepare($query);
                $stmt->execute([':nom' => $nom_pays]);
                
                $_SESSION['success'] = "Pays ajouté.";
                header("Location: manage-countries.php");
                exit();
            }
        } catch (PDOException $e) {
            $_SESSION['error'] = "Erreur : " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../../../css/normalize.css">
    <link rel="stylesheet" href="../../../css/styles-computer.css">
    <link rel="stylesheet" href="../../../css/styles-responsive.css">
    <title>Ajouter un Pays</title>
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
        <h1>Ajouter un Pays</h1>
        <?php if (isset($_SESSION['error'])) { echo '<p style="color: red;">' . $_SESSION['error'] . '</p>'; unset($_SESSION['error']); } ?>

        <form action="add-country.php" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            
            <label>Nom du Pays :</label>
            <input type="text" name="nom_pays" required>

            <input type="submit" value="Ajouter">
        </form>
    </main>
    <footer>
        <figure><img src="../../../img/logo-jo.png" alt="logo JO"></figure>
    </footer>
</body>
</html>