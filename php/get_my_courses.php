<?php

session_start();

require "../config/db.php";

header("Content-Type: application/json");

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "student") {
    echo json_encode([]);
    exit();
}

$student_id = $_SESSION["user_id"];

$sql = "
    SELECT 
        registrations.id AS registration_id,
        courses.course_code,
        courses.course_title,
        courses.credit_hours,
        registrations.registration_date
    FROM registrations
    INNER JOIN courses
    ON registrations.course_id = courses.id
    WHERE registrations.student_id = ?
";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $student_id);

$stmt->execute();

$result = $stmt->get_result();

$my_courses = array();

while ($row = $result->fetch_assoc()) {
    $my_courses[] = $row;
}

echo json_encode($my_courses);

?>
