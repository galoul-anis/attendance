<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="form-page">
    <!-- Nazim Fridjat -->
    <form class="box" action="check_login.php" method="post">
        <h1>Login</h1>

        <?php
        if (isset($_GET["error"])) {
            echo "<p class=\"error\">Wrong username or password.</p>";
        }
        ?>

        <label for="username">Username</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <input type="submit" value="Submit">
        <p>No account yet? <a href="signup.html">Sign up</a></p>
    </form>
</body>
</html>
