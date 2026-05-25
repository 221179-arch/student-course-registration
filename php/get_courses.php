<?php

require "../config/db.php";

header("Content-Type: application/json");

$sql = "SELECT id, course_code, course_title, description, credit_hours, capacity, registered_students FROM courses";

$stmt = $conn->prepare($sql);

$stmt->execute();

$result = $stmt->get_result();

$courses = array();

while ($row = $result->fetch_assoc()) {

    $remaining_seats = $row["capacity"] - $row["registered_students"];

    $courses[] = array(
        "id" => $row["id"],
        "course_code" => $row["course_code"],
        "course_title" => $row["course_title"],
        "description" => $row["description"],
        "credit_hours" => $row["credit_hours"],
        "capacity" => $row["capacity"],
        "registered_students" => $row["registered_students"],
        "remaining_seats" => $remaining_seats
    );
}

echo json_encode($courses);

?>
