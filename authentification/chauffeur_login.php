<?php 
session_start(); 
include "db_conn.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>LOGIN</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
     <form action="login_chauffeur.php" method="post">
        <h2>LOGIN : Bon retour,Chauffeur!</h2>
        <?php if (isset($_GET['error'])) { ?>
            <p class="error"><?php echo $_GET['error']; ?></p>
        <?php } ?>
        <label>CIN</label>
        <input type="text" name="uname" placeholder="CIN"><br>

        <label>password</label>
        <input type="password" name="password" placeholder="Password"><br>

        <button type="submit">Login</button>
     </form>
</body>
</html>