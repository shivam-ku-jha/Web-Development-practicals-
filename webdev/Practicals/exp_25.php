<?php
    // Create a PHP login system using sessions and cookies, with student management features.
    session_start();

    $validUsername = "admin";
    $validPassword = "admin123";

    if (($_SERVER["REQUEST_METHOD"] ?? "GET") === "POST") {
        $action = $_POST["action"] ?? "";

        if ($action === "login") {
            $username = trim($_POST["username"] ?? "");
            $password = $_POST["password"] ?? "";

            if ($username === $validUsername && $password === $validPassword) {
                session_regenerate_id(true);
                $_SESSION["username"] = $username;
                $_SESSION["students"] = $_SESSION["students"] ?? [];
                setcookie("last_login", $username, time() + 3600, "/");
                header("Location: exp_25.php");
                exit;
            }

            $errorMessage = "Incorrect username or password.";
        } elseif ($action === "add_student" && isset($_SESSION["username"])) {
            $studentName = trim($_POST["student_name"] ?? "");
            $studentCourse = trim($_POST["student_course"] ?? "");

            if ($studentName !== "" && $studentCourse !== "") {
                $_SESSION["students"][] = [
                    "id" => bin2hex(random_bytes(4)),
                    "name" => $studentName,
                    "course" => $studentCourse
                ];
            }
            header("Location: exp_25.php");
            exit;
        } elseif ($action === "delete_student" && isset($_SESSION["username"])) {
            $studentId = $_POST["student_id"] ?? "";
            $_SESSION["students"] = array_values(array_filter(
                $_SESSION["students"] ?? [],
                function ($student) use ($studentId) {
                    return $student["id"] !== $studentId;
                }
            ));
            header("Location: exp_25.php");
            exit;
        } elseif ($action === "logout") {
            $_SESSION = [];
            session_destroy();
            setcookie("last_login", "", time() - 3600, "/");
            header("Location: exp_25.php");
            exit;
        }
    }

    $isLoggedIn = isset($_SESSION["username"]);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>
</head>
<body>
    <h2>Student Management System</h2>
    <?php if (!$isLoggedIn): ?>
        <h3>Login</h3>
        <?php if (isset($errorMessage)): ?>
            <p><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, "UTF-8"); ?></p>
        <?php endif; ?>
        <form method="post" action="">
            <input type="hidden" name="action" value="login">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            <br><br>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <br><br>
            <button type="submit">Login</button>
        </form>
        <p>Demo login: admin / admin123</p>
    <?php else: ?>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION["username"], ENT_QUOTES, "UTF-8"); ?>.</p>
        <p>Session login and last-login cookie are active.</p>

        <h3>Add Student</h3>
        <form method="post" action="">
            <input type="hidden" name="action" value="add_student">
            <label for="student_name">Name:</label>
            <input type="text" id="student_name" name="student_name" required>
            <label for="student_course">Course:</label>
            <input type="text" id="student_course" name="student_course" required>
            <button type="submit">Add Student</button>
        </form>

        <h3>Student Records</h3>
        <?php if (empty($_SESSION["students"])): ?>
            <p>No student records yet.</p>
        <?php else: ?>
            <table border="1" cellpadding="6">
                <tr><th>Name</th><th>Course</th><th>Action</th></tr>
                <?php foreach ($_SESSION["students"] as $student): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($student["name"], ENT_QUOTES, "UTF-8"); ?></td>
                        <td><?php echo htmlspecialchars($student["course"], ENT_QUOTES, "UTF-8"); ?></td>
                        <td>
                            <form method="post" action="">
                                <input type="hidden" name="action" value="delete_student">
                                <input type="hidden" name="student_id" value="<?php echo htmlspecialchars($student["id"], ENT_QUOTES, "UTF-8"); ?>">
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>

        <form method="post" action="">
            <input type="hidden" name="action" value="logout">
            <button type="submit">Logout</button>
        </form>
    <?php endif; ?>
</body>
</html>
