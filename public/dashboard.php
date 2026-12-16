<?php

  session_start();

  if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <h1>Gym Log</h1>

    <nav aria-label="Main Navigation">
      <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="log_workout.php">Log Workout</a></li>
        <li><a href="workout_history.php">Workout History</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <h2>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
    <p>This is your dashboard. You can log your workouts and track your progress here.</p>
  </main>

</body>
</html>