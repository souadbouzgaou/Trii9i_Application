<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informations de la course</title>
    <style>
        /* Réinitialisation des styles par défaut */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        /* Style de base pour le corps de la page */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            padding: 20px;
            background-image: url('Trii9i2.png'); /* Chemin vers votre image de voiture */
            background-size: cover; /* Ajuste la taille de l'image pour couvrir toute la fenêtre */
            background-position: center 30%; /* Déplacer l'image vers le bas */
        }

        /* Style pour le conteneur */
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            border: 2px solid #333;
            border-radius: 10px;
            font-weight: bold;
            background-color: rgba(255, 255, 255, 0.8); /* Fond blanc semi-transparent */
        }

        /* Style pour les titres */
        h2 {
            margin-bottom: 20px;
        }

        /* Style pour les paragraphes */
        p {
            margin-bottom: 10px;
        }

        /* Style pour la carte */
        #map {
            height: 400px;
            margin-top: 20px;
        }
    </style>
    <!-- Ajout des bibliothèques Leaflet et du géocodeur -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
</head>
<body>
<?php
session_start();
include "db_conn.php";

// Vérifier si le conducteur est connecté
if (!isset($_SESSION['id_conducteur'])) {
    header("Location: login.php");
    exit();
}

// Vérifier si l'ID de la proposition est fourni
if (isset($_GET['id_proposition'])) {
    $id_proposition = $_GET['id_proposition'];

    // Récupérer les détails de la proposition et de la réservation associée
    $sql = "SELECT p.id_reservation, p.statut, r.depart, r.arrivee, pay.mode_paiement
            FROM proposition p
            JOIN reservation r ON p.id_reservation = r.id_reservation
            LEFT JOIN paiment pay ON p.id_proposition = pay.id_proposition
            WHERE p.id_proposition = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_proposition);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $depart = $row['depart'];
        $arrivee = $row['arrivee'];
        $mode_paiement = $row['mode_paiement'];
        $statut = $row['statut'];

        // Logique pour commencer la course si le paiement a été effectué
        if ($statut == 'Payée' || $statut == 'Acceptée') {
            echo "<div class='container'>";
            echo "<h2>Informations de la course</h2>";
            echo "<p>Départ: $depart</p>";
            echo "<p>Arrivée: $arrivee</p>";
            echo "<p>Mode de paiement: $mode_paiement</p>";
            echo "<p>Vous pouvez maintenant commencer la course.</p>";
            echo "<div id='map'></div>"; // Ajout du conteneur pour la carte

            // Mettre à jour le statut de la proposition à "En cours"
            $sql_start_course = "UPDATE proposition SET statut = 'En cours' WHERE id_proposition = ?";
            $stmt_start_course = $conn->prepare($sql_start_course);
            $stmt_start_course->bind_param("i", $id_proposition);
            $stmt_start_course->execute();

            echo "</div>";
        } else {
            echo "<div class='container'>";
            echo "<p>Le paiement n'a pas encore été effectué. Vous ne pouvez pas commencer la course.</p>";
            echo "</div>";
        }
    } else {
        echo "<div class='container'>";
        echo "<p>Aucune proposition trouvée.</p>";
        echo "</div>";
    }
} else {
    echo "<div class='container'>";
    echo "<p>Aucune proposition spécifiée.</p>";
    echo "</div>";
}
?>
<!-- Ajout du script pour initialiser la carte -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    var depart = "<?php echo $depart; ?>";
    var arrivee = "<?php echo $arrivee; ?>";

    // Initialisation de la carte
    var map = L.map('map').setView([33.5731, -7.5898], 13); // Exemple de coordonnées pour Casablanca

    // Ajouter une couche de tuiles (OpenStreetMap)
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    // Utiliser le géocodeur pour obtenir les coordonnées des adresses
    var geocoder = L.Control.Geocoder.nominatim();
    
    var departMarker, arriveeMarker;

    geocoder.geocode(depart, function(results) {
        if (results.length > 0) {
            var latLng = results[0].center;
            departMarker = L.marker(latLng).addTo(map);
            departMarker.bindPopup("<b>Départ:</b> " + depart).openPopup();
        }
    });

    geocoder.geocode(arrivee, function(results) {
        if (results.length > 0) {
            var latLng = results[0].center;
            arriveeMarker = L.marker(latLng).addTo(map);
            arriveeMarker.bindPopup("<b>Arrivée:</b> " + arrivee).openPopup();
        }
    });

    // Réajuster la vue pour montrer les deux marqueurs
    function fitMapToMarkers() {
        if (departMarker && arriveeMarker) {
            var group = new L.featureGroup([departMarker, arriveeMarker]);
            map.fitBounds(group.getBounds());
        } else if (departMarker) {
            map.setView(departMarker.getLatLng(), 13);
        } else if (arriveeMarker) {
            map.setView(arriveeMarker.getLatLng(), 13);
        }
    }

    // Appeler la fonction pour ajuster la vue après le géocodage
    geocoder.geocode(depart, function(results) {
        if (results.length > 0) {
            var latLng = results[0].center;
            departMarker = L.marker(latLng).addTo(map);
            departMarker.bindPopup("<b>Départ:</b> " + depart).openPopup();
            fitMapToMarkers();
        }
    });

    geocoder.geocode(arrivee, function(results) {
        if (results.length > 0) {
            var latLng = results[0].center;
            arriveeMarker = L.marker(latLng).addTo(map);
            arriveeMarker.bindPopup("<b>Arrivée:</b> " + arrivee).openPopup();
            fitMapToMarkers();
        }
    });
});
</script>
</body>
</html>
