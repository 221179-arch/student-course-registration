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
    $prerequisite_course_id = $_POST["prerequisite_course_id"];

    if ($course_id == "" || $prerequisite_course_id == "") {
        echo json_encode([
            "status" => "error",
            "message" => "Please select both course and prerequisite."
        ]);
        exit();
    }

    if ($course_id == $prerequisite_course_id) {
        echo json_encode([
            "status" => "error",
            "message" => "A course cannot be a prerequisite for itself."
        ]);
        exit();
    }

    $check_sql = "SELECT id FROM course_prerequisites 
                  WHERE course_id = ? AND prerequisite_course_id = ?";

    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ii", $course_id, $prerequisite_course_id);
    $check_stmt->execute();

    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        echo json_encode([
            "status" => "error",
            "message" => "This prerequisite rule already exists."
        ]);
        exit();
    }

    $sql = "INSERT INTO course_prerequisites (course_id, prerequisite_course_id)
            VALUES (?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $course_id, $prerequisite_course_id);

    if ($stmt->execute()) {
        echo json_encode([
            "status" => "success",
            "message" => "Prerequisite rule saved successfully."
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Prerequisite rule could not be saved."
        ]);
    }

} else {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request."
    ]);
}

?>
