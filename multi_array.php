<?php
$products = [
    ["name" => "Laptop", "price" => 899, "stock" => 5],
    ["name" => "Phone", "price" => 499, "stock" => 12],
    ["name" => "Tablet", "price" => 299, "stock" => 0]
];
?>

<!DOCTYPE html>
<html>
<body>
    <h2>Inventory</h2>
    <table border="1">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?php echo $product['name']; ?></td>
                    <td>$<?php echo $product['price']; ?></td>
                    <td><?php echo $product['stock'] > 0 ? $product['stock'] : 'Out of Stock'; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>