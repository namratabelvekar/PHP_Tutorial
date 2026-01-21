<!DOCTYPE html>
<html>
<head>
    <title>PHP Function Example</title>
</head>
<body>

<h2>Student Result</h2>

<form method="post">
    Name: <input type="text" name="name" required><br><br>
    Marks: <input type="number" name="marks" required><br><br>
    <input type="submit" name="submit" value="Check Result">
</form>

<?php
// PHP function
function checkResult($marks) {
    if ($marks >= 50) {
        return "Pass";
    } else {
        return "Fail";
    }
}

// Execute after form submit
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $marks = $_POST['marks'];

    $result = checkResult($marks);

    echo "<h3>Name: $name</h3>";
    echo "<h3>Marks: $marks</h3>";
    echo "<h3>Result: $result</h3>";
}
?>

</body>
</html>
