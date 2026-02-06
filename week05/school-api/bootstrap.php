<?php
error_reporting(E_ALL & ~E_DEPRECATED);

require __DIR__ . '/src/System/DatabaseConnector.php';

use Src\System\DatabaseConnector;

$dbConnection = (new DatabaseConnector())->getConnection();