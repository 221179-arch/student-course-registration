<?php

session_start();

require "../config/db.php";

header("Content-Type: application/json");

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "student") {
    echo json_encode([
        "status" => "error",
        "message" => "Please login first."
    ]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_id = $_SESSION["user_id"];
    $registration_id = $_POST["registration_id"];

    // Get the course id before deleting the registration
    $get_course = $conn->prepare("
        SELECT course_id 
        FROM registrations 
        WHERE id = ? AND student_id = ?
    ");

    $get_course->bind_param("ii", $registration_id, $student_id);

    $get_course->execute();

    $course_result = $get_course->get_result();

    if ($course_result->num_rows == 0) {
        echo json_encode([
            "status" => "error",
            "message" => "Registration not found."
        ]);
        exit();
    }

    $registration = $course_result->fetch_assoc();

    $course_id = $registration["course_id"];

    // Delete the registration
    $delete_registration = $conn->prepare("
        DELETE FROM registrations 
        WHERE id = ? AND student_id = ?
    ");

    $delete_registration->bind_param("ii", $registration_id, $student_id);

    if ($delete_registration->execute()) {

        // Reduce registered students count
        $update_course = $conn->prepare("
            UPDATE courses 
            SET registered_students = registered_students - 1 
            WHERE id = ? AND registered_students > 0
        ");

        $update_course->bind_param("i", $course_id);

        $update_course->execute();

        echo json_encode([
            "status" => "success",
            "message" => "Course dropped successfully."
        ]);

    } else {

        echo json_encode([
            "status" => "error",
            "message" => "Drop course failed."
        ]);
    }

} else {

    echo json_encode([
        "status" => "error",
        "message" => "Invalid request."
    ]);
}

?>
