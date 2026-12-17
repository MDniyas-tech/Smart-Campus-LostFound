<?php
session_start();
include "db.php";

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $result = mysqli_query($conn, 
        "SELECT * FROM users WHERE email='$email' AND role='admin'"
    );

    if(mysqli_num_rows($result) == 1){

        $row = mysqli_fetch_assoc($result);

        if(password_verify($password, $row['password'])){

            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_name'] = $row['name'];

            header("Location: ../admin_home.php");
            exit();

        } else {
            echo "❌ Wrong password! <a href='../admin_login.html'>Try again</a>";
        }

    } else {
        echo "❌ Admin not found! <a href='../admin_login.html'>Try again</a>";
    }
}
?>
