<?php
require "db.php";

$username = "admin";
$password = "admin";

$password_hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, password_hash)
        VALUES (:username, :password_hash)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    "username" => $username,
    "password_hash" => $password_hash
]);

echo "User created successfully.";
?>