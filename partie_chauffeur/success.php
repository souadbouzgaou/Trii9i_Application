
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Succès</title>
    <style>
        /* Réinitialisation des styles par défaut */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            color: #333;
            padding: 20px;
            background-image: url('Trii9i22.png'); /* Chemin vers votre image de voiture */
            background-size: cover; /* Ajuste la taille de l'image pour couvrir toute la fenêtre */
            background-position: center 30%; /* Déplacer l'image vers le bas */
    /* Autres styles */ 
}
            
        

        h2 {
            margin-bottom: 10px;
        }

        p {
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #0056b3;
        }

        
    </style>
</head>
<body>
    <div class="forma">
<h2>Succès !</h2>
    <p>Votre proposition a été soumise avec succès.</p>
    <a href="check_status.php?id_proposition=<?php echo $_GET['id_proposition']; ?>" class="btn">Vérifier le statut de la proposition</a>
    </div>
</body>
</html>
