<!DOCTYPE html>
<html>
<head>
    <title>Formulaire du véhicule</title>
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
            border: 5px solid  #292D6D; /* Ajout pour encadrer le formulaire */

        }

        /* Container for the form */
        .form-container {
            background: white;
            border: 20px solid  #292D6D; /* Ajout pour encadrer le formulaire */
        }

        /* Header */
        h2 {
            color: #292D6D; /* Same blue color used in the dashboard */
            margin-bottom: 20px;
            text-align: center;


        }

        /* Form styling */
        form {
            text-align: center;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: black;
            font-weight: bold; 
        }
        p {
            display: block;
            margin-bottom: 7px;
            color: #5D6197;
            font-weight: bold; 
        }

        input[type="text"],
        select,
        option
         {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            text align:center;
        }

        input[type="submit"] {
            background-color: rgb(60, 105, 155); /* Same blue color used in the dashboard */
            color: white;
            padding: 15px 25px;
            border: none;
            border-radius: 20px;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: rgb(50, 90, 140); /* Slightly darker blue for hover effect */
        }
    </style>
</head>
<body>
    <div class="form.container">
    <h2>Formulaire du véhicule</h2>
    <p>Veuillez remplir les informations sur votre véhicule :</p>
    <form action="BD_vehicule.php" method="post">
        <label for="type">Type:</label><br>
        <select id="type" name="type" required>
            <option value="moteur">Moteur</option>
            <option value="voiture">Voiture</option>
            </select><br>
        <label for="matricule">Matricule :</label><br>
        <input type="text" id="matricule" name="matricule" required><br>
        
        <label for="marque">Marque :</label><br>
        <input type="text" id="marque" name="marque" required><br>
        <label for="couleur">Couleur :</label><br>
        <input type="text" id="couleur" name="couleur" required><br>
        <label for="assurance">Assurance :</label><br>
        <input type="text" id="assurance" name="assurance" required><br><br>
        <input type="submit" value="Enregistrer les informations du véhicule">
    </form>
    </div>
</body>
</html>
