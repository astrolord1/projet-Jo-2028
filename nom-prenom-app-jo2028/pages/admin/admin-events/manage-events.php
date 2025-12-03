<?php
session_start();

// 1. SÉCURITÉ : Vérification de connexion
// "Je vérifie d'abord si l'utilisateur est connecté. Si non, je le renvoie à l'accueil."
if (!isset($_SESSION['login'])) {
    header('Location: ../../../index.php');
    exit();
}

// "J'inclus la connexion à la base de données pour pouvoir lancer mes requêtes."
require_once("../../../database/database.php");

// 2. RECUPERATION DES DONNEES
try {
    // "C'est ici que je récupère la liste des épreuves."
    // "J'utilise INNER JOIN pour faire le lien entre les tables."
    // "Au lieu d'afficher 'Sport n°1', je veux afficher 'Athlétisme'. Donc je joins la table SPORT."
    // "Au lieu d'afficher 'Lieu n°3', je veux 'Stade de France'. Donc je joins la table LIEU."
    $query = "SELECT * FROM EPREUVE 
              INNER JOIN SPORT ON EPREUVE.id_sport = SPORT.id_sport 
              INNER JOIN LIEU ON EPREUVE.id_lieu = LIEU.id_lieu 
              ORDER BY date_epreuve, heure_epreuve";
    
    // "Je prépare et j'exécute la requête SQL."
    $statement = $connexion->prepare($query);
    $statement->execute();
    
    // "Je stocke tous les résultats dans la variable $events pour les afficher plus bas."
    $events = $statement->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // "Si la base de données plante, je capture l'erreur pour l'afficher."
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
    <title>Gestion du Calendrier</title>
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
        <h1>Gestion du Calendrier</h1>
        <div class="action-buttons">
            <button onclick="window.location.href='add-event.php'">Ajouter une Épreuve</button>
        </div>

        <?php if (isset($error)) { echo "<p style='color: red;'>$error</p>"; } ?>

        <?php if ($events): ?>
            <table>
                <tr>
                    <th>Epreuve</th>
                    <th>Sport</th>
                    <th>Lieu</th>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($events as $event): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($event['nom_epreuve'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($event['nom_sport'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($event['nom_lieu'], ENT_QUOTES, 'UTF-8'); ?></td>
                        
                        <td><?php echo date("d/m/Y", strtotime($event['date_epreuve'])); ?></td>
                        <td><?php echo date("H:i", strtotime($event['heure_epreuve'])); ?></td>
                        
                        <td>
                            <button onclick="window.location.href='modify-event.php?id_epreuve=<?php echo $event['id_epreuve']; ?>'">Modifier</button>
                            <button onclick="if(confirm('Supprimer cette épreuve ?')) window.location.href='delete-event.php?id_epreuve=<?php echo $event['id_epreuve']; ?>'">Supprimer</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>Aucune épreuve trouvée.</p>
        <?php endif; ?>
    </main>
    <footer>
        <figure><img src="../../../img/logo-jo.png" alt="logo JO"></figure>
    </footer>
</body>
</html>