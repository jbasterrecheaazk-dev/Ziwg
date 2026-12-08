<?php

class irakasgaiak {
    private $db;
    private $irakasgaiak;
    public function __construct(){
        $this->db=connect::conexioa();
        $this->irakasgaiak=array();
    }
    public function get_irakasgaiak(){
        $consulta=$this->db->query("SELECT * FROM irakasgaiak;");
        while ($line=$consulta->fetch_assoc()) {
            $this->irakasgaiak[]=$line;
        }
        return $this->irakasgaiak;
    }
}
    /*
    public static function ikasleZerrenda(): array {
        return ['id', 'izena', 'email'];
    }
    id izena email
    private $db;
    private $ikasleak;

    public function __constructor(){
        $this->db=Connect::conectar();
        $this->ikasleak=array();

        //https://victorroblesweb.es/2013/11/18/tutorial-mvc-en-php-nativo/
    }
    public function get_ikasleak() {
        //$result = $mysql-> query("SELECT * FROM `ikasleak`;");
        $consulta = $db-> query("SELECT * FROM `ikasleak`;");
        while ($line = $consulta -> fetch_assoc()) {
            $this->ikasleak[]=$line;
        }
        return $this->ikasleak;
    }
}
    */
?>