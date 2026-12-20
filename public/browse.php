<?php

session_start();

$isLoggedIn = isset($_SESSION['logged_in'])
  && $_SESSION['logged_in'] === true;

require_once __DIR__ . '/../config/db.php';

// Get public workouts
$sql = "SELECT
          workouts.id AS workout_id,
          workouts.name AS workout_name,
          workouts.workout_date,
          users.username,
          exercises.id AS exercise_id,
          exercises.name AS exercise_name,
          workout_sets.set_number,
          workout_sets.reps,
          workout_sets.weight
        FROM workouts
        INNER JOIN users
          ON workouts.user_id = users.id
        LEFT JOIN exercises
          ON workouts.id = exercises.workout_id
        LEFT JOIN workout_sets
          ON exercises.id = workout_sets.exercise_id
        WHERE users.visibility = 'public'
        ORDER BY workouts.workout_date DESC,
                  workouts.id DESC,
                  exercises.id,
                  workout_sets.set_number";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Group workouts, exercises and sets
$workouts = [];

foreach ($results as $row) {
  $workoutId = $row['workout_id'];

  if (!isset($workouts[$workoutId])) {
    $workouts[$workoutId] = [
      'name' => $row['workout_name'],
      'date' => $row['workout_date'],
      'username' => $row['username'],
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
  <title>Browse Workouts - Gym Log</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

  <header>
    <h1>Gym Log</h1>
    <nav aria-label="Main Navigation">
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="browse.php">Public Workouts</a></li>

        <?php if ($isLoggedIn): ?>
          <li><a href="dashboard.php">Dashboard</a></li>
          <li><a href="logout.php">Logout</a></li>
        <?php else: ?>
          <li><a href="login.php">Login</a></li>
          <li><a href="register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </header>

  <main>
    <h2>Public Workouts</h2>

    <?php if (empty($workouts)): ?>
      <p>No public workouts available yet.</p>
    <?php else: ?>

      <?php foreach ($workouts as $workout): ?>

        <article>
          <h3><?= htmlspecialchars($workout['name']) ?></h3>

          <p>
            By <?= htmlspecialchars($workout['username']) ?>
          </p>

          <p>
            Date: <?= htmlspecialchars($workout['date']) ?>
          </p>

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