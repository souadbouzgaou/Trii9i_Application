<?php
// Inclure le fichier de connexion à la base de données
include "db_conn.php";

// Vérifier si l'ID de la réservation a été envoyé via POST
if(isset($_POST['reservation_id'])) {
    $reservation_id = $_POST['reservation_id'];

    // Mettre à jour l'état de la réservation dans la base de données (par exemple, changer le statut de la réservation à "terminée")
    $sql = "UPDATE Reservation SET statut = 'terminée' WHERE id_reservation = $reservation_id";

    if ($conn->query($sql) === TRUE) {
        echo "La réservation a été terminée avec succès.";
    } else {
        echo "Erreur lors de la fin de la réservation: " . $conn->error;
    }
} else {
    echo "ID de réservation non spécifié.";
}
?>
