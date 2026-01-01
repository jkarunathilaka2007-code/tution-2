<?php
session_start();
include 'db.php';

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Special admin user
    if($username === "admin" && $password === "123456"){
        $_SESSION['username'] = $username;
        header("Location: pagecustermize.php");
        exit();
    }

    // Check normal users from database
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? OR email=?");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 1){
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: index.php");
            exit();
        } else {
            echo "<script>alert('Incorrect password.');window.location='login.php';</script>";
        }
    } else {
        echo "<script>alert('User not found.');window.location='login.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>