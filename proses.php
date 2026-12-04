<?php
session_start();

$_SESSION["nama"] = $_POST["nama"];
$_SESSION["umur"] = $_POST["umur"];
$_SESSION["matrik"] = $_POST["matrik"];
$_SESSION["phonenum"] = $_POST["phonenum"];

header("Location: papar.php");
exit();
?>