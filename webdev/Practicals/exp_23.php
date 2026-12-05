<!-- Write a PHP program to create a MySQL database and table, then perform CRUD operations. -->
<!DOCTYPE html>
<html>
<head>
    <title>MySQL CRUD Operations</title>
</head>
<body>
    <h2>MySQL Database and CRUD Operations</h2>
    <?php
        $connection = new PDO(
            "mysql:host=127.0.0.1;charset=utf8mb4",
            "root",
            "",
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        $connection->exec("CREATE DATABASE IF NOT EXISTS web_practicals");
        $connection->exec("USE web_practicals");
        $connection->exec(
            "CREATE TABLE IF NOT EXISTS students (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                course VARCHAR(100) NOT NULL
            )"
        );

        $insertStudent = $connection->prepare(
            "INSERT INTO students (name, course) VALUES (:name, :course)"
        );
        $insertStudent->execute([
            "name" => "Aarav Sharma",
            "course" => "Web Development"
        ]);
        $studentId = (int) $connection->lastInsertId();
        echo "<p>CREATE: Database and students table are ready.</p>";
        echo "<p>INSERT: Added student Aarav Sharma.</p>";

        $updateStudent = $connection->prepare(
            "UPDATE students SET course = :course WHERE id = :id"
        );
        $updateStudent->execute([
            "course" => "PHP and MySQL",
            "id" => $studentId
        ]);
        echo "<p>UPDATE: Changed the student's course to PHP and MySQL.</p>";

        $selectStudent = $connection->prepare(
            "SELECT id, name, course FROM students WHERE id = :id"
        );
        $selectStudent->execute(["id" => $studentId]);
        $student = $selectStudent->fetch(PDO::FETCH_ASSOC);
        echo "<p>READ: " . htmlspecialchars($student["name"], ENT_QUOTES, "UTF-8")
            . " - " . htmlspecialchars($student["course"], ENT_QUOTES, "UTF-8") . "</p>";

        $deleteStudent = $connection->prepare("DELETE FROM students WHERE id = :id");
        $deleteStudent->execute(["id" => $studentId]);
        echo "<p>DELETE: Removed the demonstration student.</p>";
    ?>
</body>
</html>
