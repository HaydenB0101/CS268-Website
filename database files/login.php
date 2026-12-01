<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.html");
    exit;
}

$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";

if ($username === "" || $password === "") {
    http_response_code(400);
    exit("Please enter both a username and password. <a href=\"../index.html\">Try again</a>");
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli("localhost", "root", "", "user_system");
$conn->set_charset("utf8mb4");

$stmt = $conn->prepare("SELECT userID, password FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($userId, $passwordHash);

if ($stmt->fetch() && password_verify($password, $passwordHash)) {
    session_regenerate_id(true);
    $_SESSION["user_id"] = $userId;
    $_SESSION["username"] = $username;
    header("Location: dashboard.php");
    exit;
}

http_response_code(401);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login failed</title>
</head>
<body>
    <p>Incorrect username or password.</p>
    <a href="../index.html">Try again</a>
</body>
</html>
