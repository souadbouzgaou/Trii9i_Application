<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Confirmation</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            height: 100vh;
            background: url('Trii9i22.png') no-repeat center center fixed;
            background-size: cover;
            body 
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;


        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.7); /* Overlay semi-transparent */
            z-index: 1;
        }

        .content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: #ffffff; /* Text color */
            padding: 20px;
            border: 20px solid #3D5687; /* Border with white semi-transparent color */
            border-radius: 20px; /* Border radius to make it rounded */
        }

        h1 {
            color: #1B1D21;
            font-size: 36px;
            margin-bottom: 20px;
        }

        p {
            color: #313540;
            font-size: 24px;
            margin-bottom: 20px;
        }

        a {
            display: inline-block;
            background: #337ab7; /* Button background color */
            color: #ffffff; /* Button text color */
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 18px;
        }

        a:hover {
            background: #23527c; /* Button background color on hover */
        }

        .container {
    position: relative;
    width: 80%;
    max-width: 600px; /* Largeur maximale du contenu */
    margin: 0 auto; /* Centre le contenu horizontalement */
    padding: 20px; /* Ajoute un espace intérieur */
    background-color: rgba(255, 255, 255, 0.8); /* Couleur de fond de la boîte avec une transparence */
    border-radius: 10px; /* Arrondir les coins de la boîte */
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Ajoute une légère ombre */
    display: flex; /* Utilise flexbox */
    flex-direction: column; /* Arrange les éléments en colonne */
    justify-content: center; /* Centre verticalement */
    align-items: center; /* Centre horizontalement */
}


    </style>
</head>
<body>
<div class="container">

    <div class="overlay"></div>
    <div class="content">
        <h1>Confirmation</h1>
        <p>Votre choix a été accepté avec succès.</p>
        <a href="paiment.php">Passer au paiement</a>
    </div>
</div>
</body>
</html>

