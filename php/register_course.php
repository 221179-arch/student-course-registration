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
    $course_id = $_POST["course_id"];

    // Check duplicate registration
    $check_duplicate = $conn->prepare("SELECT id FROM registrations WHERE student_id = ? AND course_id = ?");
    $check_duplicate->bind_param("ii", $student_id, $course_id);
    $check_duplicate->execute();
    $duplicate_result = $check_duplicate->get_result();

    if ($duplicate_result->num_rows > 0) {
        echo json_encode([
            "status" => "error",
            "message" => "You are already registered in this course."
        ]);
        exit();
    }

    // Check course capacity
    $check_capacity = $conn->prepare("SELECT capacity, registered_students FROM courses WHERE id = ?");
    $check_capacity->bind_param("i", $course_id);
    $check_capacity->execute();
    $capacity_result = $check_capacity->get_result();

    if ($capacity_result->num_rows == 0) {
        echo json_encode([
            "status" => "error",
            "message" => "Course not found."
        ]);
        exit();
    }

    $course = $capacity_result->fetch_assoc();

    if ($course["registered_students"] >= $course["capacity"]) {
        echo json_encode([
            "status" => "error",
            "message" => "This course is full."
        ]);
        exit();
    }

    // Check prerequisites
    $check_prerequisite = $conn->prepare("
        SELECT prerequisite_course_id 
        FROM course_prerequisites 
        WHERE course_id = ?
    ");
    $check_prerequisite->bind_param("i", $course_id);
    $check_prerequisite->execute();
    $prerequisite_result = $check_prerequisite->get_result();

    while ($prerequisite = $prerequisite_result->fetch_assoc()) {

        $prerequisite_course_id = $prerequisite["prerequisite_course_id"];

        $check_completed = $conn->prepare("
            SELECT id 
            FROM completed_courses 
            WHERE student_id = ? AND course_id = ?
        ");
        $check_completed->bind_param("ii", $student_id, $prerequisite_course_id);
        $check_completed->execute();
        $completed_result = $check_completed->get_result();

        if ($completed_result->num_rows == 0) {
            echo json_encode([
                "status" => "error",
                "message" => "You did not complete the required prerequisite course."
            ]);
            exit();
        }
    }

    // Insert registration
    $insert_registration = $conn->prepare("
        INSERT INTO registrations (student_id, course_id) 
        VALUES (?, ?)
    ");
    $insert_registration->bind_param("ii", $student_id, $course_id);

    if ($insert_registration->execute()) {

        // Increase registered students count
        $update_course = $conn->prepare("
            UPDATE courses 
            SET registered_students = registered_students + 1 
            WHERE id = ?
        ");
        $update_course->bind_param("i", $course_id);
        $update_course->execute();

        echo json_encode([
            "status" => "success",
            "message" => "Course registered successfully."
        ]);

    } else {

        echo json_encode([
            "status" => "error",
            "message" => "Registration failed."
        ]);
    }

} else {

    echo json_encode([
        "status" => "error",
        "message" => "Invalid request."
    ]);
}

?>
