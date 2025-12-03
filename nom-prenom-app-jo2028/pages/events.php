<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/normalize.css">
    <link rel="stylesheet" href="../css/styles-computer.css">
    <link rel="stylesheet" href="../css/styles-responsive.css">
    <link rel="shortcut icon" href="../img/favicon.ico" type="image/x-icon">
    <title>Calendrier des épreuves - Jeux Olympiques - Los Angeles 2028</title>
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
        <h1>Calendrier des épreuves</h1>

        <?php
        // Inclusion du fichier de connexion à la base de données (PDO)
        require_once("../database/database.php");

        try {
            // d'infos 3 tables
            // - EPREUVE : pour la date et l'heure
            // - SPORT : pour afficher le nom du sport
            // - LIEU : pour afficher le nom et la ville du lieu
            // On trie les résultats par date puis par heure est  pour que ce soit chronologique.
            $query = "SELECT * FROM EPREUVE 
                      INNER JOIN SPORT ON EPREUVE.id_sport = SPORT.id_sport 
                      INNER JOIN LIEU ON EPREUVE.id_lieu = LIEU.id_lieu 
                      ORDER BY date_epreuve, heure_epreuve";
            
            // Préparation de la requête (sécurité )
            $statement = $connexion->prepare($query);
            // Exécution  requête
            $statement->execute();

            // On vérifie s'il y a au moins une épreuve trouvée (rowCount > 0)
            if ($statement->rowCount() > 0) {
                // Création du tableau HTML pour l'affichage
                echo "<table>";
                echo "<tr>
                        <th>Sport</th>
                        <th>Épreuve</th>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Lieu</th>
                      </tr>";

                // Boucle pour lire chaque ligne de résultat une par une
                // FETCH_ASSOC renvoie les données sous forme de tableau associatif (clé => valeur)
                while ($row = $statement->fetch(PDO::FETCH_ASSOC)) {
                    
                    // Traitement de la date : on la convertit du format anglais (AAAA-MM-JJ) vers français (JJ/MM/AAAA)
                    $date = date("d/m/Y", strtotime($row['date_epreuve']));
                    
                    // Traitement de l'heure : on ne garde que les heures et minutes (H:i), on enlève les secondes
                    $heure = date("H:i", strtotime($row['heure_epreuve']));
                    
                    echo "<tr>";
                    // htmlspecialchars :pour la sécurité faille XSS
                    // Cela empêche l'exécution de code malveillant si un nom contient des balises HTML ou JS.
                    // On affiche le nom du sport, le nom de l'épreuve, la date formatée, l'heure formatée et le lieu.
                    echo "<td>" . htmlspecialchars($row['nom_sport'], ENT_QUOTES, 'UTF-8') . "</td>";
                    echo "<td>" . htmlspecialchars($row['nom_epreuve'], ENT_QUOTES, 'UTF-8') . "</td>";
                    echo "<td>" . $date . "</td>";
                    echo "<td>" . $heure . "</td>";
                    echo "<td>" . htmlspecialchars($row['nom_lieu'], ENT_QUOTES, 'UTF-8') . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                // Message affiché si la requête ne renvoie rien
                echo "<p>Aucune épreuve trouvée.</p>";
            }
        } catch (PDOException $e) {
            // Gestion des erreurs : si la connexion ou la requête plante, on affiche le message d'erreur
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