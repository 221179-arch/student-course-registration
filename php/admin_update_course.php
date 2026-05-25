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
    $course_code = trim($_POST["course_code"]);
    $course_title = trim($_POST["course_title"]);
    $description = trim($_POST["description"]);
    $credit_hours = $_POST["credit_hours"];
    $capacity = $_POST["capacity"];
    $registered_students = $_POST["registered_students"];

    if ($course_id == "" || $course_code == "" || $course_title == "" || $description == "" || $credit_hours == "" || $capacity == "") {
        echo json_encode([
            "status" => "error",
            "message" => "Please fill all required fields."
        ]);
        exit();
    }

    $sql = "UPDATE courses
            SET course_code = ?,
                course_title = ?,
                description = ?,
                credit_hours = ?,
                capacity = ?,
                registered_students = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssiiii",
        $course_code,
        $course_title,
        $description,
        $credit_hours,
        $capacity,
        $registered_students,
        $course_id
    );

    if ($stmt->execute()) {
        echo json_encode([
            "status" => "success",
            "message" => "Course updated successfully."
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Course could not be updated."
        ]);
    }

} else {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request."
    ]);
}

?>
