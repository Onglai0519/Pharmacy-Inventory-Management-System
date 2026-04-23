<?php
session_start();
$mysqli = new mysqli("localhost", "root", "", "pharmacy_db");

// Prepare variables for error/success message
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = isset($_POST["username"]) ? trim($_POST["username"]) : '';
    $password = isset($_POST["password"]) ? $_POST["password"] : '';
    $confirm = isset($_POST["confirm"]) ? $_POST["confirm"] : '';
    $photo_filename = null;

    // Validate password match first
    if ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        // Check if username is taken
        $check = $mysqli->prepare("SELECT id FROM users WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Username already exists. Please choose another.";
        } else {
            // Handle photo upload
            if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] === UPLOAD_ERR_OK) {
                $target_dir = "uploads/";
                if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
                $photo_filename = basename($_FILES["photo"]["name"]);
                $target_file = $target_dir . $photo_filename;
                move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file);
            }

            // Insert new user
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $mysqli->prepare("INSERT INTO users (username, password, photo) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $hashed, $photo_filename);
            $stmt->execute();
            $user_id = $stmt->insert_id;
            $stmt->close();

            $_SESSION['user_id'] = $user_id;
            $_SESSION['user'] = [
                'username' => $username,
                'photo' => $photo_filename
            ];

            header("Location: dashboard.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - Pharmacy Inventory</title>
  <link rel="icon" href="icons/favicon.png" type="image/png">
  <style>
    body.register-page {
      background: linear-gradient(120deg, #e0f7fa 0%, #f4f8fb 100%);
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      background-attachment: fixed;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      font-family: Arial, sans-serif;
    }

    .register-container {
      background: white;
      padding: 2rem;
      border-radius: 15px;
      width: 100%;
      max-width: 400px;
      text-align: center;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }

    .register-container img {
      width: 80px;
      margin-bottom: 1rem;
    }

    h2 {
      color: #00695c;
      margin-bottom: 1rem;
    }

    input {
      width: 100%;
      padding: 0.7rem;
      margin-bottom: 1rem;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 1rem;
    }

    button {
      background-color: #00796b;
      color: white;
      border: none;
      padding: 0.8rem 1.5rem;
      border-radius: 6px;
      cursor: pointer;
      font-size: 1rem;
    }

    button:hover {
      background-color: #004d40;
    }

    .back-link {
      margin-top: 1rem;
      display: block;
      font-size: 0.95rem;
      color: #00796b;
      text-decoration: none;
    }

    .message {
      margin-bottom: 1rem;
      font-size: 0.95rem;
    }

    .message.success { color: green; }
    .message.error { color: red; }

    footer {
      position: absolute;
      bottom: 10px;
      width: 100%;
      text-align: center;
      font-size: 0.9rem;
      color: #666;
    }
  </style>
</head>
<body class="register-page">
  <div class="register-container">
    <img src="icons/pharmacy_logo.png" alt="Pharmacy Logo">
    <h2>Create an Account</h2>

    <?php if (!empty($error)): ?>
      <div class="message error"><?= $error ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
      <div class="message success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST">
<form method="POST" enctype="multipart/form-data">
  <input type="text" name="username" placeholder="Enter Username" required>
  <input type="password" name="password" placeholder="Enter Password" required>
  <input type="password" name="confirm" placeholder="Confirm Password" required>
  <input type="file" name="photo" accept="image/*">
  <button type="submit">Register</button>
</form>

    </form>

    <a href="index.html" class="back-link">← Back to Login</a>
  </div>

  <footer>
    &copy; <?= date("Y") ?> Pharmacy Inventory System. All rights reserved.
  </footer>
</body>
</html>
