<!-- Write a PHP program to connect to MySQL and display student records from a database. -->
<!DOCTYPE html>
<html>
<head>
    <title>Student Records from MySQL</title>
</head>
<body>
    <h2>Student Records</h2>
    <?php
        $connection = new PDO(
            "mysql:host=127.0.0.1;dbname=web_practicals;charset=utf8mb4",
            "root",
            "",
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        $connection->exec(
            "CREATE TABLE IF NOT EXISTS students (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                course VARCHAR(100) NOT NULL
            )"
        );

        $studentCount = (int) $connection->query("SELECT COUNT(*) FROM students")->fetchColumn();
        if ($studentCount === 0) {
            $connection->exec(
                "INSERT INTO students (name, course) VALUES
                    ('Aarav Sharma', 'Web Development'),
                    ('Diya Patel', 'Computer Science')"
            );
        }

        $students = $connection->query(
            "SELECT id, name, course FROM students ORDER BY id"
        )->fetchAll(PDO::FETCH_ASSOC);

        echo "<table border=\"1\" cellpadding=\"6\">";
        echo "<tr><th>ID</th><th>Name</th><th>Course</th></tr>";
        foreach ($students as $student) {
            echo "<tr>";
            echo "<td>" . (int) $student["id"] . "</td>";
            echo "<td>" . htmlspecialchars($student["name"], ENT_QUOTES, "UTF-8") . "</td>";
            echo "<td>" . htmlspecialchars($student["course"], ENT_QUOTES, "UTF-8") . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    ?>
</body>
</html>
