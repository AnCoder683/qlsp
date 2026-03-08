<?php

require_once __DIR__ . '/../config/connect.php';

class BaseRepository {

    protected $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

}