<?php
session_start();
include "db_conn.php";

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer les données du formulaire
    $depart = $_POST['depart'];
    $arrivee = $_POST['arrivee'];
    $date = $_POST['date'];
    $type = $_POST['type'];
    $id_client = $_SESSION['id_client'];



    // Requête SQL pour insérer les données dans la table "reservation"
    $sql = "INSERT INTO reservation (depart, arrivee, date, type_vehicule, id_client) 
            VALUES ('$depart', '$arrivee', '$date', '$type', '$id_client')";

    // Exécution de la requête
    if (mysqli_query($conn, $sql)) {

        // Récupérer l'ID de la réservation insérée
        $id_reservation = mysqli_insert_id($conn);
        // Stocker l'ID de la réservation dans la session PHP
        $_SESSION['id_reservation'] = $id_reservation;
        // Rediriger vers la page des propositions de chauffeurs
        header("Location: propositions_chauffeurs.php");
        exit();

        //echo "La réservation a été effectuée avec succès.";
    } else {
        echo "Erreur lors de la réservation : " . mysqli_error($conn);
    }

    // Fermer la connexion à la base de données
    mysqli_close($conn);
}
?>