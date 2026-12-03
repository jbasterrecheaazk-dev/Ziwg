<?php
/*
<?php
$ikasle_id = $_GET['ikasle_id'];
$mysql = new mysqli("localhost","root","","ikasleak");
$emaitza = $mysql->query("SELECT * FROM irakasgaiak WHEREikasle_id=" . $ikasle_id . ";");
//$emaitza = $mysql->query("select * from ikasleak where id=" .$id);
$erab = $emaitza->fetch_assoc();
$mysql->close();
?>
*/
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
    /*."id2=".$row['ikasle_id'] */
}
$mysql -> close();
?>
<br>
<?php
/*
echo '<a href="gehituIkasgaiDatuak.php?id=' . $row['id'] . '">gehitu</a>';
*/
?>
<!--echo '<a href=IkasgaiaEzabatu.php?id=' . $row['id'] . '">ezabatu</a>';-->
<a href="gehituIkasgaiDatuak.php?id=<?=$id=$_GET['id']?>">gehitu</a>
<br>
<a href="Taula.php">itzuli</a>