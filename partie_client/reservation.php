<?php
session_start();
if (!isset($_SESSION['id_client'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sélection d'adresse avec Leaflet</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        body {
            background: url('Trii9i22.png') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Arial', sans-serif;
        }
        form {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            padding: 20px;
            width: 50%;
            margin: 50px auto;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        label {
            font-weight: bold;
            color: rgb(60, 105, 155);
        }
        input[type="text"], input[type="datetime-local"], select {
            width: calc(100% - 20px);
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }
        input[type="submit"] {
            background: rgb(60, 105, 155);
            color: white;
            padding: 15px 20px;
            font-size: 16px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            width: 100%;
        }
        #map {
            height: 400px;
            width: 100%;
            margin-top: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <form action="BD_reservation.php" method="post">
        <input type="hidden" name="id_client" value="<?php echo $_SESSION['id_client']; ?>">

        <label for="depart">Départ:</label>
        <input type="text" name="depart" id="depart" onclick="openMap('depart')">
        <br>
        <label for="arrivee">Arrivée:</label>
        <input type="text" name="arrivee" id="arrivee" onclick="openMap('arrivee')">
        <br>
        <label for="date">Date et heure:</label>
        <input type="datetime-local" name="date" id="date">
        <br>
        <label for="type">Type de véhicule:</label>
        <select name="type" id="type">
            <option value="voiture">Voiture</option>
            <option value="moto">Moto</option>
        </select>
        <br>
        <input type="submit" value="Réserver">
    </form>

    <div id="map"></div>

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        let map;
        let selectedField;

        function openMap(field) {
            selectedField = field;
            const mapDiv = document.getElementById('map');
            mapDiv.style.display = 'block'; // On affiche la carte quand on clique sur un champ
            map = L.map(mapDiv).setView([33.994373, -6.846664], 14);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            map.on('click', function(event) {
                getAddress(event.latlng);
            });
        }

        function getAddress(latlng) {
            const xhr = new XMLHttpRequest();
            const url = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${latlng.lat}&lon=${latlng.lng}&zoom=18&addressdetails=1`;

            xhr.onreadystatechange = function() {
                if (xhr.readyState === XMLHttpRequest.DONE) {
                    if (xhr.status === 200) {
                        const response = JSON.parse(xhr.responseText);
                        const address = response.display_name;
                        document.getElementById(selectedField).value = address;
                        document.getElementById('map').style.display = 'none'; // On cache la carte après avoir sélectionné une adresse
                    } else {
                        console.error('Erreur lors de la requête au service de géocodage inversé');
                    }
                }
            };

            xhr.open('GET', url);
            xhr.send();
        }
    </script>
</body>
</html>
