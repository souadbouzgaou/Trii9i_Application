<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "indrive";

$matricule = $_POST['matricule'];
$type = $_POST['type'];
$marque = $_POST['marque'];
$couleur = $_POST['couleur'];
$assurance = $_POST['assurance'];

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "INSERT INTO VEHICULE (matricule, type, marque, couleur, assurance) VALUES ('$matricule', '$type', '$marque', '$couleur', '$assurance')";

$success = false;
if ($conn->query($sql) === TRUE) {
    $success = true;
    $message = "Informations enregistrées avec succès !";
} else {
    $message = "Vous avez déja un compte.";
}


$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat de l'enregistrement du véhicule</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .message-container {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border: 2px solid #3c699b;
            text-align: center;
        }

        .message-container h2 {
            color: #3c699b;
            margin-bottom: 20px;
        }

        .message-container p {
            margin-bottom: 20px;
            font-weight: bold;
        }

        .message-container .btn {
            background-color: #3c699b;
            color: white;
            padding: 15px 25px;
            border: none;
            border-radius: 20px;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            text-decoration: none;
        }

        .message-container .btn:hover {
            background-color: #2e5077;
        }
    </style>
</head>
<body>
    <div class="message-container">
        <h2><?php echo $success;  ?></h2>
        <p><?php echo $message; ?></p>
        <a href="client_login.php" class="btn">Se connecter</a>
    </div>
</body>
</html>