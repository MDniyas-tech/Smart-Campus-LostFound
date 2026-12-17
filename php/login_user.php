<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($result) == 1){
        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password'])){
            // Table uses 'id' as confirmed by debug script
            $_SESSION['user_id'] = $user['id']; 
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            header("Location: ../dashboard.php");
            exit;
        }else{
            echo "<h2>Incorrect password!</h2> <a href='../login.html'>Try again</a>";
            exit;
        }
    }else{
        echo "<h2>Email not found!</h2> Have you registered yet? <a href='../register.html'>Register here</a>";
        exit;
    }
}
?>