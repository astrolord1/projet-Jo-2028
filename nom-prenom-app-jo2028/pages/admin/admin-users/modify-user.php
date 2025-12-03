<?php
session_start();
require_once("../../../database/database.php");

// 1. SÉCURITÉ : Vérification de connexion
if (!isset($_SESSION['login'])) {
    header('Location: ../../../index.php');
    exit();
}

$id_admin = filter_input(INPUT_GET, 'id_admin', FILTER_VALIDATE_INT);

// 2. TRAITEMENT DU FORMULAIRE DE MISE A JOUR (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_admin = filter_input(INPUT_POST, 'id_admin', FILTER_VALIDATE_INT);
    $nom = filter_input(INPUT_POST, 'nom_admin', FILTER_SANITIZE_SPECIAL_CHARS);
    $prenom = filter_input(INPUT_POST, 'prenom_admin', FILTER_SANITIZE_SPECIAL_CHARS);
    $login = filter_input(INPUT_POST, 'login', FILTER_SANITIZE_SPECIAL_CHARS);
    $password = $_POST['password'];

    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $_SESSION['error'] = "Token invalide.";
    } else {
        try {
            // "Vérification Anti-Doublon "
            $check = $connexion->prepare("SELECT id_admin FROM ADMINISTRATEUR WHERE login = :login AND id_admin != :id");
            $check->execute([':login' => $login, ':id' => $id_admin]);

            if ($check->rowCount() > 0) {
                $_SESSION['error'] = "Ce login est déjà utilisé.";
            } else {
                // "Mise à jour : avec ou sans changement de mot de passe."
                if (!empty($password)) {
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $query = "UPDATE ADMINISTRATEUR SET nom_admin = :nom, prenom_admin = :prenom, login = :login, password = :pwd WHERE id_admin = :id";
                    $params = [':nom' => $nom, ':prenom' => $prenom, ':login' => $login, ':pwd' => $hashedPassword, ':id' => $id_admin];
                } else {
                    $query = "UPDATE ADMINISTRATEUR SET nom_admin = :nom, prenom_admin = :prenom, login = :login WHERE id_admin = :id";
                    $params = [':nom' => $nom, ':prenom' => $prenom, ':login' => $login, ':id' => $id_admin];
                }

                $stmt = $connexion->prepare($query);
                $stmt->execute($params);
                $_SESSION['success'] = "Modification réussie.";
                header("Location: manage-users.php");
                exit();
            }
        } catch (PDOException $e) {
            $_SESSION['error'] = "Erreur : " . $e->getMessage();
        }
    }
}

// 3. RÉCUPÉRATION DES DONNÉES ACTUELLES 
try {
    $stmt = $connexion->prepare("SELECT * FROM ADMINISTRATEUR WHERE id_admin = :id");
    $stmt->execute([':id' => $id_admin]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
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
    <title>Modifier un Administrateur</title>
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
        <h1>Modifier un Administrateur</h1>
        
        <?php if (isset($_SESSION['error'])) { echo '<p style="color: red;">' . $_SESSION['error'] . '</p>'; unset($_SESSION['error']); } ?>

        <form action="modify-user.php" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <input type="hidden" name="id_admin" value="<?php echo $admin['id_admin']; ?>">

            <label>Nom :</label>
            <input type="text" name="nom_admin" value="<?php echo htmlspecialchars($admin['nom_admin']); ?>" required>
            <label>Prénom :</label>
            <input type="text" name="prenom_admin" value="<?php echo htmlspecialchars($admin['prenom_admin']); ?>" required>
            <label>Login :</label>
            <input type="text" name="login" value="<?php echo htmlspecialchars($admin['login']); ?>" required>
            <label>Mot de passe (laisser vide pour ne pas changer) :</label>
            <input type="password" name="password">

            <input type="submit" value="Modifier">
        </form>
    </main>

    <footer>
        <figure><img src="../../../img/logo-jo.png" alt="logo JO"></figure>
    </footer>
</body>
</html>