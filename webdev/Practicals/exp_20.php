<!-- Write a PHP program to demonstrate control statements, loops, arrays, and functions. -->
<!DOCTYPE html>
<html>
<head>
    <title>PHP Control Statements, Loops, Arrays and Functions</title>
</head>
<body>
    <h2>PHP Control Statements, Loops, Arrays and Functions</h2>
    <?php
        $marks = 78;

        if ($marks >= 40) {
            echo "<p>Control statement: Passed with $marks marks.</p>";
        } else {
            echo "<p>Control statement: Failed with $marks marks.</p>";
        }

        $day = 3;
        switch ($day) {
            case 1:
                $dayName = "Monday";
                break;
            case 2:
                $dayName = "Tuesday";
                break;
            case 3:
                $dayName = "Wednesday";
                break;
            default:
                $dayName = "Another day";
        }
        echo "<p>Switch statement: $dayName</p>";

        echo "<p>For loop: ";
        for ($number = 1; $number <= 5; $number++) {
            echo "$number ";
        }
        echo "</p>";

        $count = 1;
        echo "<p>While loop: ";
        while ($count <= 3) {
            echo "$count ";
            $count++;
        }
        echo "</p>";

        $subjects = ["HTML", "CSS", "PHP"];
        echo "<p>Array values: ";
        foreach ($subjects as $subject) {
            echo htmlspecialchars($subject, ENT_QUOTES, "UTF-8") . " ";
        }
        echo "</p>";

        function calculateTotal($first, $second)
        {
            return $first + $second;
        }

        echo "<p>Function result: " . calculateTotal(25, 35) . "</p>";
    ?>
</body>
</html>
