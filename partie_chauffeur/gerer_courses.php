<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tri9ii - Gérer les Courses</title>
    <style>
        /* Réinitialisation des styles par défaut */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        /* Style de base pour le corps de la page */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
        }

        /* En-tête de la page */
        header {
            background-color: #575A86;
            color: #fff;
            padding: 20px;
            text-align: center;
        }

        /* Titre de la page */
        h1 {
            margin-bottom: 10px;
        }

        /* Section principale de la page */
        main {
            padding: 20px;
        }

        /* Pied de page de la page */
        footer {
            background-color: #575A86;
            padding: 20px;
            text-align: center;
        }

        /* Styles pour la liste des cours */
        .course-list {
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 20px;
        }

        /* Style pour les titres de section */
        h2 {
            margin-bottom: 10px;
        }

        /* Style pour les éléments de cours */
        .course-item {
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-bottom: 20px;
            padding: 20px;
            background-color: #f9f9f9;
            

        }

        /* Style pour les boutons d'action */
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            background-color: #007bff;
            color: #fff;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #2E326A;
        }

        /* Style pour les labels en gras */
        label {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <header>
        <h1>Gérer les Courses</h1>
    </header>

    <main>
        <section class="course-list">
            <h2>Liste des Courses disponibles</h2>
            <?php
            session_start();
            include "db_conn.php";

            // Vérifier si le conducteur est connecté
            if(isset($_SESSION['id_conducteur'])) {
                $id_conducteur = $_SESSION['id_conducteur'];

                // Récupérer le type de véhicule du conducteur à partir de la table vehicule
                $sql = "SELECT type FROM vehicule WHERE id_conducteur = '$id_conducteur'";
                $result = mysqli_query($conn, $sql);

                if($result) {
                    $row = mysqli_fetch_assoc($result);
                    $type_vehicule = $row['type'];

                    // Requête SQL pour récupérer les réservations correspondantes au type de véhicule du conducteur
                    $sql_reservations = "SELECT * FROM reservation WHERE type_vehicule = '$type_vehicule'";
                    $result_reservations = mysqli_query($conn, $sql_reservations);

                    if ($result_reservations->num_rows > 0) {
                        // Afficher les données de chaque réservation
                        while($row_reservation = $result_reservations->fetch_assoc()) {
                            echo "<div class='course-item'>";
                            echo "<p>Heure de départ: " . $row_reservation["date"] . "</p>";
                            echo "<p>Lieu de départ: " . $row_reservation["depart"] . "</p>";
                            echo "<p>Lieu d'arrivée: " . $row_reservation["arrivee"] . "</p>";
                            echo "<p>Nom du client: " . $row_reservation["id_client"] . "</p>";
                            
                            // Bouton pour proposer un prix
                            echo "<form action='proposer_prix.php' method='post'>";
                            echo "<input type='hidden' name='id_reservation' value='" . $row_reservation["id_reservation"] . "'>";
                            echo "<label for='prix'>Proposer un prix:</label>";
                            echo "<input type='number' name='prix' id='prix' required>";
                            echo "<button type='submit' class='btn propose-btn'>Proposer</button>";
                            echo "</form>";

                            echo "</div>";
                        }
                    } else {
                        echo "Aucune course trouvée pour le moment.";
                    }
                }
            }
            ?>
        </section>
    </main>

    <footer>
        <p>© 2024 Tri9ii. Tous droits réservés.</p>
    </footer>

    
</body>
</html>
