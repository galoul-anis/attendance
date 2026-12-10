<?php
// Nazim Fridjat
require_once("db.php");

$username = $_POST["username"];
$email = $_POST["email"];
$password = $_POST["password"];
$confirmPassword = $_POST["confirm_password"];
$role = $_POST["role"];

if (empty($username) || empty($email) || empty($password) || empty($confirmPassword) || empty($role)) {
    echo "<p>Error: all fields are required. <a href=\"signup.html\">Go back</a></p>";
} elseif ($password != $confirmPassword) {
    echo "<p>Error: the two passwords do not match. <a href=\"signup.html\">Go back</a></p>";
} else {
    $username = mysqli_real_escape_string($dbLocalhost, $username);
    $email = mysqli_real_escape_string($dbLocalhost, $email);
    $role = mysqli_real_escape_string($dbLocalhost, $role);

    // check if the username is already taken
    $sql = "SELECT user_id FROM user_account WHERE username = '$username'";
    $result = mysqli_query($dbLocalhost, $sql) or die("Query failed: " . mysqli_error($dbLocalhost));

    if (mysqli_num_rows($result) > 0) {
        echo "<p>Error: this username is already taken. <a href=\"signup.html\">Go back</a></p>";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO user_account (username, password, email, role)
                VALUES ('$username', '$hash', '$email', '$role')";

        if (mysqli_query($dbLocalhost, $sql)) {
            echo "<p>Account created successfully. <a href=\"login.php\">Log in</a></p>";
        } else {
            echo "<p>Error: " . mysqli_error($dbLocalhost) . " <a href=\"signup.html\">Go back</a></p>";
        }
    }
}

mysqli_close($dbLocalhost);
?>
