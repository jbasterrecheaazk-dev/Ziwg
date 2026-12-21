<?php
    class DB{
        public static function konexioa(){
            // Datu-baserako konexioa ireki eta itzuli
            $konexioa=new mysqli("localhost", "root", "", "etxegabetzeak");
            $konexioa->query("SET NAMES 'utf8'");
            return $konexioa;
        }
        public static function LortuDatuak(){
            $mysql = new mysqli("localhost","root","","etxegabetzeak");
        $emaitza = $mysql->query("SELECT `id_auzia`, `kaltetutako_familia`, `hiria` FROM `auziak` WHERE 1;");
        //$erab = $emaitza->fetch_assoc();
        return $emaitza;
        $mysql->close();
        }
    }
?>
