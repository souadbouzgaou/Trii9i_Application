<?php
session_start();
include "db_conn.php";

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Vérifier si le prix et l'ID de la réservation sont définis
    if (isset($_POST['prix']) && isset($_POST['id_reservation'])) {
        // Récupérer le prix et l'ID de la réservation depuis le formulaire
        $prix = $_POST['prix'];
        $id_reservation = $_POST['id_reservation'];
        $statut="En attente";

        // Insertion des données dans la table proposition
        $sql = "INSERT INTO proposition (prix, statut, id_reservation) VALUES ('$prix', '$statut', '$id_reservation')";
        if (mysqli_query($conn, $sql)) {
            // Récupérer l'identifiant de la proposition ajoutée
            $id_proposition = mysqli_insert_id($conn);
            // Redirection vers une page de succès avec l'identifiant de la proposition
            header("Location: success.php?id_proposition=$id_proposition");
            exit();
        } else {
            // En cas d'erreur d'insertion, afficher un message d'erreur
            echo "Erreur lors de l'insertion des données : " . mysqli_error($conn);
        }
    } else {
        // Si le prix et l'ID de la réservation ne sont pas définis, afficher un message d'erreur
        echo "Veuillez saisir un prix et une réservation valides.";
    }
} else {
    // Si le formulaire n'a pas été soumis via POST, afficher un message d'erreur
    echo "Le formulaire n'a pas été soumis.";
}
?>
