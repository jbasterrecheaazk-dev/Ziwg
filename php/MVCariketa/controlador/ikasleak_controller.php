<?php
class Controladorea {
    public static function Ezabatu() {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            require_once '../db/db.php';
            connect::EzabatuAldatzekoDatuak();
        }
        /*echo '<p>ggg</p>';*/
        header("Location: ../index.php");
    }
    public static function TaulaOsatu() {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            require_once '../db/db.php';
            connect::LortuAldatzekoDatuak();
            //$erab = $_GET['id'];
            //$emaitza = isset($_GET['izena']);
            //$emaitza = isset($_GET['email']);
            /*$mysql = new mysqli("localhost","root","","ikasleak");
            $emaitza = $mysql->query("SELECT * FROM ikasleak WHERE id=" . $id . ";");
            $erab = $emaitza->fetch_assoc();
            $mysql->close();*/
            //header("Location: ../vista/aldatuDatuak.php");
        }
    }
    public static function Taula() {
        require_once("modeloa/ikasleak.php");
    //require_once '../Ziwg/php/MVCariketa/modeloa/ikasleak.php';
    $ikas = new ikasleak();
    $data = $ikas->get_ikasleak();
    require_once("vista/Taula.php");
    }
    public static function Gehitu() {
        if (isset($_GET['izena']) && isset($_GET['email'])) {
    $izena = $_GET['izena'];
    $email = $_GET['email'];
    require_once __DIR__ . '/../db/db.php';
    connect::GehituDatuak();
    
    header("Location: ../index.php");
        }
    }
    public static function Aldatu() {
        if (isset($_GET['id']) && isset($_GET['izena']) && isset($_GET['email'])) {
    $id = $_GET['id'];
    $izena = $_GET['izena'];
    $email = $_GET['email'];
    require_once __DIR__ . '/../db/db.php';
    connect::AldatuDatuak();
    
    header("Location: ../index.php");
        }
    }
}

/*
if (isset($_GET['izena']) && isset($_GET['email'])) {
    $izena = $_GET['izena'];
    $email = $_GET['email'];
    require_once __DIR__ . '/../db/db.php';
    connect::GehituDatuak();
    
header("Location: ../index.php");
} else {
    //require_once("../php/MVCariketa/modeloa/ikasleak.php");
    require_once("modeloa/ikasleak.php");
    //require_once '../Ziwg/php/MVCariketa/modeloa/ikasleak.php';
    $ikas = new ikasleak();
    $data = $ikas->get_ikasleak();
    require_once("vista/Taula.php");
    }
    class Controladorea {

public static function TaulaOsatu() {

if (isset($_GET['id']) === '1') {
    echo "fff";
    
    public static function conexioa() {
        $mysql = new mysqli("localhost","root","","ikasleak");
        $mysql -> query("SET NAMES 'utf8'");
        return $mysql;
    }
} 
}*/

//public static function GehituDatuak() {
    //connect::GehituDatuak();
    /*$mysql = new mysqli("localhost","root","","ikasleak");
    $_GET[$izena], $_GET[$email]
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
*/
    /*else {
            echo("<br>Parametroetan akatsa<br>");
        }*/
//}
//}
/*public static function bideratu(): void {
        if (isset($_GET['action']) && $_GET['action'] === 'produktuak') {
            $produktuakController = new ProduktuakController();
            $produktuakController->index();
            exit;
        }
    }*/
/*
require_once("vista/irakasgaiak.php");
$ikastaro = new irakasgaiak();

require_once("modeloa\ikasleak_model.php");
class ikasleak_controller {
    public function index(): void {
        $ikasleak = Ikaslea::guztiak();
        require("vista/Taula.php");
    }
}

$ikas = new ikasleak_model();
$data = $ikas -> get_ikasleak();
require_once("vista/Taula.php");
*/
?>