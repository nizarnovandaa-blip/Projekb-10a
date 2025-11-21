<!DOCTYPE html>
<html>
<head>
    <title>Test Penyisipan PHP Pada HTML</title>
</head>
<body>
    Kapal Asing, Silakan identifikasikan diri Anda! <br>

    <?php
    // Berikut ini adalah inisiasi beberapa variabel
    $namad = "Bejo";
    $namat = "Noto";
    $namab = "Negoro";
    ?>

    <b>Ini adalah kapal Federasi Planet USS Enterprise.</b><br>

    <?php
        print("Saya $namad, $namat, $namab, kapten kapal.<br>");
        print "$namad, $namat, $namab";
        echo "<br>";
        echo "saya", $namad, $namat, $namab;
    ?>
</body>
</html>