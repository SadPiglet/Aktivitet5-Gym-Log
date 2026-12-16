-- Create the Gym Log database
CREATE DATABASE IF NOT EXISTS gym_log
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

-- Create the users table
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  visibility ENUM('private', 'public') NOT NULL DEFAULT 'private'
);

-- Create the workouts table
CREATE TABLE IF NOT EXISTS workouts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  workout_date DATE NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Create the exercises table
CREATE TABLE IF NOT EXISTS exercises (
  id INT AUTO_INCREMENT PRIMARY KEY,
  workout_id INT NOT NULL,
  name varchar(100) NOT NULL,
  FOREIGN KEY (workout_id) REFERENCES workouts(id)
);

-- Create the workout_sets table
CREATE TABLE IF NOT EXISTS workout_sets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  exercise_id INT NOT NULL,
  set_number INT NOT NULL,
  reps INT NOT NULL,
  weight DECIMAL(6,2) NOT NULL,
  FOREIGN KEY (exercise_id) REFERENCES exercises(id)
);