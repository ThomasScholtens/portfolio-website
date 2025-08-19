<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") 
{

    $email = filter_input(INPUT_POST, "email", FILTER_VALIDATE_EMAIL);
    $name = filter_input(INPUT_POST, "naam");
    $lastName = filter_input(INPUT_POST, "bericht");


    // Foutmelding array
    if (!empty($email)) 
    {
        $filePath = '../Reviews/form_data.csv';

    $isNewFile = !file_exists($filePath);

    $file = fopen($filePath, 'a');

    if ($isNewFile) {
        fputcsv($file, ['email', 'Naam', 'bericht']);
    }

    fputcsv($file, [$email, $naam, $bericht]);

    fclose($file);
    }
    }
    else 
    {
        "Fout: U moet een geldig e-mailadres invullen.";
    }
?>
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/CSS/style.css" type="text/css">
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
                <li><a href="./php/Contact.php">Contact</a></li>
            </ul>
            <a href="../php/login.php" class="action-button">Log-in</a>
            <div class="toggle-button">
                <i class="fa-solid fa-bars"></i>
            </div>
        </div>

        <div class="center-text-box">
    <h2 class="contact-me">Contact Me</h2>

    <form action="" method="POST">
        <input type="text" id="naam" name="naam" placeholder="Example">
        <label for="naam">Naam</label>

        <input type="email" id="email" name="email" placeholder="Example@gmail.com">
        <label for="email">Email</label>

        <input type="text" id="bericht" name="bericht" placeholder="Example">
        <label for="bericht">Bericht</label>

        <input class="submit-button" type="submit" name="submit" id="submit">

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Make sure to grab submitted values
            $name = isset($_POST['naam']) ? $_POST['naam'] : '';
            $email = isset($_POST['email']) ? $_POST['email'] : '';
            $message = isset($_POST['bericht']) ? $_POST['bericht'] : '';

            // Validation logic
            if (!empty($name)) {
                if (!empty($email)) {
                    if (!empty($message)) {
                        echo "Bedankt voor uw bericht!";
                    } else {
                        echo "Graag een bericht invullen.";
                    }
                } else {
                    echo "U moet een geldig e-mailadres invullen.";
                }
            } else {
                echo "Graag uw naam invullen.";
            }
        }
        ?>
    </form>
</div>

        <div class="contact-links">
            <a href="mailto:thomas.scholtens.scholtens@student.nhlstenden.com?subject=Hello%20World&body=Type%20your%20message%20here">
                <img class="contact-pic" src="../Pictures/outlook.png" alt="outlook-logo">
            </a>

            <a href="https://github.com/ThomasScholtens" target="_blank">
                <img class="contact-pic" src="../Pictures/github-logo.png" alt="github-logo">
            </a>

            <a href="https://www.linkedin.com/in/thomas-scholtens-252365346/" target="_blank">
                <img class="contact-pic" src="../Pictures/linkedin.png" alt="linkedin-logo">
            </a>
        </div>

    </header>
    <footer><p>&copy;2025 Thomas Scholtens</p></footer>
</body>
</html>