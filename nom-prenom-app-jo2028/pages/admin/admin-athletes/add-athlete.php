<?php
session_start();
require_once("../../../database/database.php");

// "Vérification de sécurité : je m'assure que l'utilisateur est connecté."
if (!isset($_SESSION['login'])) {
    header('Location: ../../../index.php');
    exit();
}

// "TRAITEMENT DU FORMULAIRE"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // "Je récupère et nettoie les données saisies par l'utilisateur."
    $nom = filter_input(INPUT_POST, 'nom_athlete', FILTER_SANITIZE_SPECIAL_CHARS);
    $prenom = filter_input(INPUT_POST, 'prenom_athlete', FILTER_SANITIZE_SPECIAL_CHARS);
    $id_pays = filter_input(INPUT_POST, 'id_pays', FILTER_VALIDATE_INT);
    $id_genre = filter_input(INPUT_POST, 'id_genre', FILTER_VALIDATE_INT);

    // "Vérification du jeton de sécurité CSRF."
    if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }

    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $_SESSION['error'] = "Token invalide.";
    } elseif (empty($nom) || empty($prenom) || empty($id_pays) || empty($id_genre)) {
        $_SESSION['error'] = "Tous les champs sont obligatoires.";
    } else {
        try {
            // "VÉRIFICATION ANTI-DOUBLON : C'est ici que je teste l'unicité."
            // "Je demande à la base si elle connait déjà un athlète avec CE nom ET CE prénom."
            $check = $connexion->prepare("SELECT id_athlete FROM ATHLETE WHERE nom_athlete = :nom AND prenom_athlete = :prenom");
            $check->execute([':nom' => $nom, ':prenom' => $prenom]);

            // "Si la requête me renvoie au moins une ligne (rowCount > 0), c'est que l'athlète existe déjà."
            if ($check->rowCount() > 0) {
                $_SESSION['error'] = "Cet athlète existe déjà.";
            } else {
                // "Si aucun doublon n'est trouvé, je peux procéder à l'insertion."
                $query = "INSERT INTO ATHLETE (nom_athlete, prenom_athlete, id_pays, id_genre) VALUES (:nom, :prenom, :pays, :genre)";
                $stmt = $connexion->prepare($query);
                $stmt->execute([':nom' => $nom, ':prenom' => $prenom, ':pays' => $id_pays, ':genre' => $id_genre]);
                
                $_SESSION['success'] = "Athlète ajouté.";
                header("Location: manage-athletes.php");
                exit();
            }
        } catch (PDOException $e) {
            $_SESSION['error'] = "Erreur : " . $e->getMessage();
        }
    }
}

// "PRÉPARATION DE L'AFFICHAGE (Listes déroulantes)"
try {
    $paysList = $connexion->query("SELECT * FROM PAYS ORDER BY nom_pays")->fetchAll(PDO::FETCH_ASSOC);
    $genresList = $connexion->query("SELECT * FROM GENRE ORDER BY nom_genre")->fetchAll(PDO::FETCH_ASSOC);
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
    <title>Ajouter un Athlète</title>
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
        <h1>Ajouter un Athlète</h1>
        <?php if (isset($_SESSION['error'])) { echo '<p style="color: red;">' . $_SESSION['error'] . '</p>'; unset($_SESSION['error']); } ?>

        <form action="add-athlete.php" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            
            <label>Nom :</label>
            <input type="text" name="nom_athlete" required>

            <label>Prénom :</label>
            <input type="text" name="prenom_athlete" required>

            <label>Pays :</label>
            <select name="id_pays" required>
                <option value="">Sélectionnez un pays</option>
                <?php foreach ($paysList as $pays): ?>
                    <option value="<?php echo $pays['id_pays']; ?>"><?php echo htmlspecialchars($pays['nom_pays']); ?></option>
                <?php endforeach; ?>
            </select>

            <label>Genre :</label>
            <select name="id_genre" required>
                <option value="">Sélectionnez un genre</option>
                <?php foreach ($genresList as $genre): ?>
                    <option value="<?php echo $genre['id_genre']; ?>"><?php echo htmlspecialchars($genre['nom_genre']); ?></option>
                <?php endforeach; ?>
            </select>

            <input type="submit" value="Ajouter">
        </form>
    </main>
    <footer>
        <figure><img src="../../../img/logo-jo.png" alt="logo JO"></figure>
    </footer>
</body>
</html>