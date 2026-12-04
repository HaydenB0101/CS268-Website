<html>
<head>

<title>Team Tables Set Up</title>
</head>
<body>

<?php
//connect to mysql

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "user_system";
mysqli_report(MYSQLI_REPORT_OFF);

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error){
    //Print a message and terminate the current script:
    die("Connection failed: ".$conn->connect_error);
}

$sql = "CREATE TABLE teams (teamID INT NOT NULL PRIMARY KEY AUTO_INCREMENT, name VARCHAR(50) NOT NULL, page VARCHAR(100) NOT NULL);";

if ($conn->query($sql) === TRUE) {
    echo "Teams table created successfully"."<br>";
}
else {
    echo "Error creating teams table: " . $conn->error."<br>";
}

$sql = "CREATE TABLE user_teams (userID INT NOT NULL, teamID INT NOT NULL, PRIMARY KEY (userID, teamID));";

if ($conn->query($sql) === TRUE) {
    echo "User teams table created successfully"."<br>";
}
else {
    echo "Error creating user teams table: " . $conn->error."<br>";
}

$sql = "CREATE TABLE practices (practiceID INT NOT NULL PRIMARY KEY AUTO_INCREMENT, teamID INT NOT NULL, day VARCHAR(10) NOT NULL, time VARCHAR(30) NOT NULL);";

if ($conn->query($sql) === TRUE) {
    echo "Practices table created successfully"."<br>";
}
else {
    echo "Error creating practices table: " . $conn->error."<br>";
}

$sql = "INSERT INTO teams(teamID, name, page) VALUES (1, 'League of Legends', 'team-websites/LOL.html'), (2, 'Valorant', 'team-websites/valorant.html'), (3, 'Marvel Rivals', 'team-websites/marvelrivals.html'), (4, 'Rocket League', 'team-websites/rocketleague.html')";

if ($conn->query($sql) === TRUE) {
    echo "Teams added successfully"."<br>";
}
else {
    echo "Error adding teams: " . $conn->error."<br>";
}

// Sample practice times, replace with the real ones
$sql = "INSERT INTO practices(teamID, day, time) VALUES (1, 'Monday', '6:00 PM - 8:00 PM'), (2, 'Tuesday', '7:00 PM - 9:00 PM'), (1, 'Wednesday', '6:00 PM - 8:00 PM'), (3, 'Wednesday', '8:00 PM - 10:00 PM'), (2, 'Thursday', '7:00 PM - 9:00 PM'), (4, 'Friday', '5:00 PM - 7:00 PM')";

if ($conn->query($sql) === TRUE) {
    echo "Practices added successfully"."<br>";
}
else {
    echo "Error adding practices: " . $conn->error."<br>";
}

echo "Team tables set up successfully"."<br>";
$conn->close();
?>

<a href="../index.html">Link back to login page</a>

</body>
</html>
