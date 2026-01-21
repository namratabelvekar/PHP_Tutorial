<?php
// Define the associative array
$stud = [
    "Name" => "Namrata",
    "Role" => "Student",
    "Location" => "Kolhapur",
  
];
?>

<!DOCTYPE html>
<html>
<body>

    <h2>Student Profile</h2>

    <ul>
        <?php foreach ($stud as $key => $value): ?>
            <li>
                <strong><?php echo $key; ?>:</strong> <?php echo $value; ?>
            </li>
        <?php endforeach; ?>
    </ul>

</body>
</html>