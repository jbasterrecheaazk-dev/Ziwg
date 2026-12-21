<!DOCTYPE html>
<html lang="eu">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ikusi</title>
</head>

<body>
    <a href=""></a>
<?php
//require 'controlador/ikasleak_controller.php';
foreach ($data as $row) {
    echo ($row['izena'] . " - " . $row['email'] . " ");
    echo '<a href="irakasgaiak_index.php?id=' . $row['id'] . '">irakasgaiak</a>';
    echo ' - ';
    echo '<a href = "vista/aldatuDatuak.php?id=' . $row['id'] . '">aldatu</a>';
    echo ' - ';
    echo '<a href = "<?php Controladorea::Ezabatu();?>id=' . $row['id'] . '">ezabatu</a>';
    echo '<br>';
}

/*
echo '<a href = "controlador/ikasleak_controller.php?id=' . $row['id'] . '"<?php Controladorea::Ezabatu();>ezabatu</a>';
echo '<form action="<?php require("../controlador/ikasleak_controller.php"); Controladorea::Ezabatu()?>">';
echo '<input type="submit" value="ezabatu">';
echo '</form>';

echo '<a href = "controlador/ikasleak_controller.php?id=' . $row['id'] . '"action="<?php Controladorea::Ezabatu();?>">ezabatu</a>';
?>
    <!--a href = "<?php require("../controlador/ikasleak_controller.php")?>"action="<?php Controladorea::Ezabatu();?>">ezabatu</a-->
    <?php
 . $row['id'] 
echo '<a href="?page=editar&id=<?= $row['id']; ?>" type="a" class="btn btn-info">irakasgaiak</a>';
     echo '<a href="irakasgaienTaula.php?id=' . $row['id'] . '">irakasgaiak</a>';  id2=' . $row['id'] . ' 
<h1>Ikasleak</h1>
<ul>
require '../controlador/ikasleak_controller.php';
Controladorea::TaulaOsatu();
    <?php foreach ($ikasleak as $izena): ?>
        <li><?= htmlspecialchars($izena) ?>?></li>
        <?php endforeach; ?>
</ul>
$mysql = new mysqli("localhost","root","","ikasleak");
if ($mysql->connect_errno) {
    echo $mysql->connect_errno . " " . $mysql->connect_error;
}
$result = $mysql-> query("SELECT * FROM `ikasleak`;");

while ($row = $result -> fetch_assoc()) {
    echo ($row['izena'] . " - " . $row['email'] . " - " /*. $row['id']);
    echo '<a href = "irakasgaienTaula.php?id=' . $row['id'] . '">irakasgaiak</a>';
    echo ' - ';
    echo '<a href = "aldatuDatuak.php?id=' . $row['id'] . '">aldatu</a>';
    echo ' - ';
    echo '<a href = "ezabatu.php?id=' . $row['id'] . '">ezabatu</a>';
    echo '<br>';
}
$mysql -> close();

foreach ($data as $datuak) {
    echo ($row['izena'] . " - " . $row['email'] . " - " . $row['id']);
    echo '<a href = "irakasgaienTaula.php?id=' . $row['id'] . '">irakasgaiak</a>';
    echo ' - ';
    echo '<a href = "aldatuDatuak.php?id=' . $row['id'] . '">aldatu</a>';
    echo ' - ';
    echo '<a href = "ezabatu.php?id=' . $row['id'] . '">ezabatu</a>';
    echo '<br>';
}
*/
?>
<br>
<a href = "vista/gehituDatuak.php">gehitu</a>
</body>
</html>