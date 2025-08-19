<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = htmlspecialchars(trim($_POST['token']));

    $validToken = "2004";

    if ($token === $validToken) {
        echo "<h1>Login Successful!</h1>";
    } else {
        echo "<h1>Invalid Token. Please Try Again.</h1>";
    }
}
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
            <a href="./login.php" class="action-button">Log-in</a>
            <div class="toggle-button">
                <i class="fa-solid fa-bars"></i>
            </div>
        </div>

        <div class="login-box">
        <form action="../php/login-proces.php" method="POST">
            <h2>Voer Token in</h2>
            <label for="token">Token</label>
            <div class="input-container">
                <input type="text" id="token" name="token" required>
                <i class="fa-solid fa-key key-icon"></i>
            </div>
            <button type="submit">Login</button>
        </form>
    </div>

    </header>
    <footer><p>&copy;2025 Thomas Scholtens</p></footer>
</body>
</html>