<?php

session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
  header('Location: login.php');
  exit();
}

require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  try {
    // Get form data
    $workoutName = trim($_POST['workout_name'] ?? '');
    $workoutDate = $_POST['workout_date'] ?? '';
    $exercises = $_POST['exercises'] ?? [];

    // Validate required fields
    if ($workoutName === '' || $workoutDate === '' || empty($exercises)) {
      throw new Exception("Please fill in all required fields.");
    }

    if (!is_array($exercises)) {
      throw new Exception("Invalid exercise data.");
    }

    // Validate workout date
    $date = DateTime::createFromFormat('!Y-m-d', $workoutDate);

    if (!$date || $date->format('Y-m-d') !== $workoutDate) {
      throw new Exception("Please enter a valid workout date.");
    }

    // Validate exercises and sets
    foreach ($exercises as $exercise) {

      if (!is_array($exercise)) {
        throw new Exception("Invalid exercise data.");
      }

      $exerciseName = trim($exercise['name'] ?? '');

      if ($exerciseName === '') {
        throw new Exception("Exercise name is required.");
      }

      $sets = $exercise['sets'] ?? [];

      if (!is_array($sets) || empty($sets)) {
        throw new Exception("At least one set is required.");
      }

      foreach ($sets as $set) {

        if (!is_array($set)) {
          throw new Exception("Invalid set data.");
        }

        $reps = filter_var(
          $set['reps'] ?? null,
          FILTER_VALIDATE_INT
        );

        $weight = $set['weight'] ?? null;

        if ($reps === false || $reps < 1) {
          throw new Exception("Reps must be at least 1.");
        }

        if (!is_numeric($weight) || !is_finite((float) $weight) || $weight < 0) {
          throw new Exception("Weight must be zero or greater.");
        }
      }
    }

    // Get logged-in user ID
    $userId = $_SESSION['user_id'];

    // Start database transaction
    $pdo->beginTransaction();

    // Insert workout
    $sql = "INSERT INTO workouts (user_id, name, workout_date)
            VALUES (:user_id, :name, :workout_date)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
      'user_id' => $userId,
      'name' => $workoutName,
      'workout_date' => $workoutDate
    ]);

    $workoutId = $pdo->lastInsertId();

    // Insert exercises and sets
    foreach ($exercises as $exercise) {

      $exerciseName = trim($exercise['name']);

      $sql = "INSERT INTO exercises (workout_id, name)
              VALUES (:workout_id, :name)";

      $stmt = $pdo->prepare($sql);
      $stmt->execute([
        'workout_id' => $workoutId,
        'name' => $exerciseName
      ]);

      $exerciseId = $pdo->lastInsertId();

      foreach ($exercise['sets'] as $setIndex => $set) {

        $setNumber = $setIndex + 1;
        $reps = (int) $set['reps'];
        $weight = (float) $set['weight'];

        $sql = "INSERT INTO workout_sets
                (exercise_id, set_number, reps, weight)
                VALUES (:exercise_id, :set_number, :reps, :weight)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
          'exercise_id' => $exerciseId,
          'set_number' => $setNumber,
          'reps' => $reps,
          'weight' => $weight
        ]);
      }
    }

    // Save all database changes
    $pdo->commit();

    echo "Workout saved successfully!";

  } catch (Exception $e) {

    // Undo database changes if a transaction is active
    if ($pdo->inTransaction()) {
      $pdo->rollBack();
    }

    echo htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
  }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Log Workout</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <header>
    <h1>Gym Log</h1>

    <nav aria-label="Main Navigation">
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="browse.php">Public Workouts</a></li>
        <li><a href="dashboard.php">Dashboard</a></li>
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
      <div id="exercises-container">

        <fieldset class="exercise">
            <legend>Exercise 1</legend>

            <label for="exercise_name_0">Exercise:</label>
            <input
              type="text"
              id="exercise_name_0"
              name="exercises[0][name]"
              required
            >

          <div class="sets-container">
            <fieldset class="set">
              <legend>Set 1</legend>

              <label for="reps_0_0">Reps:</label>
              <input
                type="number"
                id="reps_0_0"
                name="exercises[0][sets][0][reps]"
                min="1"
                required
              >
              
              <label for="weight_0_0">Weight (kg):</label>
              <input
                type="number"
                id="weight_0_0"
                name="exercises[0][sets][0][weight]"
                min="0"
                step="0.01"
                required
              >
            </fieldset>

            <button type="button" id="add-first-set">Add Set</button>
          </div>
        </fieldset>

      </div>

      <button type="button" id="add-exercise">Add Exercise</button>
      <button type="submit">Save Workout</button>
    </form>
  </main>


  <script src="assets/js/workout.js"></script>
</body>
</html>