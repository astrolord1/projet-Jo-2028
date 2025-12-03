<?php
session_start();

// 1. SÉCURITÉ : Vérification de connexion
if (!isset($_SESSION['login'])) {
    header('Location: ../../../index.php');
    exit();
}

require_once("../../../database/database.php");

// 2. SÉCURITÉ : Génération du Token CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// 3. RECUPERATION DES DONNÉES
// "requête pour récupérer les admins"
try {
    $query = "SELECT id_admin, nom_admin, prenom_admin, login FROM ADMINISTRATEUR ORDER BY nom_admin";
    $statement = $connexion->prepare($query);
    $statement->execute();
    $admins = $statement->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Erreur : " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../../../css/normalize.css">
    <link rel="stylesheet" href="../../../css/styles-computer.css">
    <link rel="stylesheet" href="../../../css/styles-responsive.css">
    <title>Gestion des Administrateurs</title>
</head>
<body>
    <header>
<nav>
    <ul class="menu">
        <li><a href="../admin.php">Accueil Administration</a></li>
        
        <li><a href="../admin-users/manage-users.php">Gestion Utilisateurs</a></li>
        <li><a href="../admin-sports/manage-sports.php">Gestion Sports</a></li>
        <li><a href="../admin-places/manage-places.php">Gestion Lieux</a></li>
        <li><a href="../admin-countries/manage-countries.php">Gestion Pays</a></li>
        <li><a href="../admin-events/manage-events.php">Gestion Calendrier</a></li>
        <li><a href="../admin-athletes/manage-athletes.php">Gestion Athlètes</a></li>
        <li><a href="../admin-results/manage-results.php">Gestion Résultats</a></li>
        
        <li><a href="../../logout.php">Déconnexion</a></li>
    </ul>
</nav>
    </header>

    <main>
        <h1>Gestion des Administrateurs</h1>
        <div class="action-buttons">
            <button onclick="window.location.href='add-user.php'">Ajouter un Administrateur</button>
        </div>
        
        <?php if (isset($error)) { echo "<p style='color: red;'>$error</p>"; } ?>

        <?php if ($admins): ?>
            <table>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Login</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($admins as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['nom_admin'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($row['prenom_admin'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($row['login'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>
                            <button onclick="window.location.href='modify-user.php?id_admin=<?php echo $row['id_admin']; ?>'">Modifier</button>
                            <button onclick="if(confirm('Supprimer cet admin ?')) window.location.href='delete-user.php?id_admin=<?php echo $row['id_admin']; ?>'">Supprimer</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>Aucun administrateur trouvé.</p>
        <?php endif; ?>
    </main>
    
    <footer>
        <figure><img src="../../../img/logo-jo.png" alt="logo JO"></figure>
    </footer>
</body>
</html>