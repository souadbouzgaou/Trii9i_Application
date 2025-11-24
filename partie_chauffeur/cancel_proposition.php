<?php
// Inclure le fichier de connexion à la base de données
include "db_conn.php";

// Vérifier si l'identifiant de la proposition est présent dans l'URL
if(isset($_GET['id_proposition'])) {
    // Récupérer l'identifiant de la proposition à annuler
    $id_proposition = $_GET['id_proposition'];
    
    // Requête SQL pour supprimer la proposition de la base de données
    $sql_delete = "DELETE FROM proposition WHERE id_proposition = '$id_proposition'";
    
    // Exécuter la requête de suppression
    if(mysqli_query($conn, $sql_delete)) {
        // Rediriger vers la page de gestion des courses avec un message de succès
        header("Location: gerer_courses.php?cancel_success=true");
        exit();
    } else {
        echo "Erreur lors de la suppression de la proposition.";
    }
} else {
    echo "L'identifiant de la proposition n'a pas été spécifié.";
}
?>
