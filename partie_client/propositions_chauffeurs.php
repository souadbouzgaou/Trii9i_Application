<?php
session_start();
include "db_conn.php";

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['id_client'])) {
    header("Location: login.php");
    exit();
}

// Récupérer l'ID de la réservation depuis la session
if (!isset($_SESSION['id_reservation'])) {
    echo "<div class='message error'>Erreur : ID de réservation non trouvé.</div>";
    exit();
}

$id_reservation = $_SESSION['id_reservation'];

// Préparer et exécuter la requête pour récupérer les propositions
$sql = "SELECT p.id_proposition, p.prix, c.prenom, v.matricule, v.type, v.marque, v.couleur
        FROM proposition p
        JOIN reservation r ON p.id_reservation = r.id_reservation
        JOIN conducteur c 
        JOIN vehicule v ON c.id_conducteur = v.id_conducteur
        WHERE p.id_reservation = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_reservation);
$stmt->execute();
$result = $stmt->get_result();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choix de Proposition</title>
    <style>
        body {
            position: relative;
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url('Trii9i22.png') no-repeat center center fixed;
            background-size: cover;
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.8); /* Superposition plus claire */
            z-index: 1;
        }

        .content {
            position: relative;
            z-index: 2;
            background: #ffffff;
            border-radius: 10px;
            padding: 20px;
            width: 80%;
            max-width: 800px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: rgb(60, 105, 155);
            color: white;
            font-weight: bold;
        }

        tr:hover {
            background-color: rgba(60, 105, 155, 0.1);
        }

        input[type="radio"] {
            transform: scale(1.5);
        }

        input[type="submit"] {
            background: rgb(60, 105, 155);
            color: white;
            padding: 15px 20px;
            font-size: 16px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            display: block;
            margin: 0 auto;
        }

        .message {
            font-size: 24px;
            border: 2px solid rgb(60, 105, 155);
            border-radius: 10px;
            padding: 20px;
            width: 80%;
            margin: 20px auto;
            text-align: center;
            background-color: rgba(255, 255, 255, 0.8); /* Fond plus clair */
        }

        .message.error {
            background-color: rgba(255, 0, 0, 0.1);
            color: red;
        }

        .message.success {
            background-color: rgba(0, 255, 0, 0.1);
            color: green;
        }
    </style>
</head>
<body>
    <div class="overlay"></div>
    <div class="content">
    <?php
    if ($result->num_rows > 0) {
        echo "<form action='choisir_proposition.php' method='post'>";
        echo "<table>
                <tr>
                    <th>Prix</th>
                    <th>Prénom du chauffeur</th>
                    <th>Matricule du véhicule</th>
                    <th>Type de véhicule</th>
                    <th>Marque</th>
                    <th>Couleur</th>
                    <th>Choisir</th>
                </tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['prix']} </td>
                    <td>{$row['prenom']}</td>
                    <td>{$row['matricule']}</td>
                    <td>{$row['type']}</td>
                    <td>{$row['marque']}</td>
                    <td>{$row['couleur']}</td>
                    <td><input type='radio' name='id_proposition' value='{$row['id_proposition']}'></td>
                </tr>";
        }
        echo "</table>";
        echo "<input type='submit' value='Choisir cette proposition'>";
        echo "</form>";
    } else {
        echo "<div class='message error'>Aucune proposition disponible pour cette réservation.</div>";
    }

    $stmt->close();
    $conn->close();
    ?>
    </div>
</body>
</html>
