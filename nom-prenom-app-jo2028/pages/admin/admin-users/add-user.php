<?php
session_start();
require_once("../../../database/database.php");

// 1. SÉCURITÉ : Vérification de connexion
if (!isset($_SESSION['login'])) {
    header('Location: ../../../index.php');
    exit();
}

// 2. TRAITEMENT DU FORMULAIRE 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Nettoyage des données
    $nom = filter_input(INPUT_POST, 'nom_admin', FILTER_SANITIZE_SPECIAL_CHARS);
    $prenom = filter_input(INPUT_POST, 'prenom_admin', FILTER_SANITIZE_SPECIAL_CHARS);
    $login = filter_input(INPUT_POST, 'login', FILTER_SANITIZE_SPECIAL_CHARS);
    $password = $_POST['password'];

    // Vérification Token CSRF
    // 1. Est-ce qu'on a reçu un token ? (!isset)
// 2. Est-ce qu'il est strictement identique à celui en mémoire ? (hash_equals)
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        // Si ça ne matche pas -> ALERTE ! C'est potentiellement une attaque.
        $_SESSION['error'] = "Token invalide.";
    } elseif (empty($nom) || empty($prenom) || empty($login) || empty($password)) {
        $_SESSION['error'] = "Tous les champs sont obligatoires.";
    } else {
        try {
            // "Anti-Doublon."
            $check = $connexion->prepare("SELECT id_admin FROM ADMINISTRATEUR WHERE login = :login");
            $check->execute([':login' => $login]);

            if ($check->rowCount() > 0) {
                $_SESSION['error'] = "Ce login est déjà utilisé.";
            } else {
                // "Je hache le mot de passe avant l'insertion."
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                
                $query = "INSERT INTO ADMINISTRATEUR (nom_admin, prenom_admin, login, password) VALUES (:nom, :prenom, :login, :password)";
                $stmt = $connexion->prepare($query);
                $stmt->execute([':nom' => $nom, ':prenom' => $prenom, ':login' => $login, ':password' => $hashedPassword]);

                $_SESSION['success'] = "Administrateur ajouté.";
                header("Location: manage-users.php");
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
    <title>Ajouter un Administrateur</title>
</head>
<body>
    <header>
        <nav>
            <ul class="menu">
                <li><a href="../admin.php">Accueil</a></li>
                <li><a href="manage-users.php">Gestion Admins</a></li>
                <li><a href="../../logout.php">Déconnexion</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1>Ajouter un Administrateur</h1>
        
        <?php if (isset($_SESSION['error'])) { echo '<p style="color: red;">' . $_SESSION['error'] . '</p>'; unset($_SESSION['error']); } ?>

        <form action="add-user.php" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            
            <label>Nom :</label>
            <input type="text" name="nom_admin" required>
            <label>Prénom :</label>
            <input type="text" name="prenom_admin" required>
            <label>Login :</label>
            <input type="text" name="login" required>
            <label>Mot de passe :</label>
            <input type="password" name="password" required>

            <input type="submit" value="Ajouter">
        </form>
    </main>

    <footer>
        <figure><img src="../../../img/logo-jo.png" alt="logo JO"></figure>
    </footer>
</body>
</html>