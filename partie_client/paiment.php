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
?>

<!DOCTYPE html>
<html>
<head>
    <title>Paiement</title>
    <style>
    body {
    font-family: Arial, sans-serif;
    display: flex;
    justify-content: center; /* Centre horizontalement */
    align-items: center; /* Centre verticalement */
    height: 100vh; /* 100% de la hauteur de la fenêtre */
    margin: 0;
    background-image: url('Trii9i33.png'); /* Chemin vers votre image */
    background-size: cover; /* Ajuste la taille de l'image pour couvrir toute la fenêtre */
    background-position: center; /* Centre l'image horizontalement et verticalement */
}


form {
    border: 5px solid #63718E; /* couleur de la bordure noire */
    padding: 30px; /* espace à l'intérieur de la bordure */
    
    border-radius: 30px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Ombre légère */
}

h2 {
    text-align: center;
    color: #333; /* Couleur de texte */
}

label {

    display: block;
    margin-bottom: 6px;
    color: black; /* Couleur de texte */
    font-weight: bold;

}

input[type="text"],
input[type="number"],
select {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc; /* Bordure grise */
    border-radius: 5px;
    box-sizing: border-box;

}

input[type="submit"] {
    width: 100%;
    padding: 20px;
    background-color: #575A86; /* Couleur de fond */
    color: white; /* Couleur de texte */
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

input[type="submit"]:hover {
    background-color: #DB2238; /* Couleur de fond au survol */
}

#carte_bancaire {
    display: none;
}

</style>

</head>
<body>

<form method="post" action="process_payment.php">
    <label for="mode_paiement">Mode de paiement :</label>
    <select name="mode_paiement" id="mode_paiement">
        <option value="Carte bancaire">Carte bancaire</option>
        <option value="Sur place">Sur place</option>
    </select>
    <br><br>

    <label for="montant">Montant :</label>
    <input type="number" name="montant" id="montant" value="<?php echo $montant; ?>" readonly>
    <br><br>

    <div id="carte_bancaire" style="display: none;">
        <label for="nomduporteur">Nom du porteur :</label>
        <input type="text" name="nomduporteur" id="nomduporteur">
        <br><br>

        <label for="numerocarte">Numéro de carte :</label>
        <input type="text" name="numerocarte" id="numerocarte">
        <br><br>

        <label for="cvv">CVV :</label>
        <input type="text" name="cvv" id="cvv">
        <br><br>
    </div>

    <input type="submit" value="Payer">
</form>

</body>
</html>

<script>
    // Afficher ou masquer les champs de la carte bancaire en fonction du mode de paiement sélectionné
    document.getElementById('mode_paiement').addEventListener('change', function () {
        var mode = this.value;
        var carteBancaireDiv = document.getElementById('carte_bancaire');
        if (mode === 'Carte bancaire') {
            carteBancaireDiv.style.display = 'block';
        } else {
            carteBancaireDiv.style.display = 'none';
        }
    });
</script>
