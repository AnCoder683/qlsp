<?php

require_once __DIR__ . '/../core/BaseController.php';
require_once __DIR__ . '/../services/ProductService.php';

class ProductController extends BaseController {

    private $service;

    public function __construct() {
        $this->service = new ProductService();
    }

    public function index() {

        $products = $this->service->getAllProducts();

        $this->view('products/index', compact('products'));
    }

    public function show($id) {

        $product = $this->service->getProductById($id);

        $this->view('products/show', compact('product'));
    }
}