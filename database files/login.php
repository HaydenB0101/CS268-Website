<?php
session_start();

require "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid request.");
}

$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";

if ($username === "" || $password === "") {
    exit("Username and password are required.");
}

// Query for the matching username
$sql = "SELECT id, username, password_hash 
        FROM users 
        WHERE username = :username";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    "username" => $username
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Verify the password against its stored hash
if ($user && password_verify($password, $user["password_hash"])) {

    session_regenerate_id(true);

    $_SESSION["user_id"] = $user["id"];
    $_SESSION["username"] = $user["username"];

    header("Location: dashboard.php");
    exit;

} else {
    echo "Invalid username or password.";
}
?>