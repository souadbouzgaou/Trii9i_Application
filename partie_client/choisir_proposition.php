<?php
session_start();
include "db_conn.php";

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['id_client'])) {
    header("Location: login.php");
    exit();
}

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Vérifier si l'ID de la proposition est défini
    if (isset($_POST['id_proposition'])) {
        $id_proposition = $_POST['id_proposition'];
        $id_reservation = $_SESSION['id_reservation'];

        // Mettre à jour le statut de la proposition choisie à "Acceptée"
        $sql_accept = "UPDATE proposition SET statut = 'Acceptée' WHERE id_proposition = ?";
        $stmt_accept = $conn->prepare($sql_accept);
        $stmt_accept->bind_param("i", $id_proposition);
        $stmt_accept->execute();
        $stmt_accept->close();

        // Mettre à jour le statut des autres propositions pour cette réservation à "Refusée"
        $sql_refuse = "UPDATE proposition SET statut = 'Refusée' WHERE id_reservation = ? AND id_proposition != ?";
        $stmt_refuse = $conn->prepare($sql_refuse);
        $stmt_refuse->bind_param("ii", $id_reservation, $id_proposition);
        $stmt_refuse->execute();
        $stmt_refuse->close();

        // Définir la session pour l'ID de la proposition acceptée
        $_SESSION['id_proposition'] = $id_proposition;

        echo "Vous avez choisi cette proposition.";
        // Redirection vers une page de confirmation
        header("Location: confirmation.php");
        exit();
    } else {
        echo "Aucune proposition sélectionnée.";
    }
} else {
    echo "Le formulaire n'a pas été soumis.";
}

$conn->close();
?>
