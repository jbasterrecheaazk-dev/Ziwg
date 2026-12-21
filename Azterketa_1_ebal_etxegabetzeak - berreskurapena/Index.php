<?php
require_once("db/db.php");
require_once("controllers/CAdibidea.php");
DB::konexioa();
CAdibidea::TaulaErakutsi();
?>