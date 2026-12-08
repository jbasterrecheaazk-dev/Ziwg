<?php
$id = $_GET['id'];
require_once("modeloa/irakasgaiak.php");
$ira = new irakasgaiak();
$data = $ira->get_irakasgaiak($id);
require_once("vista/irakasgaienTaula.php");
//?id=' . $id . '
?>