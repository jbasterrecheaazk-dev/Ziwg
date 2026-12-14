<?php
/*
$id = $_GET['id'];
$mysql = new mysqli("localhost","root","","ikasleak");
$emaitza = $mysql->query("SELECT * FROM irakasgaiak WHERE ikasle_id=" . $id . ";");
//$emaitza = $mysql->query("select * from ikasleak where id=" .$id);
$erab = $emaitza->fetch_assoc();
$mysql->close();
*/
?>
<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Page Title</title>
    <link rel='stylesheet' href='main.css'>
</head>
<body>

    <form action="../controlador/irakasgaiak_controller.php">
        <input type="text" name="ikasle_id" placeholder="ikasle_id" value="<?=$id = $_GET['id']?>">
        <input type="text" name="irakasgaia" placeholder="irakasgaia">
        <input type="submit" value="Gorde">
    </form>
    
    <!--
    <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Pariatur, veniam modi. Dicta dolore ullam fugiat. Temporibus placeat harum et tempora autem nostrum molestiae repudiandae dolore aliquam, aspernatur a vero ipsam.</p>
    -->
</body>
</html>