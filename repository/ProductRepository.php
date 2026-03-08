<?php

require_once __DIR__ . '/../core/BaseRepository.php';

class ProductRepository extends BaseRepository {

    public function getAll() {

        $stmt = $this->conn->query("SELECT * FROM sanpham");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    }

    public function findById($id) {

        $stmt = $this->conn->prepare(
            "SELECT * FROM sanpham WHERE id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

}