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
        header("Location: login_client.php?error=User CIN is required");
        exit();
    } else if (empty($pass)) {
        header("Location: login_client.php?error=Password is required");
        exit();
    } else {
        $sql = "SELECT * FROM client WHERE id_client='$uname' AND password='$pass'";

        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);
            if ($row['id_client'] === $uname && $row['password'] === $pass) {
                $_SESSION['id_client'] = $row['id_client'];
    
                header("Location: ..\partie_client\dashboard_client.php");
                exit();
            } else {
                header("Location: client_login?error=Incorrect CIN or password");
                exit();
            }
        } else {
            header("Location: client_login.php?error=Incorrect CIN or password");
            exit();
        }
    }
    
} else {
    header("Location: client_login.php");
    exit();
}
?>
