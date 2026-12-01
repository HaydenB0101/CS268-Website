<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../index.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>

    <h1>Welcome, <?= htmlspecialchars($_SESSION["username"]) ?>!</h1>

    <p>You successfully logged in.</p>

    <a href="logout.php">Logout</a>

</body>
</html>