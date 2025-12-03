<?php
session_start();

// "Je vérifie si l'utilisateur est connecté. Si la variable 'login' n'existe pas, c'est qu'il n'est pas connecté."
if (!isset($_SESSION['login'])) {
    // "Je le redirige vers la page d'accueil pour qu'il se connecte."
    header('Location: ../../../index.php');
    exit();
}

// "J'inclus le fichier de connexion à la base de données pour pouvoir faire des requêtes SQL."
require_once("../../../database/database.php");

try {
    // "Je prépare ma requête SQL pour récupérer tous les athlètes."
    // "J'utilise INNER JOIN pour relier la table ATHLETE à la table PAYS (pour avoir le nom du pays)."
    // "J'utilise aussi INNER JOIN pour relier à la table GENRE (pour avoir 'Homme' ou 'Femme')."
    // "Je trie la liste par nom puis prénom pour que ce soit plus clair."
    $query = "SELECT * FROM ATHLETE 
              INNER JOIN PAYS ON ATHLETE.id_pays = PAYS.id_pays 
              INNER JOIN GENRE ON ATHLETE.id_genre = GENRE.id_genre 
              ORDER BY nom_athlete, prenom_athlete";
    
    // "Je prépare la requête (sécurité) et je l'exécute."
    $statement = $connexion->prepare($query);
    $statement->execute();
    
    // "Je récupère toutes les lignes de résultat dans un tableau associatif."
    $athletes = $statement->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // "S'il y a une erreur avec la base de données, je stocke le message pour l'afficher plus bas."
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
    <title>Gestion des Athlètes</title>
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
        <h1>Gestion des Athlètes</h1>
        <div class="action-buttons">
            <button onclick="window.location.href='add-athlete.php'">Ajouter un Athlète</button>
        </div>

        <?php if (isset($error)) { echo "<p style='color: red;'>$error</p>"; } ?>

        <?php if ($athletes): ?>
            <table>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Pays</th>
                    <th>Genre</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($athletes as $athlete): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($athlete['nom_athlete'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($athlete['prenom_athlete'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($athlete['nom_pays'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($athlete['nom_genre'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>
                            <button onclick="window.location.href='modify-athlete.php?id_athlete=<?php echo $athlete['id_athlete']; ?>'">Modifier</button>
                            <button onclick="if(confirm('Supprimer cet athlète ?')) window.location.href='delete-athlete.php?id_athlete=<?php echo $athlete['id_athlete']; ?>'">Supprimer</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>Aucun athlète trouvé.</p>
        <?php endif; ?>
    </main>
    <footer>
        <figure><img src="../../../img/logo-jo.png" alt="logo JO"></figure>
    </footer>
</body>
</html>