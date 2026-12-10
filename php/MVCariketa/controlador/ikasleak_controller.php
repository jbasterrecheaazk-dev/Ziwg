<?php




if (isset($_GET['value']) === '1') {
    echo "fff";
    /*
    public static function conexioa() {
        $mysql = new mysqli("localhost","root","","ikasleak");
        $mysql -> query("SET NAMES 'utf8'");
        return $mysql;
    }*/
} else {
    require_once("modeloa/ikasleak.php");
$ikas = new ikasleak();
$data = $ikas->get_ikasleak();
require_once("vista/Taula.php");
}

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