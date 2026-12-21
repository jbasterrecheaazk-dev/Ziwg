<?php
/*namespace Model;
use DB;*/ 
class MAdibidea {
    private $db;
    private $MAdibidea;
    public function __construct() {
        $this->db = DB::konexioa();
        $this->MAdibidea=array();
    }
    public function emanZerbait() {
        $sql = "SELECT * FROM `auziak` WHERE 1;";
        $sentencia = $this->db->query($sql);
        while ($line=$sentencia->fetch_assoc()) {
            $this->MAdibidea[]=$line;
        }
        return $this->MAdibidea;
        /*
        $sentencia->bind_param("i", $id);
        $sentencia->execute();
        $sentencia->close();
        return true;
        */
    }
}