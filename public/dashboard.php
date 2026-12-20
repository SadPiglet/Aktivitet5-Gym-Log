<?php

session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
  header('Location: login.php');
  exit();
}

require_once __DIR__ . '/../config/db.php';

$userId = $_SESSION['user_id'];

// Get recent workouts
$sql = "SELECT
          workouts.id,
          workouts.name,
          workouts.workout_date,
          COUNT(DISTINCT exercises.id) AS exercise_count,
          COUNT(workout_sets.id) AS set_count
        FROM workouts
        LEFT JOIN exercises
          ON workouts.id = exercises.workout_id
        LEFT JOIN workout_sets
          ON exercises.id = workout_sets.exercise_id
        WHERE workouts.user_id = :user_id
        GROUP BY
          workouts.id,
          workouts.name,
          workouts.workout_date
        ORDER BY workouts.workout_date DESC, workouts.id DESC
        LIMIT 3";

$stmt = $pdo->prepare($sql);
$stmt->execute([
  'user_id' => $userId
]);

$recentWorkouts = $stmt->fetchAll(PDO::FETCH_ASSOC);


// Get recent exercise results
$sql = "SELECT
          exercises.name AS exercise_name,
          workouts.workout_date,
          workouts.id AS workout_id,
          workout_sets.reps,
          workout_sets.weight,
          workout_sets.set_number
        FROM exercises
        INNER JOIN workouts
          ON exercises.workout_id = workouts.id
        INNER JOIN workout_sets
          ON exercises.id = workout_sets.exercise_id
        WHERE workouts.user_id = :user_id
        ORDER BY workouts.workout_date DESC,
                workouts.id DESC,
                workout_sets.set_number";

$stmt = $pdo->prepare($sql);
$stmt->execute([
  'user_id' => $userId
]);

$exerciseResults = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Group exercise results
$exerciseProgress = [];

foreach ($exerciseResults as $result) {
  $exerciseName = $result['exercise_name'];
  $workoutId = $result['workout_id'];

  if (!isset($exerciseProgress[$exerciseName])) {
    $exerciseProgress[$exerciseName] = [];
  }

  if (!isset($exerciseProgress[$exerciseName][$workoutId])) {
    $exerciseProgress[$exerciseName][$workoutId] = [
      'date' => $result['workout_date'],
      'sets' => []
    ];
  }

  $exerciseProgress[$exerciseName][$workoutId]['sets'][] = [
    'reps' => $result['reps'],
    'weight' => $result['weight']
  ];
}



// Get the two latest sessions per exercise
$latestProgress = [];

foreach ($exerciseProgress as $exerciseName => $sessions) {
  $latestProgress[$exerciseName] = array_slice(
    array_values($sessions),
    0,
    2
  );
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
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
    <section class="dashboard-welcome">
      <h2>Welcome back, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
      <p>Ready to work towards your next personal best?</p>

      <a class="button" href="log_workout.php">+ Log a Workout</a>
    </section>

    <section class="quick-actions">
      <h2>Quick Actions</h2>

      <div class="action-grid">
        <article>
          <h3>Workout History</h3>
          <p>Review your previous workouts and results.</p>
          <a class="button" href="workout_history.php">View History</a>
        </article>

        <article>
          <h3>Browse Workouts</h3>
          <p>Discover workouts shared by other users.</p>
          <a class="button" href="browse.php">Explore Workouts</a>
        </article>

        <article>
          <h3>Account Settings</h3>
          <p>Choose who can see your workout diary.</p>
          <a class="button" href="settings.php">Manage Settings</a>
        </article>
      </div>
    </section>

    <section>
      <h2>Your Recent Workouts</h2>

      <?php if (empty($recentWorkouts)): ?>
        <p>You haven't logged any workouts yet.</p>
        <a class="button" href="log_workout.php">Log Your First Workout</a>
      <?php else: ?>
        <div class="dashboard-card-grid">
          <?php foreach ($recentWorkouts as $workout): ?>
            <article>
              <h3><?= htmlspecialchars($workout['name']) ?></h3>

              <p>Date: <?= htmlspecialchars($workout['workout_date']) ?></p>

              <p>
                <?= (int) $workout['exercise_count'] ?> exercises
                ·
                <?= (int) $workout['set_count'] ?> sets
              </p>
            </article>
          <?php endforeach; ?>
        </div>

        <a class="button" href="workout_history.php">View Workout History</a>
      <?php endif; ?>
    </section>

    <section>
      <h2>Your Exercise Progress</h2>

      <?php if (empty($latestProgress)): ?>
        <p>Log more workouts to start tracking your exercise progress.</p>
      <?php else: ?>
        <div class="dashboard-card-grid">
          <?php foreach ($latestProgress as $exerciseName => $sessions): ?>
            <article>
              <h3><?= htmlspecialchars($exerciseName) ?></h3>

              <?php foreach ($sessions as $session): ?>
                <h4><?= htmlspecialchars($session['date']) ?></h4>
                
                <ul>
                  <?php foreach ($session['sets'] as $set): ?>
                    <li>
                      <?= htmlspecialchars($set['reps']) ?> reps
                      x
                      <?= htmlspecialchars($set['weight']) ?> kg
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php endforeach; ?>

            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>


  </main>

</body>
</html>