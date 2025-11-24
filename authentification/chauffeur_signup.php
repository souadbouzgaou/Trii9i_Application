<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription chauffeur</title>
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
        .form-container {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border: 2px solid rgb(60, 105, 155); /* Ajout pour encadrer le formulaire */
        }

        /* Header */
        h1 {
            color: rgb(60, 105, 155); /* Same blue color used in the dashboard */
            margin-bottom: 20px;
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

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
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
    <div class="form-container">
        <h1>Inscrivez vos informations:</h1>
        <form action="BD_conducteur.php" method="post" onsubmit="return validateForm()">
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" placeholder="Ex: Bouzgaou" required><br>
            <label for="prenom">Prénom :</label>
            <input type="text" id="prenom" name="prenom" placeholder="Ex: Souad" required><br>
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" placeholder="Ex: B.souad@gmail.com" pattern="[a-zA-Z0-9._%+-]+@gmail\.com" title="Entrez une adresse Gmail valide" required><br>
            <label for="telephone">Numéro de téléphone :</label>
            <input type="tel" id="telephone" name="telephone" placeholder="Ex: 0612345678" pattern="(06|07)[0-9]{8}" title="Entrez un numéro de téléphone valide (commençant par 06 ou 07)" required><br>
            <label for="cin">CIN :</label>
            <input type="text" id="cin" name="cin" placeholder="Ex: ABC12345" required><br>
            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password" placeholder="Mot de passe" required><br>
            <label for="confirm_password">Confirmer le mot de passe :</label>
            <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirmer le mot de passe" required><br><br>
            <input type="submit" value="S'inscrire">
        </form>
    </div>

    <script>
        function validateForm() {
            var password = document.getElementById("password").value;
            var confirm_password = document.getElementById("confirm_password").value;

            if (password != confirm_password) {
                alert("Les mots de passe ne correspondent pas");
                return false;
            }

            return true;
        }
    </script>
</body>
</html>
