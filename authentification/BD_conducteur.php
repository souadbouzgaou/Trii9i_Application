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

$sql_check = "SELECT * FROM CONDUCTEUR WHERE id_conducteur = '$cin'";
$result_check = $conn->query($sql_check);

if ($result_check->num_rows > 0) {
    echo "Vous avez déjà un compte.";
    exit;
}







$sql_insert = "INSERT INTO CONDUCTEUR (id_conducteur, nom, prenom, email, numero_de_telephone, password) VALUES ('$cin', '$nom', '$prenom', '$email', '$telephone', '$hashed_password')";

if ($conn->query($sql_insert) === TRUE) {
    echo "Inscription réussie !";
} else {
    echo "Erreur : " . $sql_insert . "<br>" . $conn->error;
}

$conn->close();

header("Location: vehicule.php");
exit;
?>
