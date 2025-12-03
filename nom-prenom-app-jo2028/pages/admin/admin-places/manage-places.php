<?php
session_start();

// 1. SÉCURITÉ
// "Je vérifie que l'administrateur est connecté."
if (!isset($_SESSION['login'])) {
    header('Location: ../../../index.php');
    exit();
}

require_once("../../../database/database.php");

// 2. RECUPERATION DES DONNEES
try {
    // "Je récupère tous les lieux, triés par nom pour l'affichage."
    $query = "SELECT * FROM LIEU ORDER BY nom_lieu";
    $statement = $connexion->prepare($query);
    $statement->execute();
    $lieux = $statement->fetchAll(PDO::FETCH_ASSOC);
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
    <title>Gestion des Lieux</title>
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
        <h1>Gestion des Lieux</h1>
        <div class="action-buttons">
            <button onclick="window.location.href='add-place.php'">Ajouter un Lieu</button>
        </div>

        <?php if (isset($error)) { echo "<p style='color: red;'>$error</p>"; } ?>

        <?php if ($lieux): ?>
            <table>
                <tr>
                    <th>Lieu</th>
                    <th>Adresse</th>
                    <th>Code Postal</th>
                    <th>Ville</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($lieux as $lieu): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($lieu['nom_lieu'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($lieu['adresse_lieu'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($lieu['cp_lieu'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($lieu['ville_lieu'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>
                            <button onclick="window.location.href='modify-place.php?id_lieu=<?php echo $lieu['id_lieu']; ?>'">Modifier</button>
                            <button onclick="if(confirm('Supprimer ce lieu ?')) window.location.href='delete-place.php?id_lieu=<?php echo $lieu['id_lieu']; ?>'">Supprimer</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>Aucun lieu trouvé.</p>
        <?php endif; ?>
    </main>
    <footer>
        <figure><img src="../../../img/logo-jo.png" alt="logo JO"></figure>
    </footer>
</body>
</html>