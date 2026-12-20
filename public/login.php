<?php
session_start();

require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';

  if ($username === '' || $password === '') {
    echo "Username and password are required.";
  } else {
    try {
      $sql = "SELECT id, username, password_hash FROM users WHERE username = :username";
      $stmt = $pdo->prepare($sql);
      $stmt->execute(['username' => $username]);
      $user = $stmt->fetch(PDO::FETCH_ASSOC);

      if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);

        $_SESSION['logged_in'] = true;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        
        header("Location: dashboard.php");
        exit();
      } else {
        echo "Invalid username or password.";
      }
    } catch (PDOException $e) {
      echo "Error during login";
    }
  }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <header>
    <h1>Gym Log</h1>
    <nav aria-label="Main Navigation">
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="browse.php">Public Workouts</a></li>
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php">Register</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <h2>Login</h2>
    <?php if (isset($_SESSION['success_message'])): ?>
      <p role="status">
        <?= htmlspecialchars($_SESSION['success_message']) ?>
      </p>

      <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    
    <form action="login.php" method="POST">
      <label for="username">Username:</label>
      <input type="text" id="username" name="username" required>

      <label for="password">Password:</label>
      <input type="password" id="password" name="password" required>

      <button type="submit">Login</button>
    </form>

    <p>Don't have an account? <a href="register.php">Register here</a></p>
  </main>

</body>
</html>