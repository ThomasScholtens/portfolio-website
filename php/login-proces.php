<?php
session_start();

$valid_tokens = [
    "2004",
    "774214",
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_token = htmlspecialchars(trim($_POST['token']));    

    if (in_array($user_token, $valid_tokens)) {
        $_SESSION['logged_in'] = true;
        $_SESSION['token'] = $user_token;
        header("location: ../php/portfolio.php");
     } exit();
    } else {
        echo "<h1 style='color:red;'>Invalid Token!</h1>";
    }
?>