<?php

require_once 'config/db_connect.php';
require_once 'classes/product.php';

$productinstance = new product;
$products= $productinstance->getallproducts($pdo)

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>customer</title>
</head>
<body>
    
<table border="1">
    <tr>
        <thead>
        <th>PRODUCT NAME</th>
        <th>PRODUCT PRICE</th>
        <th>PRODUCT CATEGORY</th>
        <th>PRODUCT DESCRIPTION</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach($products as $product): ?>
        <tr>
            <td><?php echo $product['product_name']; ?></td>
            <td><?php echo $product['product_price']; ?></td>
            <td><?php echo $product['product_category']; ?></td>
            <td><?php echo $product['product_description']; ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>