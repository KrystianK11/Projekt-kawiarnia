<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Podsumowanie zamówienia</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body class="tlo-podstrony">

    <div class="mala-strona">
        <h2>DZIĘKUJEMY! 🎉</h2>
        
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $imie = htmlspecialchars($_POST['imie']);
            echo "<p>Hej <strong>$imie</strong>, Twoje zamówienie zostało przyjęte.</p>";
            $espresso = isset($_POST['ilosc_espresso']) ? (int)$_POST['ilosc_espresso'] : 0;
            $cappuccino = isset($_POST['ilosc_cappuccino']) ? (int)$_POST['ilosc_cappuccino'] : 0;
            $ciastko = isset($_POST['ilosc_ciastko']) ? (int)$_POST['ilosc_ciastko'] : 0;
            $suma = ($espresso * 10) + ($cappuccino * 14) + ($ciastko * 12);
            echo "<h3>Co przygotowujemy:</h3>";
            echo "<ul style='text-align: left; display: inline-block; padding-left: 20px;'>";
            if ($espresso > 0) { 
                echo "<li>Espresso: $espresso szt.</li>"; 
            }
            if ($cappuccino > 0) { 
                echo "<li>Cappuccino: $cappuccino szt.</li>"; 
            }
            if ($ciastko > 0) { 
                echo "<li>Ciastko: $ciastko szt.</li>"; 
            }
            echo "</ul>";
            if ($suma > 0) {
                echo "<h3>Do zapłaty: $suma zł</h3>";
            } else {
                echo "<p>Sama rezerwacja/zgłoszenie bez produktów z menu.</p>";
            }
        } else {
            echo "<p>Ups! Wygląda na to, że nie przesłano żadnego formularza.</p>";
        }
        ?>
        <a href="kawiarnia.html" class="wroc-link">Powrót do strony głównej</a>
    </div>

</body>
</html>