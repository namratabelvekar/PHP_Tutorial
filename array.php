<?php
// Define an indexed array
$fruits = ["Apple", "Banana", "Cherry", "Date","Mango"];
?>

<!DOCTYPE html>
<html>
<body>
    <h2>My Fruit List</h2>
    <ul>
        <?php foreach ($fruits as $fruit): ?>
            <li><?php echo $fruit; ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>