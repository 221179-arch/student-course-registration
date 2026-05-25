<?php

session_start();

require "../config/db.php";

header("Content-Type: application/json");

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    echo json_encode([]);
    exit();
}

$sql = "
    SELECT 
        course_prerequisites.id,
        c1.course_code AS course_code,
        c1.course_title AS course_title,
        c2.course_code AS prerequisite_code,
        c2.course_title AS prerequisite_title
    FROM course_prerequisites
    INNER JOIN courses c1
    ON course_prerequisites.course_id = c1.id
    INNER JOIN courses c2
    ON course_prerequisites.prerequisite_course_id = c2.id
";

$stmt = $conn->prepare($sql);

$stmt->execute();

$result = $stmt->get_result();

$rules = array();

while ($row = $result->fetch_assoc()) {
    $rules[] = $row;
}

echo json_encode($rules);

?>
