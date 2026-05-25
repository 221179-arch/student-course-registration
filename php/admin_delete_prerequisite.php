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

    $rule_id = $_POST["rule_id"];

    if ($rule_id == "") {
        echo json_encode([
            "status" => "error",
            "message" => "Invalid prerequisite rule."
        ]);
        exit();
    }

    $sql = "DELETE FROM course_prerequisites WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i", $rule_id);

    if ($stmt->execute()) {
        echo json_encode([
            "status" => "success",
            "message" => "Prerequisite rule deleted successfully."
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Prerequisite rule could not be deleted."
        ]);
    }

} else {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request."
    ]);
}

?>
