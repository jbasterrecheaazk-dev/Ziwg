<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Page Title</title>
    <link rel='stylesheet' href='main.css'>
</head>
<body>
    <form action="<?php require("../controlador/ikasleak_controller.php");
        Controladorea::Gehitu()?>">
    <!--form action="../db/gehitu.php"-->
        <input type="text" name="izena" placeholder="izena">
        <input type="text" name="email" placeholder="email">
        <input type="submit" value="Gorde">
        <!--?php
        action="<?php
        //action="../controlador/ikasleak_controller.php"
        //echo '<form action="../controlador/ikasleak_controller.php">';
        //echo '<input type="text" name="izena" placeholder="izena">';
        //echo ' - ';
        //echo '<input type="text" name="email" placeholder="email">';
        //echo '<br>';
        //echo ' - ';
        //echo '<input type="submit" value="Gorde">';
        //echo '<br>';
        //echo '</form>';
        //Controladorea::GehituDatuak();
        ?>"
        
        ?-->
    </form>
    <!--
    <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Pariatur, veniam modi. Dicta dolore ullam fugiat. Temporibus placeat harum et tempora autem nostrum molestiae repudiandae dolore aliquam, aspernatur a vero ipsam.</p>
    -->
    <br>
    <a href="../index.php">itzuli</a>
</body>
</html>