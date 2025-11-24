<n?php
session_start();

if (isset($_SESSION['id']) && isset($_SESSION['nom'])) {}

?>

<!DOCTYPE html>
<html>
<head>
	<title>HOME</title>
	<link rel="stylesheet" type="text/css" href="style3.css">
</head>
<body>
    <nav id="navbar">
     <img src="Tri9i (1).png" alt ="" class="logo" >
     <ul>
          <li><a href ="#" >Home</a></li>
          <li><a href="#" >Safety</a></li>
          <li><a href="#" >Help</a></li>
     </ul>
     <div class="another" >
     <li><a href ="#" >Eng</li>
          <li><a href="#" >Product</li>
          <li><a href="index.php" >logout</li>
     </div>
    </nav>
    <section id="request">
       <div class="container">
        <h1>Espace Client</h1>
        <a href="reservation.php" class="reservation-button">Réserver une course</a>

        <div id="map"></div>
        
    </div>
    </section>
</body>
</html>
