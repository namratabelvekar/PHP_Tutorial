<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Control Structures</title>
</head>
<body>

<div class="box">
    <h2>Student Result</h2>

    <!-- HTML FORM -->
    <form method="post">
        Name: <input type="text" name="name" required><br><br>
        Marks: <input type="number" name="marks" required><br><br>
        <input type="submit" name="submit" value="Submit">
    </form>
    <h3>Subjects</h3>
    <ul>
        <?php
        // FOREACH loop
        $subjects = ["OSCN", "DE", "SE", "DAVR"];

        foreach ($subjects as $subject) {
            echo "<li>$subject</li>";
        }
        ?>
    </ul>



    <?php
    if (isset($_POST['submit'])) {

        // Get input values
        $name = $_POST['name'];
        $marks = $_POST['marks'];

        // IF-ELSE control structure
        if ($marks >= 50) {
            $result = "Pass";
        } else {
            $result = "Fail";
        }

        // SWITCH control structure
        switch (true) {
            case ($marks >= 90):
                $grade = "A";
                break;
            case ($marks >= 75):
                $grade = "B";
                break;
            case ($marks >= 60):
                $grade = "C";
                break;
            default:
                $grade = "D";
        }

        // OUTPUT
        echo "<p><strong>Name:</strong> $name</p>";
        echo "<p><strong>Marks:</strong> $marks</p>";
        echo "<p><strong>Result:</strong> $result</p>";
        echo "<p><strong>Grade:</strong> $grade</p>";
    }
    ?>

    </div>

</body>
</html>
