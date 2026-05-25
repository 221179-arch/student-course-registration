<?php

session_start();

require "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];
    $role = $_POST["role"];

    if ($role == "student") {

        $sql = "SELECT * FROM students WHERE email = ? AND password = ?";

    } else {

        $sql = "SELECT * FROM admins WHERE email = ? AND password = ?";
    }

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("ss", $email, $password);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["full_name"] = $user["full_name"];
        $_SESSION["role"] = $role;

        if ($role == "student") {

            header("Location: ../student-dashboard.html");

        } else {

            header("Location: ../admin-dashboard.html");
        }

    } else {

        echo "Invalid email or password";
    }

} else {

    echo "Access denied";
}

?>
