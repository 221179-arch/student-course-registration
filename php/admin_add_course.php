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

    $course_code = trim($_POST["course_code"]);
    $course_title = trim($_POST["course_title"]);
    $description = trim($_POST["description"]);
    $credit_hours = $_POST["credit_hours"];
    $capacity = $_POST["capacity"];
    $registered_students = $_POST["registered_students"];

    if ($course_code == "" || $course_title == "" || $description == "" || $credit_hours == "" || $capacity == "") {
        echo json_encode([
            "status" => "error",
            "message" => "Please fill all required fields."
        ]);
        exit();
    }

    $sql = "INSERT INTO courses 
            (course_code, course_title, description, credit_hours, capacity, registered_students)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssiii",
        $course_code,
        $course_title,
        $description,
        $credit_hours,
        $capacity,
        $registered_students
    );

    if ($stmt->execute()) {
        echo json_encode([
            "status" => "success",
            "message" => "Course saved successfully."
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Course could not be saved. The course code may already exist."
        ]);
    }

} else {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request."
    ]);
}

?>
