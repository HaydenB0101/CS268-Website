<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../index.html");
    exit;
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli("localhost", "root", "", "user_system");
$conn->set_charset("utf8mb4");

$userId = $_SESSION["user_id"];

// Get practices only for the teams this user is on
$stmt = $conn->prepare("SELECT teams.name, practices.day, practices.time FROM practices JOIN user_teams ON user_teams.teamID = practices.teamID JOIN teams ON teams.teamID = practices.teamID WHERE user_teams.userID = ? ORDER BY practices.practiceID");
$stmt->bind_param("i", $userId);
$stmt->execute();
$practices = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Practice Schedule - Blugold Esports</title>
    <link rel="stylesheet" href="../css/club-info.css">
  </head>

  <body>

    <header class="banner">
      <h1>Blugold Esports</h1>
      <img src="../css/Esports Logo.jpg" alt="Blugold Esports Banner">
    </header>

    <nav aria-label="Main navigation">
      <!-- Main navigation menu -->
      <ul class="menu">
        <li class="menu"><a href="../home.html">Home</a></li>
        <li class="menu"><a href="../club-info.html">Club Information</a></li>
        <li class="menu"><a href="../events-&-games.html">Events and Games</a></li>
        <li class="menu"><a href="teams.php">My Teams</a></li>
        <li class="menu"><a href="schedule.php">Schedule</a></li>
        <li class="menu"><a href="../database files/logout.php">Logout</a></li>

        <!-- Dropdown menu for team websites -->
        <li class="menu dropdown">
          <span class="dropdown-label" tabindex="0">Team Websites</span>
          <ul class="submenu">
            <li><a href="../team-websites/LOL.html">League of Legends</a></li>
            <li><a href="../team-websites/valorant.html">Valorant</a></li>
            <li><a href="../team-websites/marvelrivals.html">Marvel Rivals</a></li>
            <li><a href="../team-websites/rocketleague.html">Rocket League</a></li>
          </ul>
        </li>
      </ul>
      <button id="theme-toggle">Toggle Light and Dark Mode</button>
    </nav>

    <main>
      <table class="table">
        <thead>
          <tr>
            <th>Team</th>
            <th>Day</th>
            <th>Time</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($practices as $practice): ?>
            <tr>
              <td><?= htmlspecialchars($practice["name"]) ?></td>
              <td><?= htmlspecialchars($practice["day"]) ?></td>
              <td><?= htmlspecialchars($practice["time"]) ?></td>
            </tr>
          <?php endforeach; ?>

          <?php if (empty($practices)): ?>
            <tr>
              <td colspan="3">No practices yet. <a href="teams.php">Join a team</a> to see its schedule.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </main>

    <footer>
      <p>&copy; 2026 Blugold Esports</p>
    </footer>
    <script src="../Lightdarkmode.js"></script>
  </body>

</html>
