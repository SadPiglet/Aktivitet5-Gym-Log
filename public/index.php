<?php

session_start();

$isLoggedIn = isset($_SESSION['logged_in'])
  && $_SESSION['logged_in'] === true;

require_once __DIR__ . '/../config/db.php';

// Get latest public workouts
$sql = "SELECT
          workouts.id,
          workouts.name,
          workouts.workout_date,
          users.username,
          COUNT(DISTINCT exercises.id) AS exercise_count
        FROM workouts
        INNER JOIN users
          ON workouts.user_id = users.id
        LEFT JOIN exercises
          ON workouts.id = exercises.workout_id
        WHERE users.visibility = 'public'
        GROUP BY
          workouts.id,
          workouts.name,
          workouts.workout_date,
          users.username
        ORDER BY workouts.workout_date DESC, workouts.id DESC
        LIMIT 3";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$latestWorkouts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gym Log - Track Your Progress</title>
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
      <section>
        <h2>Track Your Training Progress</h2>

        <p>
          Welcome to Gym Log, your personal workout diary.
          Record your workouts, track your sets and reps,
          and keep an eye on your progress over time.
        </p>

        <p>
          Whether you're just getting started or working
          towards your next personal best, Gym Log helps
          you keep track of every workout.
        </p>

        <a href="browse.php">Explore Public Workouts</a>

        <?php if ($isLoggedIn): ?>
          <a href="dashboard.php">Go to Dashboard</a>
        <?php else: ?>
          <a href="register.php">Get Started</a>
        <?php endif; ?>

      </section>

      <section>
        <h2>Latest Public Workouts</h2>

        <a href="browse.php">View All</a>

        <?php if (empty($latestWorkouts)): ?>
          <p>No public workouts available yet.</p>
        <?php else: ?>

          <?php foreach ($latestWorkouts as $workout): ?>

            <article>
              <h3>
                <?= htmlspecialchars($workout['name']) ?>
              </h3>

              <p>By <?= htmlspecialchars($workout['username']) ?></p>

              <p>Date: <?= htmlspecialchars($workout['workout_date']) ?></p>

              <p>
                Exercises: <?= (int) $workout['exercise_count'] ?>
              </p>

              <a href="browse.php">Explore Workouts</a>
            </article>

          <?php endforeach; ?>

        <?php endif; ?>
      </section>

  </main>
</body>
</html>