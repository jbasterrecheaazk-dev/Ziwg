<?php
if (isset($_GET['id']) && isset($_GET['id2'])) {
    $id = $_GET['id'];
    $ikasleid = $_GET['ikasle_id'];
    echo '<p>$id</p>';
    echo '<p>$ikasleid</p>';
    /*
    && isset($_GET['izena']) && isset($_GET['email'])
    $irakasgaia = $_GET['irakasgaia'];
    DELETE FROM `irakasgaiak` WHERE id = '2' AND ikasle_id = '1';
    */
    $mysql = new mysqli("localhost","root","","ikasleak");
if ($mysql->connect_errno) {
    echo $mysql->connect_errno . " " . $mysql->connect_error;
}
if (!($sentence = $mysql->prepare("DELETE FROM irakasgaiak WHERE id=? AND ikasle_id=?;"))) {
    echo "Error." . $mysql->connect_errno . " " . $mysql->connect_error;
}
if (!$sentence->bind_param("ii", $id, $ikasleid)) {
     echo "Parametroen estekatzea gaizki atera da: (" . $sentence->errno . ") " . $sentence->error;
    }
    
    if (!$sentence->execute()) {
        echo "Akatsa exekuzioan: (" . $sentence->errno . ") " . $sentence->error;
    }
$sentence->close();
//echo '<a href="IkasgaiaEzabatu.php?id=' . $row['id'] . '">ezabatu</a>'; if (isset($_GET['id']) && isset($_GET['id2']))
header("Location: irakasgaienTaula.php?id=$id");
} else {
    # code...
    ?>
    <!--br>
    <a href="irakasgaienTaula.php?id=$ikasleid">itzuli</a-->
    
    <?php
    $id = $_GET['id'];
    $ikasleid = $_GET['ikasle_id'];
    echo '<p>$id</p>';
    echo '<p>$ikasleid</p>';
    echo '<br>';
    echo '<a href="irakasgaienTaula.php?id=$ikasleid">itzuli</a>';
    /*
    1 1 Geologia
    2 1 Quimika
    3 2 Economia
    4 1 Teknologia
    5 2 Historia
    6 2 FOL
    7 2 G.E
    8 1 Filosofia
    9 1 Hizkuntza
    echo("<br><p placeholder="id"></p><br>");
    echo("<br><p placeholder="ikasle_id"></p><br>");
    echo("<br><p placeholder="irakasgaia"></p><br>");
    ?id='$id'
    /*?>
    <!--br>
    <a href="irakasgaienTaula.php?id=$id">itzuli</a-->
    <?php*/
}
?>