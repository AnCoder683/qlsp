<?php

require_once __DIR__ . '/../core/BaseService.php';
require_once __DIR__ . '/../repository/ProductRepository.php';

class ProductService extends BaseService {

    private $repo;

    public function __construct() {
        $this->repo = new ProductRepository();
    }

    public function getAllProducts() {
        return $this->repo->getAll();
    }

    public function getProductById($id) {
        return $this->repo->findById($id);
    }

}