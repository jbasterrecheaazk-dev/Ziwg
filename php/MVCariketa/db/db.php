<?php

class connect{
    public static function conexioa() {
        $mysql = new mysqli("localhost","root","","ikasleak");
        $mysql -> query("SET NAMES 'utf8'");
        return $mysql;
    }
}

/*
class db {
    
    public static function conectar(): void {
        if (isset($_GET['action']) && $_GET['action'] === 'ikasleak') {
            $Ikasleak_controller = new ikasleak_controller();
            $Ikasleak_controller->index();
            exit;
        }
        require("vista/Taula.php");
        
        $mysql = new mysqli("localhost","root","","ikasleak");
        $mysql -> query("SET NAMES 'utf8'");
        return $mysql;
        
    }
}
    */
?>