<?php

require_once __DIR__ . '/../config/database.php';

class DatabaseConnection {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function getConnection() {
        return $this->db;
    }
}