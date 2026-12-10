<?php
// Anis Galloul
session_start();

// only a logged-in professor can save the attendance
if (!isset($_SESSION["user_id"]) || !isset($_SESSION["role"]) || $_SESSION["role"] != "prof") {
    echo "Error: you are not allowed to do this.";
    exit();
}

require_once("db.php");

$studentId = mysqli_real_escape_string($dbLocalhost, $_POST["student_id"]);
$sessionNumber = (int) $_POST["session_number"];
$present = (int) $_POST["present"];
$participated = (int) $_POST["participated"];

$sql = "SELECT id FROM attendance_record
        WHERE student_id = '$studentId' AND session_number = $sessionNumber";
$result = mysqli_query($dbLocalhost, $sql) or die("Error: " . mysqli_error($dbLocalhost));

if (mysqli_num_rows($result) > 0) {
    $sql = "UPDATE attendance_record
            SET present = $present, participated = $participated
            WHERE student_id = '$studentId' AND session_number = $sessionNumber";
} else {
    $sql = "INSERT INTO attendance_record (student_id, session_number, present, participated)
            VALUES ('$studentId', $sessionNumber, $present, $participated)";
}

if (mysqli_query($dbLocalhost, $sql)) {
    echo "Saved for student " . htmlspecialchars($studentId);
} else {
    echo "Error: " . mysqli_error($dbLocalhost);
}

mysqli_close($dbLocalhost);
?>
