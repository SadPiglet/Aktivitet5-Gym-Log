<?php

session_start();

require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';

  if ($username === '' || $password === '') {
    echo "Username and password are required.";
  } else {
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    try {
      $sql = "INSERT INTO users (username, password_hash) VALUES (:username, :password_hash)";

      $stmt = $pdo->prepare($sql);

      $stmt->execute([
        'username' => $username,
        'password_hash' => $passwordHash
      ]);

      $_SESSION['success_message'] = 'Registration successful. You can now log in.';

      header('Location: login.php');
      exit;
      
    } catch (PDOException $e) {
      if ($e->getCode() === '23000') {
        echo "Username already exists. Please choose a different username.";
      } else {
        echo "Error during registration";
      }
    }
  }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="assets/css/style.css">
  <title>Register</title>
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
    <h2>Register</h2>

    <form action="register.php" method="POST">
      <label for="username">Username:</label>
      <input type="text" id="username" name="username" required>

      <label for="password">Password:</label>
      <input type="password" id="password" name="password" required>

      <button type="submit">Register</button>
    </form>
  </main>

</body>