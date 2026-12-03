<?php

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST")
    {

$_SESSION['name'] = $_POST['name'];
$_SESSION['matriks'] = $_POST['matriks'];
$_SESSION['email'] = $_POST['email'];
$_SESSION['phone'] = $_POST['phone'];
$_SESSION['kelas'] = $_POST['kelas'];
    
header("Location: papar.php");
exit();
    }

?>