<?php

session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
  header('Location: login.php');
  exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Formulärdata!!!! 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Log Workout</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <h1>Gym Log</h1>

    <nav aria-label="Main Navigation">
      <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="workout_history.php">Workout History</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <h2>Log Workout</h2>

    <form action="log_workout.php" method="POST">
      
      <label for="workout_name">Workout Name:</label>
      <input type="text" id="workout_name" name="workout_name" required>

      <label for="workout_date">Workout Date:</label>
      <input
        type="date"
        id="workout_date"
        name="workout_date"
        value="<?= date('Y-m-d') ?>"
        required
      >

      <fieldset>
          <legend>Exercise 1</legend>

          <label for="exercise_name">Exercise:</label>
          <input
            type="text"
            id="exercise_name"
            name="exercises[0][name]"
            required
          >


        <fieldset>
          <legend>Set 1</legend>
          <label for="reps_0_0">Reps:</label>
          <input
            type="number"
            id="reps_0_0"
            name="exercises[0][sets][0][reps]"
            min="1"
            required
          >
          
          <label for="weight_0_0">Weights (kg):</label>
          <input
            type="number"
            id="weight_0_0"
            name="exercises[0][sets][0][weight]"
            min="0"
            step="0.01"
            required
          >
        </fieldset>
      </fieldset>

      <button type="submit">Save Workout</button>
    </form>
  </main>

</body>
</html>