<?php
session_start();
include "db_conn.php";

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['id_client'])) {
    header("Location: login.php");
    exit();
}

// Vérifier si l'ID de la proposition acceptée est défini dans la session
if (!isset($_SESSION['id_proposition'])) {
    echo "Aucune proposition acceptée trouvée.";
    exit();
}

$id_proposition = $_SESSION['id_proposition'];

// Récupérer le prix de la proposition acceptée
$sql = "SELECT prix FROM proposition WHERE id_proposition = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_proposition);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $montant = $row['prix'];
} else {
    echo "Aucune proposition trouvée.";
    exit();
}

$stmt->close();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer les données du formulaire de paiement
    $mode_paiement = $_POST['mode_paiement'];
    $date = date('Y-m-d H:i:s');
    $nomduporteur = $_POST['nomduporteur'] ?? null;
    $numerocarte = $_POST['numerocarte'] ?? null;
    $cvv = $_POST['cvv'] ?? null;

    // Insertion des données dans la table paiement
    $sql = "INSERT INTO paiment (mode_paiement, montant, date, nomduporteur, numerocarte, cvv, id_proposition) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sdssssi", $mode_paiement, $montant, $date, $nomduporteur, $numerocarte, $cvv, $id_proposition);

    if (mysqli_stmt_execute($stmt)) {
        // Mise à jour du statut de la proposition à "Payée"
        $sql_update = "UPDATE proposition SET statut='Payée' WHERE id_proposition=?";
        $stmt_update = mysqli_prepare($conn, $sql_update);
        mysqli_stmt_bind_param($stmt_update, "i", $id_proposition);
        mysqli_stmt_execute($stmt_update);

        // Redirection vers la génération de PDF uniquement si le mode de paiement est par carte bancaire
        if ($mode_paiement == "Carte bancaire") {
            $_SESSION['nomduporteur'] = $nomduporteur;
            $_SESSION['numerocarte'] = $numerocarte;
            header("Location: genpdf.php");
        } else {
            header("Location: fin.php");
        }
        exit();
    } else {
        echo "Erreur lors de l'enregistrement du paiement : " . mysqli_error($conn);
    }

    // Fermer la connexion à la base de données
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>

