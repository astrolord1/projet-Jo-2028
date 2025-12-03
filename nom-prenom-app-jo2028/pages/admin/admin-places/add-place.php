<?php
session_start();
require_once("../../../database/database.php");

// "Vérification de sécurité."
if (!isset($_SESSION['login'])) {
    header('Location: ../../../index.php');
    exit();
}

// "TRAITEMENT DU FORMULAIRE"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // "Je récupère les données saisies."
    $nom_lieu = filter_input(INPUT_POST, 'nom_lieu', FILTER_SANITIZE_SPECIAL_CHARS);
    $adresse_lieu = filter_input(INPUT_POST, 'adresse_lieu', FILTER_SANITIZE_SPECIAL_CHARS);
    $cp_lieu = filter_input(INPUT_POST, 'cp_lieu', FILTER_SANITIZE_SPECIAL_CHARS);
    $ville_lieu = filter_input(INPUT_POST, 'ville_lieu', FILTER_SANITIZE_SPECIAL_CHARS);

    // "Vérification CSRF."
    if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }

    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $_SESSION['error'] = "Token invalide.";
    } elseif (empty($nom_lieu) || empty($adresse_lieu) || empty($cp_lieu) || empty($ville_lieu)) {
        $_SESSION['error'] = "Tous les champs sont obligatoires.";
    } else {
        try {
            // "VÉRIFICATION ANTI-DOUBLON : Je vérifie si ce nom de lieu existe déjà."
            $check = $connexion->prepare("SELECT id_lieu FROM LIEU WHERE nom_lieu = :nom");
            $check->execute([':nom' => $nom_lieu]);

            if ($check->rowCount() > 0) {
                // "Si le lieu existe déjà, j'affiche une erreur."
                $_SESSION['error'] = "Ce lieu existe déjà.";
            } else {
                // "Sinon, j'ajoute le nouveau lieu."
                $query = "INSERT INTO LIEU (nom_lieu, adresse_lieu, cp_lieu, ville_lieu) VALUES (:nom, :adresse, :cp, :ville)";
                $stmt = $connexion->prepare($query);
                $stmt->execute([
                    ':nom' => $nom_lieu,
                    ':adresse' => $adresse_lieu,
                    ':cp' => $cp_lieu,
                    ':ville' => $ville_lieu
                ]);

                $_SESSION['success'] = "Lieu ajouté.";
                header("Location: manage-places.php");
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
    <title>Ajouter un Lieu</title>
</head>
<body>
    <header>
        <nav>
            <ul class="menu">
                <li><a href="../admin.php">Accueil</a></li>
                <li><a href="manage-places.php">Gestion Lieux</a></li>
                <li><a href="../../logout.php">Déconnexion</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1>Ajouter un Lieu</h1>
        <?php if (isset($_SESSION['error'])) { echo '<p style="color: red;">' . $_SESSION['error'] . '</p>'; unset($_SESSION['error']); } ?>

        <form action="add-place.php" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            
            <label>Nom du Lieu :</label>
            <input type="text" name="nom_lieu" required>

            <label>Adresse :</label>
            <input type="text" name="adresse_lieu" required>

            <label>Code Postal :</label>
            <input type="text" name="cp_lieu" required maxlength="5">

            <label>Ville :</label>
            <input type="text" name="ville_lieu" required>

            <input type="submit" value="Ajouter">
        </form>
    </main>
    <footer>
        <figure><img src="../../../img/logo-jo.png" alt="logo JO"></figure>
    </footer>
</body>
</html>