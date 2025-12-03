<?php
session_start();

// "Je vérifie que l'admin est connecté."
if (!isset($_SESSION['login'])) {
    header('Location: ../../../index.php');
    exit();
}

require_once("../../../database/database.php");

try {
    // "Je récupère la liste de tous les pays enregistrés, triés par ordre alphabétique."
    $query = "SELECT * FROM PAYS ORDER BY nom_pays";
    $statement = $connexion->prepare($query);
    $statement->execute();
    $countries = $statement->fetchAll(PDO::FETCH_ASSOC);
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
    <title>Gestion des Pays</title>
</head>
<body>
    <header>
        <nav>
            <ul class="menu">
                <li><a href="../admin.php">Accueil Administration</a></li>
                <li><a href="../admin-users/manage-users.php">Gestion Utilisateurs</a></li>
                <li><a href="../admin-sports/manage-sports.php">Gestion Sports</a></li>
                <li><a href="../admin-places/manage-places.php">Gestion Lieux</a></li>
                <li><a href="manage-countries.php">Gestion Pays</a></li>
                <li><a href="../admin-events/manage-events.php">Gestion Calendrier</a></li>
                <li><a href="../admin-athletes/manage-athletes.php">Gestion Athlètes</a></li>
                <li><a href="../admin-results/manage-results.php">Gestion Résultats</a></li>
                <li><a href="../../logout.php">Déconnexion</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1>Gestion des Pays</h1>
        <div class="action-buttons">
            <button onclick="window.location.href='add-country.php'">Ajouter un Pays</button>
        </div>

        <?php if (isset($error)) { echo "<p style='color: red;'>$error</p>"; } ?>

        <?php if ($countries): ?>
            <table>
                <tr>
                    <th>Nom du Pays</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($countries as $country): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($country['nom_pays'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>
                            <button onclick="window.location.href='modify-country.php?id_pays=<?php echo $country['id_pays']; ?>'">Modifier</button>
                            <button onclick="if(confirm('Supprimer ce pays ?')) window.location.href='delete-country.php?id_pays=<?php echo $country['id_pays']; ?>'">Supprimer</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>Aucun pays trouvé.</p>
        <?php endif; ?>
    </main>
    <footer>
        <figure><img src="../../../img/logo-jo.png" alt="logo JO"></figure>
    </footer>
</body>
</html>