<?php
session_start();
require_once("../../../database/database.php");

// 1. SÉCURITÉ
if (!isset($_SESSION['login'])) {
    header('Location: ../../../index.php');
    exit();
}

// 2. TRAITEMENT DU FORMULAIRE (QUAND ON CLIQUE SUR AJOUTER)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // "Ici, je récupère ce que l'utilisateur a écrit dans le formulaire."
    // "J'utilise filter_input pour nettoyer les données. C'est une sécurité."
    
    // "Pour le texte, je retire les caractères spéciaux (balises HTML) pour éviter le piratage."
    $nom = filter_input(INPUT_POST, 'nom_epreuve', FILTER_SANITIZE_SPECIAL_CHARS);
    
    // "Pour la date et l'heure, je les récupère directement via $_POST."
    $date = $_POST['date_epreuve'];
    $heure = $_POST['heure_epreuve'];
    
    // "Pour le sport et le lieu, je vérifie que ce sont bien des nombres entiers (INT)."
    // "C'est important car ce sont des ID qui relient aux autres tables."
    $id_sport = filter_input(INPUT_POST, 'id_sport', FILTER_VALIDATE_INT);
    $id_lieu = filter_input(INPUT_POST, 'id_lieu', FILTER_VALIDATE_INT);

    // "Je vérifie le jeton de sécurité (CSRF) pour être sûr que la demande vient bien de mon site."
    if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }

    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $_SESSION['error'] = "Token invalide.";
    } elseif (empty($nom) || empty($date) || empty($heure) || empty($id_sport) || empty($id_lieu)) {
        // "Je vérifie qu'aucun champ n'est vide."
        $_SESSION['error'] = "Tous les champs sont obligatoires.";
    } else {
        try {
            // "Tout est bon ! Je prépare la requête d'insertion."
            // "J'insère le nom, la date, l'heure, et les ID du sport et du lieu choisis."
            $query = "INSERT INTO EPREUVE (nom_epreuve, date_epreuve, heure_epreuve, id_sport, id_lieu) VALUES (:nom, :date, :heure, :sport, :lieu)";
            $stmt = $connexion->prepare($query);
            
            // "J'exécute la requête en remplaçant les marqueurs (:nom, etc.) par les vraies valeurs."
            $stmt->execute([':nom' => $nom, ':date' => $date, ':heure' => $heure, ':sport' => $id_sport, ':lieu' => $id_lieu]);
            
            $_SESSION['success'] = "Épreuve ajoutée.";
            header("Location: manage-events.php");
            exit();
        } catch (PDOException $e) {
            $_SESSION['error'] = "Erreur : " . $e->getMessage();
        }
    }
}

// 3. PRÉPARATION DES LISTES DÉROULANTES
try {
    // "Avant d'afficher la page, je dois récupérer la liste des Sports et des Lieux."
    // "Cela me servira à remplir les menus déroulants (<select>) en bas de page."
    $sports = $connexion->query("SELECT * FROM SPORT ORDER BY nom_sport")->fetchAll(PDO::FETCH_ASSOC);
    $lieux = $connexion->query("SELECT * FROM LIEU ORDER BY nom_lieu")->fetchAll(PDO::FETCH_ASSOC);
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
    <title>Ajouter une Épreuve</title>
</head>
<body>
    <header>
        <nav>
            <ul class="menu">
                <li><a href="../admin.php">Accueil</a></li>
                <li><a href="manage-events.php">Gestion Calendrier</a></li>
                <li><a href="../../logout.php">Déconnexion</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1>Ajouter une Épreuve</h1>
        <?php if (isset($_SESSION['error'])) { echo '<p style="color: red;">' . $_SESSION['error'] . '</p>'; unset($_SESSION['error']); } ?>

        <form action="add-event.php" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            
            <label>Nom de l'épreuve :</label>
            <input type="text" name="nom_epreuve" required>

            <label>Date :</label>
            <input type="date" name="date_epreuve" required>

            <label>Heure :</label>
            <input type="time" name="heure_epreuve" required>

            <label>Sport :</label>
            <select name="id_sport" required>
                <option value="">Sélectionnez un sport</option>
                <?php foreach ($sports as $sport): ?>
                    <option value="<?php echo $sport['id_sport']; ?>"><?php echo htmlspecialchars($sport['nom_sport']); ?></option>
                <?php endforeach; ?>
            </select>

            <label>Lieu :</label>
            <select name="id_lieu" required>
                <option value="">Sélectionnez un lieu</option>
                <?php foreach ($lieux as $lieu): ?>
                    <option value="<?php echo $lieu['id_lieu']; ?>"><?php echo htmlspecialchars($lieu['nom_lieu']); ?></option>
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