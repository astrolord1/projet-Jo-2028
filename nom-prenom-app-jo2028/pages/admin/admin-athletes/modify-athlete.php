<?php
session_start();
require_once("../../../database/database.php");

// "Vérification de sécurité."
if (!isset($_SESSION['login'])) {
    header('Location: ../../../index.php');
    exit();
}

$id_athlete = filter_input(INPUT_GET, 'id_athlete', FILTER_VALIDATE_INT);

// "TRAITEMENT DE LA MISE À JOUR"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_athlete = filter_input(INPUT_POST, 'id_athlete', FILTER_VALIDATE_INT);
    $nom = filter_input(INPUT_POST, 'nom_athlete', FILTER_SANITIZE_SPECIAL_CHARS);
    $prenom = filter_input(INPUT_POST, 'prenom_athlete', FILTER_SANITIZE_SPECIAL_CHARS);
    $id_pays = filter_input(INPUT_POST, 'id_pays', FILTER_VALIDATE_INT);
    $id_genre = filter_input(INPUT_POST, 'id_genre', FILTER_VALIDATE_INT);

    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $_SESSION['error'] = "Token invalide.";
    } else {
        try {
            // "VÉRIFICATION ANTI-DOUBLON (Subtilité) :"
            // "Je cherche si ce Nom + Prénom existe déjà chez un AUTRE athlète (id différent du mien)."
            $check = $connexion->prepare("SELECT id_athlete FROM ATHLETE WHERE nom_athlete = :nom AND prenom_athlete = :prenom AND id_athlete != :id");
            $check->execute([':nom' => $nom, ':prenom' => $prenom, ':id' => $id_athlete]);

            if ($check->rowCount() > 0) {
                // "Si je trouve quelqu'un d'autre avec ce nom, je bloque."
                $_SESSION['error'] = "Cet athlète existe déjà.";
            } else {
                // "Sinon, je mets à jour les informations."
                $query = "UPDATE ATHLETE SET nom_athlete=:nom, prenom_athlete=:prenom, id_pays=:pays, id_genre=:genre WHERE id_athlete=:id";
                $stmt = $connexion->prepare($query);
                $stmt->execute([':nom'=>$nom, ':prenom'=>$prenom, ':pays'=>$id_pays, ':genre'=>$id_genre, ':id'=>$id_athlete]);
                
                $_SESSION['success'] = "Athlète modifié.";
                header("Location: manage-athletes.php");
                exit();
            }
        } catch (PDOException $e) {
            $_SESSION['error'] = "Erreur : " . $e->getMessage();
        }
    }
}

// "RECUPERATION DONNEES POUR AFFICHAGE"
try {
    $stmt = $connexion->prepare("SELECT * FROM ATHLETE WHERE id_athlete = :id");
    $stmt->execute([':id' => $id_athlete]);
    $athlete = $stmt->fetch(PDO::FETCH_ASSOC);

    $paysList = $connexion->query("SELECT * FROM PAYS ORDER BY nom_pays")->fetchAll(PDO::FETCH_ASSOC);
    $genresList = $connexion->query("SELECT * FROM GENRE ORDER BY nom_genre")->fetchAll(PDO::FETCH_ASSOC);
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
    <title>Modifier un Athlète</title>
</head>
<body>
    <header>
        <nav>
            <ul class="menu">
                <li><a href="../admin.php">Accueil</a></li>
                <li><a href="manage-athletes.php">Gestion Athlètes</a></li>
                <li><a href="../../logout.php">Déconnexion</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1>Modifier un Athlète</h1>
        <?php if (isset($_SESSION['error'])) { echo '<p style="color: red;">' . $_SESSION['error'] . '</p>'; unset($_SESSION['error']); } ?>

        <form action="modify-athlete.php" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <input type="hidden" name="id_athlete" value="<?php echo $athlete['id_athlete']; ?>">

            <label>Nom :</label>
            <input type="text" name="nom_athlete" value="<?php echo htmlspecialchars($athlete['nom_athlete']); ?>" required>

            <label>Prénom :</label>
            <input type="text" name="prenom_athlete" value="<?php echo htmlspecialchars($athlete['prenom_athlete']); ?>" required>

            <label>Pays :</label>
            <select name="id_pays" required>
                <?php foreach ($paysList as $pays): ?>
                    <option value="<?php echo $pays['id_pays']; ?>" <?php echo ($pays['id_pays'] == $athlete['id_pays']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($pays['nom_pays']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Genre :</label>
            <select name="id_genre" required>
                <?php foreach ($genresList as $genre): ?>
                    <option value="<?php echo $genre['id_genre']; ?>" <?php echo ($genre['id_genre'] == $athlete['id_genre']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($genre['nom_genre']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input type="submit" value="Modifier">
        </form>
    </main>
    <footer>
        <figure><img src="../../../img/logo-jo.png" alt="logo JO"></figure>
    </footer>
</body>
</html>