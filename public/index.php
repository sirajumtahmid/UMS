<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controller/TaskController.php';

$controller = new TaskController($pdo);
$controller->handleRequest();


 echo "Index is working!"; 

?>