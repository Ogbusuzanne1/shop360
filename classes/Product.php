<?php

class Product {
    public function getallproducts($pdo){

    
    $sql = "SELECT * FROM products WHERE in_stock = 0";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $products;
    }
}

