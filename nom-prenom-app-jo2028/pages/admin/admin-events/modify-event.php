<?php
session_start();
require_once("../../../database/database.php");

// 1. SÉCURITÉ
if (!isset($_SESSION['login'])) {
    header('Location: ../../../index.php');
    exit();
}

// "Je récupère l'ID de l'épreuve à modifier dans l'URL (GET) pour savoir quoi afficher."
$id_epreuve = filter_input(INPUT_GET, 'id_epreuve', FILTER_VALIDATE_INT);

// 2. MISE A JOUR (QUAND ON CLIQUE SUR MODIFIER)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // "C'est le bloc important de récupération des données."
    
    // "Je récupère l'ID de l'épreuve (caché dans le formulaire). Je vérifie que c'est bien un nombre (INT)."
    $id_epreuve = filter_input(INPUT_POST, 'id_epreuve', FILTER_VALIDATE_INT);
    
    // "Je récupère le nouveau nom. Je le 'nettoie' (SANITIZE) pour enlever tout code malveillant."
    $nom = filter_input(INPUT_POST, 'nom_epreuve', FILTER_SANITIZE_SPECIAL_CHARS);
    
    // "Je récupère la date et l'heure directement."
    $date = $_POST['date_epreuve'];
    $heure = $_POST['heure_epreuve'];
    
    // "Je récupère l'ID du sport choisi. Je vérifie que c'est bien un entier (INT)."
    $id_sport = filter_input(INPUT_POST, 'id_sport', FILTER_VALIDATE_INT);
    
    // "Je récupère l'ID du lieu choisi. Je vérifie aussi que c'est un entier (INT)."
    $id_lieu = filter_input(INPUT_POST, 'id_lieu', FILTER_VALIDATE_INT);

    // "Vérification classique du token CSRF."
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $_SESSION['error'] = "Token invalide.";
    } else {
        try {
            // "Je lance la mise à jour (UPDATE)."
            // "Je dis à la base : Change le nom, la date, l'heure, le sport et le lieu POUR cette épreuve précise (WHERE id_epreuve = ...)."
            $query = "UPDATE EPREUVE SET nom_epreuve=:nom, date_epreuve=:date, heure_epreuve=:heure, id_sport=:sport, id_lieu=:lieu WHERE id_epreuve=:id";
            $stmt = $connexion->prepare($query);
            $stmt->execute([':nom'=>$nom, ':date'=>$date, ':heure'=>$heure, ':sport'=>$id_sport, ':lieu'=>$id_lieu, ':id'=>$id_epreuve]);
            
            $_SESSION['success'] = "Épreuve modifiée.";
            header("Location: manage-events.php");
            exit();
        } catch (PDOException $e) {
            $_SESSION['error'] = "Erreur : " . $e->getMessage();
        }
    }
}

// 3. RECUPERATION DONNEES (POUR PRE-REMPLIR)
try {
    // "Je vais chercher toutes les infos de l'épreuve actuelle pour pré-remplir le formulaire."
    $stmt = $connexion->prepare("SELECT * FROM EPREUVE WHERE id_epreuve = :id");
    $stmt->execute([':id' => $id_epreuve]);
    $event = $stmt->fetch(PDO::FETCH_ASSOC);

    // "Je charge aussi les listes de tous les sports et lieux pour les menus déroulants."
    $sports = $connexion->query("SELECT * FROM SPORT ORDER BY nom_sport")->fetchAll(PDO::FETCH_ASSOC);
    $lieux = $connexion->query("SELECT * FROM LIEU ORDER BY nom_lieu")->fetchAll(PDO::FETCH_ASSOC);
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
    <title>Modifier une Épreuve</title>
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
        <h1>Modifier une Épreuve</h1>
        <?php if (isset($_SESSION['error'])) { echo '<p style="color: red;">' . $_SESSION['error'] . '</p>'; unset($_SESSION['error']); } ?>

        <form action="modify-event.php" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <input type="hidden" name="id_epreuve" value="<?php echo $event['id_epreuve']; ?>">

            <label>Nom :</label>
            <input type="text" name="nom_epreuve" value="<?php echo htmlspecialchars($event['nom_epreuve']); ?>" required>

            <label>Date :</label>
            <input type="date" name="date_epreuve" value="<?php echo $event['date_epreuve']; ?>" required>

            <label>Heure :</label>
            <input type="time" name="heure_epreuve" value="<?php echo $event['heure_epreuve']; ?>" required>

            <label>Sport :</label>
            <select name="id_sport" required>
                <?php foreach ($sports as $sport): ?>
                    <option value="<?php echo $sport['id_sport']; ?>" <?php echo ($sport['id_sport'] == $event['id_sport']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($sport['nom_sport']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Lieu :</label>
            <select name="id_lieu" required>
                <?php foreach ($lieux as $lieu): ?>
                    <option value="<?php echo $lieu['id_lieu']; ?>" <?php echo ($lieu['id_lieu'] == $event['id_lieu']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($lieu['nom_lieu']); ?>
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