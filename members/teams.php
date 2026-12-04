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

// Get every team
$result = $conn->query("SELECT teamID, name, page FROM teams ORDER BY name");
$teams = $result->fetch_all(MYSQLI_ASSOC);

// Save the user's teams when the form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $picked = $_POST["teams"] ?? [];

    $stmt = $conn->prepare("DELETE FROM user_teams WHERE userID = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();

    $stmt = $conn->prepare("INSERT INTO user_teams (userID, teamID) VALUES (?, ?)");
    $stmt->bind_param("ii", $userId, $teamId);

    // Only save teams that are real teams from the database
    foreach ($teams as $team) {
        if (in_array($team["teamID"], (array)$picked)) {
            $teamId = $team["teamID"];
            $stmt->execute();
        }
    }

    header("Location: teams.php");
    exit;
}

// Get the teams this user is on
$stmt = $conn->prepare("SELECT teamID FROM user_teams WHERE userID = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$myTeamIds = array_column($stmt->get_result()->fetch_all(MYSQLI_ASSOC), "teamID");
?>
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Teams - Blugold Esports</title>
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
            <th>My Teams</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($teams as $team): ?>
            <?php if (in_array($team["teamID"], $myTeamIds)): ?>
              <tr>
                <td><a href="../<?= htmlspecialchars($team["page"]) ?>"><?= htmlspecialchars($team["name"]) ?></a></td>
              </tr>
            <?php endif; ?>
          <?php endforeach; ?>

          <?php if (empty($myTeamIds)): ?>
            <tr>
              <td>You're not on any teams yet. Pick your teams below.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>

      <!-- Form to join or leave teams -->
      <form action="teams.php" method="POST">
        <table class="table">
          <thead>
            <tr>
              <th>Choose Your Teams</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($teams as $team): ?>
              <tr>
                <td>
                  <label>
                    <input type="checkbox" name="teams[]" value="<?= $team["teamID"] ?>" <?= in_array($team["teamID"], $myTeamIds) ? "checked" : "" ?>>
                    <?= htmlspecialchars($team["name"]) ?>
                  </label>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <button type="submit">Save Teams</button>
      </form>
    </main>

    <footer>
      <p>&copy; 2026 Blugold Esports</p>
    </footer>
    <script src="../Lightdarkmode.js"></script>
  </body>

</html>
