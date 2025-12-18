<?php
require_once "Motor.php";
$m = new Motor();
$m->delete($_GET['id']);
header("Location:index.php");
