<?php
if (isset($_GET['ikasle_id']) && isset($_GET['irakasgaia'])) {
    $ikasel_id = $_GET['ikasle_id'];
    $irakasgaia = $_GET['irakasgaia'];

    $mysql = new mysqli("localhost","root","","ikasleak");
if ($mysql->connect_errno) {
    echo $mysql->connect_errno . " " . $mysql->connect_error;
}

if (!($sentence = $mysql->prepare("INSERT INTO `irakasgaiak`(`id`, `ikasle_id`, `irakasgaia`) VALUES ('', ?, ?)"))) {
    echo "Error." . $mysql->connect_errno . " " . $mysql->connect_error;
}

if (!$sentence->bind_param("is", $ikasel_id, $irakasgaia)) {
    echo "Error." . $sentence->connect_errno . " " . $sentence->connect_error;
}

if (!$sentence->execute()) {
        echo "Akatsa exekuzioan: " . $sentence->connect_errno . " " . $sentence->connect_error;
}

$sentence->close();
//header("Location: Taula.php"); 
/*while ($row = $sentence -> fetch_assoc()) {}
$id = isset($_GET['ikasle_id']);
<a href="gehituIkasgaiDatuak.php?id=<?=$id = $_GET['id']?>">gehitu</a>
*/
header("Location: irakasgaienTaula.php?id=$ikasel_id");

//echo '<a href = "irakasgaienTaula.php?id=' . $row['id'] . '">irakasgaiak</a>';
} else {
    echo("<br>Parametroetan akatsa<br>");
}
?>