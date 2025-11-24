<?php 
session_start(); 
include "db_conn.php";

if (isset($_POST['uname']) && isset($_POST['password'])) {

    function validate($data){
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    $uname = validate($_POST['uname']);
    $pass = validate($_POST['password']);

    if (empty($uname)) {
        header("Location: chauffeur_login.php?error=User CIN is required");
        exit();
    } else if (empty($pass)) {
        header("Location: chauffeur_login.php?error=Password is required");
        exit();
    } else {
        $sql = "SELECT * FROM conducteur WHERE id_conducteur='$uname' AND password='$pass'";

        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);
            if ($row['id_conducteur'] === $uname && $row['password'] === $pass) {
                $_SESSION['id_conducteur'] = $row['id_conducteur'];
                $_SESSION['id'] = $row['id'];
                header("Location: ..\partie_chauffeur\dashboard_conducteur.php");
                exit();
            } else {
                header("Location: chauffeur_login.php?error=Incorrect CIN or password");
                exit();
            }
        } else {
            header("Location: chauffeur_login.php?error=Incorrect CIN or password");
            exit();
        }
    }
    
} else {
    header("Location: chauffeur_login.php");
    exit();
}
?>
