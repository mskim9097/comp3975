<?php
namespace Src\System;

class DatabaseConnector {
    private $dbConnection = null;

    public function __construct() {
        $this->dbConnection = new \SQLite3(__DIR__ . '/../../school1.db');
    }

    public function getConnection() {
        return $this->dbConnection;
    }
}