<?php
session_start();

if (!isset($_SESSION["name"])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
</head>
<body>

    <table border="1" cellpadding="10">
        <tr>
            <td>Nama</td>
            <td><?= htmlspecialchars($_SESSION["name"]) ?></td>
        </tr>
        <tr>
            <td>No. Matrik</td>
            <td><?= htmlspecialchars($_SESSION["matriks"]) ?></td>
        </tr>
        <tr>
            <td>E-mail</td>
            <td><?= htmlspecialchars($_SESSION["email"]) ?></td>
        </tr>
        <tr>
            <td>No. Telefon</td>
            <td><?= htmlspecialchars($_SESSION["phone"]) ?></td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td><?= htmlspecialchars($_SESSION["kelas"]) ?></td>
        </tr>
    </table>

    <br>
    <a href="index.php">Kembali</a>

</body>
</html>