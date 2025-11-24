<?php
session_start();
require '../dompdf/autoload.inc.php';
include "db_conn.php";

use Dompdf\Dompdf;

// Vérifier si l'ID de la proposition acceptée est défini dans la session
if (!isset($_SESSION['id_proposition'])) {
    echo "Aucune proposition acceptée trouvée.";
    exit();
}

$id_proposition = $_SESSION['id_proposition'];

// Récupérer les détails de la proposition et du paiement
$sql = "SELECT p.prix, pay.nomduporteur, pay.numerocarte, pay.date
        FROM proposition p
        JOIN paiment pay ON p.id_proposition = pay.id_proposition
        WHERE p.id_proposition = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_proposition);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $prix = $row['prix'];
    $nomduporteur = $row['nomduporteur'];
    $numerocarte = str_repeat('*', 12) . substr($row['numerocarte'], -4);
    $date = $row['date'];
} else {
    echo "Aucun paiement trouvé.";
    exit();
}

$stmt->close();

// Créer une nouvelle instance de Dompdf
$dompdf = new Dompdf();

// Contenu HTML du reçu de paiement
$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reçu de Paiement</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .container {
            width: 80%;
            margin: auto;
            border: 1px solid #000;
            padding: 20px;
        }
        .header, .footer {
            text-align: center;
        }
        .details {
            margin: 20px 0;
        }
        .details table {
            width: 100%;
            border-collapse: collapse;
        }
        .details th, .details td {
            border: 1px solid #000;
            padding: 10px;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Reçu de Paiement</h1>
            <p> Merci pour votre paiement</p>
        </div>
        <div class="details">
            <table>
                <tr>
                    <th>Nom du porteur</th>
                    <td>' . $nomduporteur . '</td>
                </tr>
                <tr>
                    <th>Numéro de carte</th>
                    <td>' . $numerocarte . '</td>
                </tr>
                <tr>
                    <th>Montant</th>
                    <td>' . $prix . ' DH</td>
                </tr>
                <tr>
                    <th>Date</th>
                    <td>' . date('d/m/Y H:i', strtotime($date)) . '</td>
                </tr>
            </table>
        </div>
        <div class="footer">
            <p> Merci d\'avoir utilisé notre service.</p>
        </div>
    </div>
</body>
</html>
';

// Charger le HTML dans Dompdf
$dompdf->loadHtml($html);

// (Optionnel) Configurer la taille et l'orientation du papier
$dompdf->setPaper('A4', 'portrait');

// Rendre le HTML en PDF
$dompdf->render();

// Envoyer le PDF au navigateur
$dompdf->stream('recu_paiement.pdf', array('Attachment' => 0));
?>
