<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statut de la proposition</title>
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
            padding: 20px;
            background-image: url('Trii9i22.png'); /* Chemin vers votre image de voiture */
            background-size: cover; /* Ajuste la taille de l'image pour couvrir toute la fenêtre */
            background-position: center 30%; /* Déplacer l'image vers le bas */
    /* Autres styles */ 
        }

        /* Style pour le titre de section */
        h2 {
            margin-bottom: 20px;
        }

        /* Style pour les messages */
        p {
            margin-bottom: 10px;
        }

        /* Style pour les liens */
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
<?php
session_start();
include "db_conn.php";

// Vérifier si le conducteur est connecté
if (!isset($_SESSION['id_conducteur'])) {
    header("Location: login.php");
    exit();
}

// Vérifier si l'ID de la proposition est fourni
if (isset($_GET['id_proposition'])) {
    $id_proposition = $_GET['id_proposition'];

    // Récupérer la proposition de la base de données
    $sql_proposition = "SELECT statut FROM proposition WHERE id_proposition = '$id_proposition'";
    $result_proposition = mysqli_query($conn, $sql_proposition);

    if ($result_proposition && $result_proposition->num_rows > 0) {
        $row_proposition = $result_proposition->fetch_assoc();
        $statut = $row_proposition['statut'];

        echo "<h2>Statut de la proposition</h2>";

        if ($statut == 'En attente') {
            echo "<p>Votre proposition est en attente. Vous pouvez l'annuler si vous le souhaitez.</p>";
            echo "<a href='cancel_proposition.php?id_proposition=" . $id_proposition . "' class='btn'>Annuler la proposition</a>";
        } elseif ($statut == 'Refusée') {
            echo "<p>Votre proposition a été refusée. Retour à la liste des réservations pour choisir une autre course.</p>";
            echo "<a href='gerer_courses.php' class='btn'>Retour à la liste des réservations</a>";
        } elseif ($statut == 'Acceptée') {
            echo "<p>Votre proposition a été acceptée. En attente du paiement.</p>"; } 
         elseif ($statut == 'Payée') {
            echo "<p>Le paiement a été effectué. Vous pouvez commencer la course.</p>";
            echo "<a href='start_course.php?id_proposition=" . $id_proposition . "' class='btn'>Commencer la course</a>";
        }
    } else {
        echo "Aucune proposition trouvée.";
    }
} else {
    echo "Aucune proposition spécifiée.";
}
?>
</body>
</html>
