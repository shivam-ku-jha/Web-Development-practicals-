<!-- Write a PHP program to demonstrate form handling using both GET and POST methods. -->
<!DOCTYPE html>
<html>
<head>
    <title>PHP GET and POST Forms</title>
</head>
<body>
    <h2>PHP Forms Using GET and POST</h2>

    <h3>GET Method</h3>
    <form method="get" action="">
        <label for="get_name">Name:</label>
        <input type="text" id="get_name" name="get_name" required>
        <button type="submit">Submit with GET</button>
    </form>

    <?php
        if (isset($_GET["get_name"])) {
            $getName = trim($_GET["get_name"]);
            if ($getName !== "") {
                echo "<p>GET response: Hello, " . htmlspecialchars($getName, ENT_QUOTES, "UTF-8") . ".</p>";
            }
        }
    ?>

    <h3>POST Method</h3>
    <form method="post" action="">
        <label for="post_name">Name:</label>
        <input type="text" id="post_name" name="post_name" required>
        <button type="submit">Submit with POST</button>
    </form>

    <?php
        if (isset($_POST["post_name"])) {
            $postName = trim($_POST["post_name"]);
            if ($postName !== "") {
                echo "<p>POST response: Hello, " . htmlspecialchars($postName, ENT_QUOTES, "UTF-8") . ".</p>";
            }
        }
    ?>
</body>
</html>
