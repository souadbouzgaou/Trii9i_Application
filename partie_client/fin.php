<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Paiement</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('votre_image.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            padding: 0;
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('Tri9i2.png'); /* Chemin vers votre image de voiture */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: 1;

        }

        .container {
            position: relative;
            z-index: 2;
            max-width: 600px;
            background: rgba(255, 255, 255, 0.8);
            padding: 40px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .success-message {
            font-size: 24px;
            color: green;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin-top: 20px;
            background-color: #3c699b;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: #2e5077;
        }
    </style>
</head>
<body>
    <div class="overlay"></div>
    <div class="container">
    <div class="success-message">Paiement effectué avec succès.</div>
    
            <a href="dashboard_client.php" class="btn">Je suis à ma destination</a>
    </div>
</body>
</html>
