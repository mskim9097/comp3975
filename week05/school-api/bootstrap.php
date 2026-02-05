<?php
error_reporting(E_ALL & ~E_DEPRECATED);

require __DIR__ . '/vendor/autoload.php';

use Src\System\DatabaseConnector;

$dbConnection = (new DatabaseConnector())->getConnection();