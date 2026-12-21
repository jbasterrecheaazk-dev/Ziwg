<?php

class connect {
    public static function conexioa() {
        $mysql = new mysqli("localhost","root","","ikasleak");
        $mysql -> query("SET NAMES 'utf8'");
        return $mysql;
    }
    public static function GehituDatuak() {
        $izena = $_GET['izena'];
        $email = $_GET['email'];
        
        $mysql = new mysqli("localhost","root","","ikasleak");
        $mysql -> query("SET NAMES 'utf8'");

        if ($mysql->connect_errno) {
            echo $mysql->connect_errno . " " . $mysql->connect_error;
            }
            if (!($sentence = $mysql->prepare("INSERT INTO ikasleak(izena, email) VALUES (?, ?)"))) {
                echo "Error." . $mysql->connect_errno . " " . $mysql->connect_error;
                }
                if (!$sentence->bind_param("ss", $izena, $email)) {
                    echo "Error." . $sentence->connect_errno . " " . $sentence->connect_error;
                    }
                    if (!$sentence->execute()) {
                        echo "Akatsa exekuzioan: " . $sentence->connect_errno . " " . $sentence->connect_error;
                        }
                        $sentence->close();
                        return $mysql;
    }
    public static function GehituIkasgaia() {
        $ikasel_id = $_GET['ikasle_id'];
        $irakasgaia = $_GET['irakasgaia'];

        $mysql = new mysqli("localhost","root","","ikasleak");
        $mysql -> query("SET NAMES 'utf8'");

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
                        return $mysql;
    }
    public static function LortuAldatzekoDatuak(){
        $id = $_GET['id'];
        $mysql = new mysqli("localhost","root","","ikasleak");
        $emaitza = $mysql->query("SELECT * FROM ikasleak WHERE id=" . $id . ";");
        //$erab = $emaitza->fetch_assoc();
        return $emaitza;
        $mysql->close();
    }
    public static function AldatuDatuak() {
        $id = $_GET['id'];
        $izena = $_GET['izena'];
        $email = $_GET['email'];
        
        $mysql = new mysqli("localhost","root","","ikasleak");
        $mysql -> query("SET NAMES 'utf8'");

        if ($mysql->connect_errno) {
            echo $mysql->connect_errno . " " . $mysql->connect_error;
            }
            if (!($sentence = $mysql->prepare("UPDATE `ikasleak` SET izena=?,email=? WHERE id=" . $id . ";"))) {
                echo "Error." . $mysql->connect_errno . " " . $mysql->connect_error;
                }
                if (!$sentence->bind_param("ss", $izena, $email)) {
                    echo "Error." . $sentence->connect_errno . " " . $sentence->connect_error;
                    }
                    if (!$sentence->execute()) {
                        echo "Akatsa exekuzioan: " . $sentence->connect_errno . " " . $sentence->connect_error;
                        }
                        $sentence->close();
                        return $mysql;
    }
    public static function EzabatuAldatzekoDatuak(){
        $id = $_GET['id'];
        $mysql = new mysqli("localhost","root","","ikasleak");
        $emaitza = $mysql->query("DELETE FROM `ikasleak` WHERE id=" . $id . ";");
        //$erab = $emaitza->fetch_assoc();
        //return $emaitza;
        $mysql->close();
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