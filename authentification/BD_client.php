<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "indrive";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$email = $_POST['email'];
$telephone = $_POST['telephone'];
$cin = $_POST['cin'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];


if($password != $confirm_password) {
    die("Les mots de passe ne correspondent pas");
}


$sql_check = "SELECT * FROM CLIENT WHERE id_client = '$cin'";
$result_check = $conn->query($sql_check);

if ($result_check->num_rows > 0) {
    echo "Vous avez déjà un compte.";
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match("/@gmail\.com$/i", $email)) {
    die("Veuillez saisir une adresse Gmail valide."); 
}

if (!preg_match("/^(06|07)[0-9]{8}$/", $telephone)) {
    die("Veuillez saisir un numéro de téléphone valide commençant par 06 ou 07.");
}




$sql = "INSERT INTO CLIENT (id_client, nom, prenom, email, numero_de_telephone, password) VALUES ('$cin', '$nom', '$prenom', '$email', '$telephone', '$password')";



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
