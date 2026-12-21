<?php

//require_once __DIR__ . '/../models/MAdibidea.php';

//use Model\MAdibidea;

class CAdibidea
{
    public static function TaulaErakutsi() {
    require_once("../Azterketa_1_ebal_etxegabetzeak - berreskurapena/models/MAdibidea.php");
    $Auziak = new MAdibidea();
    $data = $Auziak->emanZerbait();
    require_once("../Azterketa_1_ebal_etxegabetzeak - berreskurapena/views/VAdibideaEmanZerbait.php");
    }
    public static function DatuakOsatu() {
       //if (isset($_GET['id'])) {
            //$id = $_GET['id'];
            require_once '../db/db.php';
            DB::LortuDatuak();
            $emaitza = $_GET['emaitza'];
        //}
    }
    /*
    private $model;
    public function __construct() {
        $this->model = new MAdibidea();
    }
    public function emanZerbait($id) {
        $emaitza = $this->model->emanZerbait($id);
        require_once __DIR__ . '/../views/VAdibideaEmanZerbait.php';
    }
    */
}