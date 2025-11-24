<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Chauffeur ou client</title>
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

        /* Container for the form */
        .auth-container {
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

        /* Styling for links */
        .auth-links {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .auth-btn {
            display: inline-block;
            background-color: rgb(60, 105, 155); /* Same blue color used in the dashboard */
            color: white;
            padding: 15px 25px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 18px;
            transition: background-color 0.3s ease;
        }

        .auth-btn:hover {
            background-color: rgb(50, 90, 140); /* Slightly darker blue for hover effect */
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <h1>Êtes-vous un chauffeur ou un client?</h1>
        <div class="auth-links">
            <a href="chauffeur.php" class="auth-btn">Je suis un chauffeur</a>
            <a href="client.php" class="auth-btn">Je suis un client</a>
        </div>
    </div>
</body>
</html>

