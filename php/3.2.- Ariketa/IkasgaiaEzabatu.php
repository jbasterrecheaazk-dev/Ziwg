<?php
if (isset($_GET['id']) && isset($_GET['ikasle_id'])) {
    $id = $_GET['id'];
    $ikasle_id = $_GET['ikasle_id'];
    /*
    && isset($_GET['izena']) && isset($_GET['email'])
    $irakasgaia = $_GET['irakasgaia'];
    */
    $mysql = new mysqli("localhost","root","","ikasleak");
if ($mysql->connect_errno) {
    echo $mysql->connect_errno . " " . $mysql->connect_error;
}
if (!($sentence = $mysql->prepare("DELETE FROM irakasgaiak WHERE id=?"))) {
    echo "Error." . $mysql->connect_errno . " " . $mysql->connect_error;
}
if (!$sentence->bind_param("i", $id)) {
     echo "Parametroen estekatzea gaizki atera da: (" . $sentence->errno . ") " . $sentence->error;
    }
    
    if (!$sentence->execute()) {
        echo "Akatsa exekuzioan: (" . $sentence->errno . ") " . $sentence->error;
    }
$sentence->close();
header("Location: irakasgaienTaula.php?id=$id");
} else {
    ?>
    <br>
    <a href="irakasgaienTaula.php?id=$id">itzuli</a>
    <?php
    /*
    echo '<br>';
    echo '<a href="irakasgaienTaula.php?id=$id">itzuli</a>';
    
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