<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Wiadomość wysłana - Kawiarnia</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body class="tlo-podstrony">
    <div class="mala-strona">
        <h2>WIADOMOŚĆ WYSŁANA! ✉️</h2>
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $imie = htmlspecialchars($_POST['imie']);
            $email = htmlspecialchars($_POST['email']);
            $temat = htmlspecialchars($_POST['temat']);
            $wiadomosc = htmlspecialchars($_POST['wiadomosc']);
            if ($temat == "") {
                $temat = "Brak tematu";
            }
            echo "<p>Dzięki za wiadomość, <strong>$imie</strong>!</p>";
            echo "<p>Odezwiemy się do Ciebie na adres: <strong>$email</strong> najszybciej jak to możliwe.</p>";
            echo "<hr style='border: 0; border-top: 1px solid #eee; margin: 20px 0;'>";
            echo "<h3 style='text-align: left; color: #555;'>Podsumowanie Twojej wiadomości:</h3>";
            echo "<p style='text-align: left;'><strong>Temat:</strong> $temat</p>";
            echo "<p style='text-align: left;'><strong>Treść:</strong><br> $wiadomosc</p>";
        } else {
            echo "<p>Ups! Wygląda na to, że formularz nie został wysłany.</p>";
        }
        ?>
        <a href="kawiarnia.html" class="wroc-link">Powrót do strony głównej</a>
    </div>

</body>
</html>