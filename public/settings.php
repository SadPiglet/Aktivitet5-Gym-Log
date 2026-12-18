<?php

session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
  header('Location: login.php');
  exit();
}

require_once __DIR__ . '/../config/db.php';

$userId = $_SESSION['user_id'];

// Gett current visibility settings
$sql = "SELECT visibility FROM users WHERE id = :user_id";

$stmt = $pdo->prepare($sql);
$stmt->execute([
  'user_id' => $userId
]);

$visibility = $stmt->fetchColumn();

// Update visibility settings
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $newVisibility = $_POST['visibility'] ?? '';
  
  if (in_array($newVisibility, ['private', 'public'], true)) {

    $sql = "UPDATE users
            SET visibility = :visibility
            WHERE id = :user_id";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
      'visibility' => $newVisibility,
      'user_id' => $userId
    ]);

    $visibility = $newVisibility;
    $successMessage = "Visibility settings updated successfully!";

  } else {
    $errorMessage = "Invalid visibility setting.";
  }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Settings - Gym Log</title>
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
    <h2>Settings</h2>

    <form action="settings.php" method="POST">
      <fieldset>
        <legend>Workout Diary Visibility</legend>

        <label>
          <input
            type="radio"
            name="visibility"
            value="private"
            <?= $visibility === 'private' ? 'checked' : '' ?>
          >
          Private
        </label>

        <label>
          <input
            type="radio"
            name="visibility"
            value="public"
            <?= $visibility === 'public' ? 'checked' : '' ?>
          >
            Public
        </label>
      </fieldset>

      <button type="submit">Save Settings</button>
    </form>

    <?php if (isset($successMessage)): ?>
      <p role="status"><?= htmlspecialchars($successMessage) ?></p>
    <?php endif; ?>

    <?php if (isset($errorMessage)): ?>
      <p role="alert"><?= htmlspecialchars($errorMessage) ?></p>
    <?php endif; ?>
  </main>

  
</body>
</html>