<!DOCTYPE html>
<html lang="eu">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IkusiIrakasgaiak</title>
</head>

<body>
    
<?php

foreach ($data as $row) {
    echo ($row['id'] . " - " . $row['ikasle_id'] . " - " . $row['irakasgaia'] . " - ");
    echo '<a href="controlador/irakasgaiak_controller.php?id=' . $row['id'] . '" value=1>aldatu</a>';
    echo ' - ';
    echo '<a href="controlador/irakasgaiak_controller.php?id=' . $row['id'] . '" value=2>ezabatu</a>';
    echo '<br>';
    /* ."id2=".$row['ikasle_id'] */
}

/*
<?php
$ikasle_id = $_GET['ikasle_id'];
$mysql = new mysqli("localhost","root","","ikasleak");
$emaitza = $mysql->query("SELECT * FROM irakasgaiak WHEREikasle_id=" . $ikasle_id . ";");
//$emaitza = $mysql->query("select * from ikasleak where id=" .$id);
$erab = $emaitza->fetch_assoc();
$mysql->close();
?>

$id = $_GET['id'];
$mysql = new mysqli("localhost","root","","ikasleak");
if ($mysql->connect_errno) {
    echo $mysql->connect_errno . " " . $mysql->connect_error;
}

$result = $mysql->query("SELECT * FROM irakasgaiak WHERE ikasle_id=" . $id . ";");

while ($row = $result -> fetch_assoc()) {
    echo ($row['id'] . " - " . $row['ikasle_id'] . " - " . $row['irakasgaia'] . " - ");
    echo '<a href="aldatuIkasgaiarenDatuak.php?id=' . $row['id'] . '">aldatu</a>';
    echo ' - ';
    echo '<a href="IkasgaiaEzabatu.php?id=' . $row['id'] . '">ezabatu</a>';
    echo '<br>';
    ."id2=".$row['ikasle_id'] 
}
$mysql -> close();
C:\Users\j_basterrecheaazk\Desktop\Ziwg\php\MVCariketa\vista\gehituIkasgaiDatuak.php
*/
?>
<!--a href="../vista/gehituIkasgaiDatuak.php?id=<?//$id=$_GET['id']?>">gehitu</a-->
<a href="../MVCariketa/vista/gehituIkasgaiDatuak.php?id=<?=$id=$_GET['id']?>">gehitu</a>
<br>
<a href="index.php">itzuli</a>
<?php
/*
echo '<a href="gehituIkasgaiDatuak.php?id=' . $row['id'] . '">gehitu</a>';
*/
?>
<!--echo '<a href=IkasgaiaEzabatu.php?id=' . $row['id'] . '">ezabatu</a>';>
<br>
<a href="Taula.php">itzuli</a-->