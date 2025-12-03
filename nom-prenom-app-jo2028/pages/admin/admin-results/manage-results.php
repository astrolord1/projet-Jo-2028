<?php
session_start();

// "Je vérifie si l'admin est connecté. C'est la base de la sécurité pour une page d'administration."
if (!isset($_SESSION['login'])) {
    header('Location: ../../../index.php');
    exit();
}

// "J'inclus la connexion à la base de données pour pouvoir lancer mes requêtes SQL."
require_once("../../../database/database.php");

try {
    // "Je prépare ma requête SQL pour récupérer la liste des résultats."
    // "J'utilise INNER JOIN pour récupérer le NOM de l'épreuve et de l'athlète au lieu de leurs ID."
    // "Cela rend le tableau lisible pour un humain."
    $query = "SELECT * FROM PARTICIPER 
              INNER JOIN ATHLETE ON PARTICIPER.id_athlete = ATHLETE.id_athlete 
              INNER JOIN EPREUVE ON PARTICIPER.id_epreuve = EPREUVE.id_epreuve 
              ORDER BY nom_epreuve, nom_athlete";
    
    // "Je prépare la requête pour éviter les injections SQL, puis je l'exécute."
    $statement = $connexion->prepare($query);
    $statement->execute();
    
    // "Je récupère toutes les lignes de la base et je les mets dans la variable $results."
    $results = $statement->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // "S'il y a un souci avec la base de données, je stocke le message d'erreur."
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
    <title>Gestion des Résultats</title>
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
        <h1>Gestion des Résultats</h1>
        <div class="action-buttons">
            <button onclick="window.location.href='add-result.php'">Ajouter un Résultat</button>
        </div>

        <?php if (isset($error)) { echo "<p style='color: red;'>$error</p>"; } ?>

        <?php if ($results): ?>
            <table>
                <tr>
                    <th>Épreuve</th>
                    <th>Athlète</th>
                    <th>Résultat</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($results as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['nom_epreuve'], ENT_QUOTES, 'UTF-8'); ?></td>
                        
                        <td><?php echo htmlspecialchars($row['nom_athlete'] . ' ' . $row['prenom_athlete'], ENT_QUOTES, 'UTF-8'); ?></td>
                        
                        <td><?php echo htmlspecialchars($row['resultat'], ENT_QUOTES, 'UTF-8'); ?></td>
                        
                        <td>
                            <button onclick="window.location.href='modify-result.php?id_athlete=<?php echo $row['id_athlete']; ?>&id_epreuve=<?php echo $row['id_epreuve']; ?>'">Modifier</button>
                            <button onclick="if(confirm('Supprimer ce résultat ?')) window.location.href='delete-result.php?id_athlete=<?php echo $row['id_athlete']; ?>&id_epreuve=<?php echo $row['id_epreuve']; ?>'">Supprimer</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>Aucun résultat trouvé.</p>
        <?php endif; ?>
    </main>
    <footer>
        <figure><img src="../../../img/logo-jo.png" alt="logo JO"></figure>
    </footer>
</body>
</html>