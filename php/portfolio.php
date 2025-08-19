<?php
include './auth-check.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../CSS/style.css" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Thomas Scholtens</title>
</head>
<body>
    <header>
        <div class="navbar">
            <div class="logo"><a href="/">Thomas Scholtens</a></div>
            <ul class="links">
                <li><a href="/">Home</a></li>
                <li><a href="../html/about.html">About</a></li>
                <li><a href="./Contact.php">Contact</a></li>
            </ul>
            <a href="../php/login.php" class="action-button">Log-out</a>
            <div class="toggle-button">
                <i class="fa-solid fa-bars"></i>
            </div>
        </div>

        <div class="semester-select">
            <a href="./semester1.php">semester 1</a>
            <a href="./semester2.php">semester 2</a>
        </div>

    </header>
    <footer><p>&copy;2025 Thomas Scholtens</p></footer>
</body>
</html>