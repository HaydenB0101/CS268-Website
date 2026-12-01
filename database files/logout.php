<html>
<head>

<title>
</title>
</head>
<body>
<p>Logged Out!</p>
<?php
session_start();

//unset all the session variables
$_SESSION = array();

session_destroy();

echo "Log out successfully"."<br>";

?>
<a href="index.php">link to index</a><br><br>
</body>
</html>