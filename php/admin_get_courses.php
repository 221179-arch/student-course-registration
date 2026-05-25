<?php

session_start();

require "../config/db.php";

header("Content-Type: application/json");

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    echo json_encode([]);
    exit();
}

$sql = "SELECT id, course_code, course_title, description, credit_hours, capacity, registered_students FROM courses";

$stmt = $conn->prepare($sql);

$stmt->execute();

$result = $stmt->get_result();

$courses = array();

while ($row = $result->fetch_assoc()) {
    $courses[] = $row;
}

echo json_encode($courses);

?>
