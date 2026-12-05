<!-- Write a PHP program to write data to a file and read the data back. -->
<!DOCTYPE html>
<html>
<head>
    <title>PHP File Handling</title>
</head>
<body>
    <h2>PHP File Handling</h2>
    <?php
        $fileName = __DIR__ . DIRECTORY_SEPARATOR . "student.txt";
        $studentDetails = "Name: Shivam\nCourse: Web Development\n";
        $bytesWritten = file_put_contents($fileName, $studentDetails, LOCK_EX);

        if ($bytesWritten === false) {
            throw new RuntimeException("Unable to write to student.txt.");
        }

        $fileContents = file_get_contents($fileName);
        if ($fileContents === false) {
            throw new RuntimeException("Unable to read student.txt.");
        }

        echo "<p>Data written to student.txt and read back:</p>";
        echo "<pre>" . htmlspecialchars($fileContents, ENT_QUOTES, "UTF-8") . "</pre>";
    ?>
</body>
</html>
