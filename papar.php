<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata Pelajar</title>
</head>

<body>

<h2>BIODATA PELAJAR</h2>

<?php

echo "Nama : " . $_SESSION["nama"] . "<br>";
echo "Umur : " . $_SESSION["umur"] . "<br>";
echo "No.Matrik : " . $_SESSION["matrik"] . "<br>";
echo "Phone Number : " . $_SESSION["phonenum"] . "<br>";

?>

</body>
</html>