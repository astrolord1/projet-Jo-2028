<?php
session_start();
require_once("../../../database/database.php");

// "Sécurité."
if (!isset($_SESSION['login'])) {
    header('Location: ../../../index.php');
    exit();
}

$id_lieu = filter_input(INPUT_GET, 'id_lieu', FILTER_VALIDATE_INT);

// "TRAITEMENT DE LA MISE À JOUR"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_lieu = filter_input(INPUT_POST, 'id_lieu', FILTER_VALIDATE_INT);
    $nom_lieu = filter_input(INPUT_POST, 'nom_lieu', FILTER_SANITIZE_SPECIAL_CHARS);
    $adresse_lieu = filter_input(INPUT_POST, 'adresse_lieu', FILTER_SANITIZE_SPECIAL_CHARS);
    $cp_lieu = filter_input(INPUT_POST, 'cp_lieu', FILTER_SANITIZE_SPECIAL_CHARS);
    $ville_lieu = filter_input(INPUT_POST, 'ville_lieu', FILTER_SANITIZE_SPECIAL_CHARS);

    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $_SESSION['error'] = "Token invalide.";
    } else {
        try {
            // "VÉRIFICATION ANTI-DOUBLON : Je vérifie si ce nom existe déjà AILLEURS (id_lieu != :id)."
            $check = $connexion->prepare("SELECT id_lieu FROM LIEU WHERE nom_lieu = :nom AND id_lieu != :id");
            $check->execute([':nom' => $nom_lieu, ':id' => $id_lieu]);

            if ($check->rowCount() > 0) {
                $_SESSION['error'] = "Ce lieu existe déjà.";
            } else {
                // "Si pas de doublon, je mets à jour."
                $query = "UPDATE LIEU SET nom_lieu = :nom, adresse_lieu = :adresse, cp_lieu = :cp, ville_lieu = :ville WHERE id_lieu = :id";
                $stmt = $connexion->prepare($query);
                $stmt->execute([
                    ':nom' => $nom_lieu,
                    ':adresse' => $adresse_lieu,
                    ':cp' => $cp_lieu,
                    ':ville' => $ville_lieu,
                    ':id' => $id_lieu
                ]);

                $_SESSION['success'] = "Lieu modifié.";
                header("Location: manage-places.php");
                exit();
            }
        } catch (PDOException $e) {
            $_SESSION['error'] = "Erreur : " . $e->getMessage();
        }
    }
}

// "RÉCUPÉRATION DONNÉES"
try {
    $stmt = $connexion->prepare("SELECT * FROM LIEU WHERE id_lieu = :id");
    $stmt->execute([':id' => $id_lieu]);
    $lieu = $stmt->fetch(PDO::FETCH_ASSOC);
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
    <title>Modifier un Lieu</title>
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
        <h1>Modifier un Lieu</h1>
        <?php if (isset($_SESSION['error'])) { echo '<p style="color: red;">' . $_SESSION['error'] . '</p>'; unset($_SESSION['error']); } ?>

        <form action="modify-place.php" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <input type="hidden" name="id_lieu" value="<?php echo $lieu['id_lieu']; ?>">

            <label>Nom du Lieu :</label>
            <input type="text" name="nom_lieu" value="<?php echo htmlspecialchars($lieu['nom_lieu']); ?>" required>

            <label>Adresse :</label>
            <input type="text" name="adresse_lieu" value="<?php echo htmlspecialchars($lieu['adresse_lieu']); ?>" required>

            <label>Code Postal :</label>
            <input type="text" name="cp_lieu" value="<?php echo htmlspecialchars($lieu['cp_lieu']); ?>" required maxlength="5">

            <label>Ville :</label>
            <input type="text" name="ville_lieu" value="<?php echo htmlspecialchars($lieu['ville_lieu']); ?>" required>

            <input type="submit" value="Modifier">
        </form>
    </main>
    <footer>
        <figure><img src="../../../img/logo-jo.png" alt="logo JO"></figure>
    </footer>
</body>
</html>