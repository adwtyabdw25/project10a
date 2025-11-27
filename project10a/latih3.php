<!DOCTYPE html>
<html>
<head>
    <title>Test Penyisipan PHP Pada HTML</title>
</head>
<body>

Kapal Asing, Silahkan identifikasi diri Anda! <br>

<?php
// Inisiasi beberapa variabel
$namad = "Bejo";
$namat = "Noto";
$namab = "Negoro";
?>

<b>Ini adalah kapal Federasi Planet USS Enterprise.<br>

<?php
// Cetak nama lengkap
print("Saya $namad, $namat, $namab, Kapten kapal.<br>");

// Cara lain dengan echo
echo $namad . $namat . $namab . "<br>";

// Contoh echo dengan text tambahan
echo "Saya $namad $namat $namab";
?>

</b>

</body>
</html>