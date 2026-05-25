<?php

session_start();

require "../config/db.php";

header("Content-Type: application/json");

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    echo json_encode([
        "status" => "error",
        "message" => "Please login as administrator first."
    ]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $course_id = $_POST["course_id"];

    if ($course_id == "") {
        echo json_encode([
            "status" => "error",
            "message" => "Invalid course."
        ]);
        exit();
    }

    // Delete related prerequisite rules first
    $delete_prerequisites = $conn->prepare("
        DELETE FROM course_prerequisites
        WHERE course_id = ? OR prerequisite_course_id = ?
    ");
    $delete_prerequisites->bind_param("ii", $course_id, $course_id);
    $delete_prerequisites->execute();

    // Delete related registrations
    $delete_registrations = $conn->prepare("
        DELETE FROM registrations
        WHERE course_id = ?
    ");
    $delete_registrations->bind_param("i", $course_id);
    $delete_registrations->execute();

    // Delete related completed courses
    $delete_completed = $conn->prepare("
        DELETE FROM completed_courses
        WHERE course_id = ?
    ");
    $delete_completed->bind_param("i", $course_id);
    $delete_completed->execute();

    // Delete the course
    $delete_course = $conn->prepare("
        DELETE FROM courses
        WHERE id = ?
    ");
    $delete_course->bind_param("i", $course_id);

    if ($delete_course->execute()) {
        echo json_encode([
            "status" => "success",
            "message" => "Course deleted successfully."
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Course could not be deleted."
        ]);
    }

} else {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request."
    ]);
}

?>

