<?php
if (isset($_GET['id']) && isset($_GET['izena']) && isset($_GET['email'])) {
    $id = $_GET['id'];
    $ikasle_id = $_GET['ikasle_id'];
    $irakasgaia = $_GET['irakasgaia'];

    $mysql = new mysqli("localhost","root","","ikasleak");
if ($mysql->connect_errno) {
    echo $mysql->connect_errno . " " . $mysql->connect_error;
}
if (!($sentence = $mysql->prepare("DELETE FROM `irakasgaiak` WHERE `id`=?"))) {
    echo "Error." . $mysql->connect_errno . " " . $mysql->connect_error;
}
if (!$sentence->bind_param("i", $id)) {
     echo "Parametroen estekatzea gaizki atera da: (" . $sentence->errno . ") " . $sentence->error;
    }
    
    if (!$sentence->execute()) {
        echo "Akatsa exekuzioan: (" . $sentence->errno . ") " . $sentence->error;
    }
$sentence->close();
header("Location: irakasgaienTaula.php?id=$ikasle_id");
} else {
    /*
    8 - 1 - Filosofia
    echo("<br><p placeholder="id"></p><br>");
    echo("<br><p placeholder="ikasle_id"></p><br>");
    echo("<br><p placeholder="irakasgaia"></p><br>");
    */
    echo '<br>';
    echo '<a href="irakasgaienTaula.php?id=$id">itzuli</a>';
    ?>
    <!--br>
    <a href="irakasgaienTaula.php?id=$id">itzuli</a-->
    <?php
}
?>