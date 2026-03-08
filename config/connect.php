<?php

class Database {

    private static $conn = null;

    public static function getConnection() {

        if (self::$conn === null) {

            $host = "localhost";
            $dbname = "test";
            $user = "root";
            $password = "1";

            try {

                self::$conn = new PDO(
                    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                    $user,
                    $password
                );

                self::$conn->setAttribute(
                    PDO::ATTR_ERRMODE,
                    PDO::ERRMODE_EXCEPTION
                );

            } catch (PDOException $e) {

                die("Connection failed: " . $e->getMessage());

            }

        }

        return self::$conn;
    }
}