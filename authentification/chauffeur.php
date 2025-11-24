<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Chauffeur</title>
    <style>
        /* Global Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: beige;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* Container for the content */
        .content-container {
            text-align: center;
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        /* Header */
        h1 {
            color: rgb(60, 105, 155); /* Same blue color used in the dashboard */
            margin-bottom: 20px;
        }

        /* Paragraph */
        p {
            color: black;
            font-size: 16px;
            margin-bottom: 20px;
        }

        /* Styling for links */
        a {
            display: inline-block;
            background-color: rgb(60, 105, 155); /* Same blue color used in the dashboard */
            color: white;
            padding: 15px 25px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 18px;
            margin-right: 10px;
            transition: background-color 0.3s ease;
        }

        a:hover {
            background-color: rgb(50, 90, 140); /* Slightly darker blue for hover effect */
        }
    </style>
</head>
<body>
    <div class="content-container">
        <h1>Bienvenue, Chauffeur</h1>
        <p>Votre confiance nous honore. Merci de faire partie de notre communauté.</p>
        <a href="chauffeur_login.php">Connexion</a>
        <a href="chauffeur_signup.php">Inscription</a>
    </div>
</body>
</html>
