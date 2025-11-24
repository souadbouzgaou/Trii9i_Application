<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tri9ii - Tableau de Bord Conducteur</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-image: url('tri9i.jpg'); /* Chemin vers votre image de voiture */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
        }
        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5); /* Superposition semi-transparente */
        }
        .content {
            z-index: 1; /* Assurez-vous que le contenu est au-dessus de la superposition */
        }
        .content h1 {
            font-size: 36px;
            margin-bottom: 20px;
            padding: 20px; /* Ajout de marge intérieure */
            background-color: rgba(0, 0, 0, 0.7); /* Boîte d'ombre autour de la salutation */
            border-radius: 10px; /* Coins arrondis */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5); /* Ombre autour de la salutation */
        }
        .features {
            display: flex;
            flex-direction: column; /* Aligner les fonctionnalités en colonne */
            align-items: center; /* Centrer horizontalement les fonctionnalités */
            margin-top: 50px; /* Augmenter l'espace entre la salutation et les fonctionnalités */
        }
        .feature {
            background-color: rgba(0, 0, 0, 0.7);
            padding: 20px 40px;
            border-radius: 10px;
            margin-top: 20px; /* Espacement entre les fonctionnalités */
            cursor: pointer;
            font-size: 24px;
            text-decoration: none;
            color: #fff;
            transition: background-color 0.3s;
        }
        .feature:hover {
            background-color: rgba(0, 0, 0, 0.9);
        }
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            background-color: rgba(0, 0, 0, 0.7);
            padding: 10px 0;
            color: #fff;
        }
        .footer p {
            margin: 0;
        }
    </style>
</head>
<body>
    <!-- Superposition semi-transparente pour assombrir l'image de fond -->
    <div class="overlay"></div>
    
    <div class="content">
        <h1>Bienvenue sur Tri9ii, Cher Conducteur!</h1>
        <!-- Fonctionnalités -->
        <div class="features">
            <a href="gerer_courses.php" class="feature">Gérer les courses</a>
            <a href="../logout.php" class="feature">Se déconnecter</a>
            <a href="informations.php" class="feature">Informations</a>
            <!-- Ajoutez d'autres fonctionnalités ici -->
        </div>
    </div>
    
    <!-- Footer avec informations de l'entreprise -->
    <div class="footer">
        <p>Tri9ii - Service de transport</p>
        <p>Contact: support@tri9ii.com</p>
    </div>
</body>
</html>
