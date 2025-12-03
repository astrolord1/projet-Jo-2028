<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/normalize.css">
    <link rel="stylesheet" href="../css/styles-computer.css">
    <link rel="stylesheet" href="../css/styles-responsive.css">
    <link rel="shortcut icon" href="../img/favicon.ico" type="image/x-icon">
    <title>Résultats - Jeux Olympiques - Los Angeles 2028</title>
</head>

<body>
    <header>
        <nav>
            <ul class="menu">
                <li><a href="../index.php">Accueil</a></li>
                <li><a href="sports.php">Sports</a></li>
                <li><a href="events.php">Calendrier des épreuves</a></li>
                <li><a href="results.php">Résultats</a></li>
                <li><a href="login.php">Accès administrateur</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <h1>Liste des Résultats</h1>

<?php
require_once("../database/database.php");

try {
    // Requête SQL pour récupérer les noms au lieu des ID
    $query = "SELECT nom_athlete, prenom_athlete, nom_epreuve, resultat 
              FROM PARTICIPER 
              INNER JOIN ATHLETE ON PARTICIPER.id_athlete = ATHLETE.id_athlete 
              INNER JOIN EPREUVE ON PARTICIPER.id_epreuve = EPREUVE.id_epreuve 
              ORDER BY nom_epreuve";

    // Préparation et exécution de la requête (Sécurité anti-injection SQL)
    $statement = $connexion->prepare($query);
    $statement->execute();

    // Vérification s'il y a des résultats
    if ($statement->rowCount() > 0) {
        echo "<table>";
        echo "<tr><th>Épreuve</th><th>Athlète</th><th>Résultat</th></tr>";

        // Boucle pour afficher chaque ligne
        while ($row = $statement->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            // Protection XSS avec htmlspecialchars() sur toutes les sorties
            echo "<td>" . htmlspecialchars($row['nom_epreuve'], ENT_QUOTES, 'UTF-8') . "</td>";
            echo "<td>" . htmlspecialchars($row['prenom_athlete'] . " " . $row['nom_athlete'], ENT_QUOTES, 'UTF-8') . "</td>";
            echo "<td>" . htmlspecialchars($row['resultat'], ENT_QUOTES, 'UTF-8') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Aucun résultat.</p>";
    }
} catch (PDOException $e) {
    // Gestion des erreurs de connexion
    echo "<p style='color: red;'>Erreur : " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>
        
        <p class="paragraph-link">
            <a class="link-home" href="../index.php">Retour Accueil</a>
        </p>

    </main>
    <footer>
        <figure>
            <img src="../img/logo-jo.png" alt="logo Jeux Olympiques - Los Angeles 2028">
        </figure>
    </footer>
</body>
</html>