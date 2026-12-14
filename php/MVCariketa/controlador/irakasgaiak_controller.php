<?php
if (isset($_GET['ikasle_id']) && isset($_GET['irakasgaia'])) {
    $ikasel_id = $_GET['ikasle_id'];
    $irakasgaia = $_GET['irakasgaia'];
    require_once __DIR__ . '/../db/db.php';
    connect::GehituIkasgaia();
    header("Location: ../irakasgaiak_index.php?id=$ikasel_id");
} else {
    $id = $_GET['id'];
require_once("modeloa/irakasgaiak.php");
$ira = new irakasgaiak();
$data = $ira->get_irakasgaiak($id);
require_once("vista/irakasgaienTaula.php");
}
?>