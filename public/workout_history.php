<?php

session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
  header('Location: login.php');
  exit();
}

require_once __DIR__ . '/../config/db.php';

$userId = $_SESSION['user_id'];

$sql = "SELECT
          workouts.id AS workout_id,
          workouts.name AS workout_name,
          workouts.workout_date,
          exercises.id AS exercise_id,
          exercises.name AS exercise_name,
          workout_sets.set_number,
          workout_sets.reps,
          workout_sets.weight
        FROM workouts
        LEFT JOIN exercises
          ON workouts.id = exercises.workout_id
        LEFT JOIN workout_sets
          ON exercises.id = workout_sets.exercise_id
        WHERE workouts.user_id = :user_id
        ORDER BY workouts.workout_date DESC,
                  workouts.id DESC,
                  exercises.id,
                  workout_sets.set_number";

$stmt = $pdo->prepare($sql);
$stmt->execute([
  'user_id' => $userId
]);

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

$workouts = [];

foreach ($results as $row) {
  $workoutId = $row['workout_id'];

  if (!isset($workouts[$workoutId])) {
    $workouts[$workoutId] = [
      'name' => $row['workout_name'],
      'date' => $row['workout_date'],
      'exercises' => []
    ];
  }

  if ($row['exercise_id'] !== null) {

    $exerciseId = $row['exercise_id'];

    if (!isset($workouts[$workoutId]['exercises'][$exerciseId])) {
      $workouts[$workoutId]['exercises'][$exerciseId] = [
        'name' => $row['exercise_name'],
        'sets' => []
      ];
    }

    if ($row['set_number'] !== null) {
      $workouts[$workoutId]['exercises'][$exerciseId]['sets'][] = [
        'number' => $row['set_number'],
        'reps' => $row['reps'],
        'weight' => $row['weight']
      ];
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Workout History - Gym Log</title>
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
    <h2>Workout History</h2>

    <?php if (empty($workouts)): ?>
      <p>You haven't logged any workouts yet.</p>
    <?php else: ?>

      <?php foreach ($workouts as $workout): ?>
        <article>
          <h3><?= htmlspecialchars($workout['name']) ?></h3>
          <p>Date: <?= htmlspecialchars($workout['date']) ?></p>

          <?php foreach ($workout['exercises'] as $exercise): ?>
            <h4><?= htmlspecialchars($exercise['name']) ?></h4>

            <ul>
              <?php foreach ($exercise['sets'] as $set): ?>
                <li>
                  Set <?= $set['number'] ?>:
                  <?= $set['reps'] ?> reps x
                  <?= htmlspecialchars($set['weight']) ?> kg
                </li>
              <?php endforeach; ?>
            </ul>

          <?php endforeach; ?>
        </article>

      <?php endforeach; ?>

    <?php endif; ?>

  </main>
</body>
</html>