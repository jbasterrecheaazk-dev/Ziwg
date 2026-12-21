<?php
$id = isset($_GET['id']);
require '../controlador/ikasleak_controller.php';
Controladorea::TaulaOsatu();
$izena = isset($emaitza['izena']);
$email = isset($emaitza['email']);
//$erab = $_GET['id'];
//$erab1 = $_GET['izena'];
//$erab2 = $_GET['email'];
//$id=$_GET['id'];
//header("Location: ../controlador/ikasleak_controller.php");
//require_once("\controlador\ikasleak_controller.php");
//$row['id']
//require_once __DIR__ . '/controlador/ikasleak_controller.php';
/*

$mysql = new mysqli("localhost","root","","ikasleak");
$emaitza = $mysql->query("SELECT * FROM ikasleak WHERE id=" . $id . ";");
$erab = $emaitza->fetch_assoc();
$mysql->close();
*/
?>
<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Aldatu Datuak</title>
    <link rel='stylesheet' href='main.css'>
</head>
<body>
    
    <!--?php require("../controlador/ikasleak_controller.php");
        Controladorea::Aldatu();?-->
    <form action="<?php Controladorea::Aldatu();?>">
        <!-- //$row['id']-->
        <input type="text" name="id" placeholder="id" value="<?=$erab = $_GET['id']?>">
        <input type="text" name="izena" placeholder="izena" value="<?=$izena = $_GET['izena']?>">
        <input type="text" name="email" placeholder="email"  value="<?=$email = $_GET['email']?>">
        <input type="submit" value="Gorde">
    </form>
</body>
</html>