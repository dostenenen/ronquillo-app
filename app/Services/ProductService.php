<?php

namespace App\Services;

class ProductService
{
    // Initialize with default data here
    protected $products = [
        ['id' => 1, 'name' => 'Apple', 'category' => 'Fruit'],
        ['id' => 2, 'name' => 'Banana', 'category' => 'Fruit'],
        ['id' => 3, 'name' => 'Carrot', 'category' => 'Vegetable'],
    ];

    public function __construct() {
        // Constructor no longer needs to receive data
    }

    public function listProducts() {
        return $this->products; // Corrected: removed extra $
    }

    public function insert($product) {
        return $this->products[] = $product; // Corrected: removed extra $
    }
}