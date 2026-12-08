<?php

require_once("modeloa/irakasgaiak.php");
$ira = new irakasgaiak();
$data = $ira->get_irakasgaiak();
require_once("vista/irakasgaienTaula.php");
?>