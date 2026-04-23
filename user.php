<?php
session_start();
$mysqli = new mysqli("localhost", "root", "", "pharmacy_db");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user = null;

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $confirm = $_POST["confirm"];
    $photo_filename = null;

    if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] === UPLOAD_ERR_OK) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $photo_filename = basename($_FILES["photo"]["name"]);
        $target_file = $target_dir . $photo_filename;
        move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file);
    }

    if (!empty($password) && $password === $confirm) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $mysqli->prepare("UPDATE users SET username = ?, password = ?, photo = COALESCE(?, photo) WHERE id = ?");
        $stmt->bind_param("sssi", $username, $hashed, $photo_filename, $user_id);
    } else {
        $stmt = $mysqli->prepare("UPDATE users SET username = ?, photo = COALESCE(?, photo) WHERE id = ?");
        $stmt->bind_param("ssi", $username, $photo_filename, $user_id);
    }

    $stmt->execute();
    $stmt->close();
}

// Fetch user data
$stmt = $mysqli->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
$mysqli->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-info-subtle">

<div class="container d-flex flex-column align-items-center justify-content-center min-vh-100">
    <div class="card p-4 shadow-lg" style="max-width: 500px; width: 100%;">
        <?php if ($user): ?>
            <div class="text-center mb-3">
                <img src="<?= $user['photo'] ? 'uploads/' . htmlspecialchars($user['photo']) : 'https://via.placeholder.com/100' ?>" class="rounded-circle" width="100" height="100">
                <h4 class="mt-2">Edit Profile</h4>
            </div>

            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input name="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Change Photo</label>
                    <input type="file" name="photo" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current">
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="confirm" class="form-control">
                </div>

                <button type="submit" class="btn btn-success w-100">💾 Save Changes</button>
                <a href="dashboard.php" class="d-block text-center mt-3">← Back to Dashboard</a>
            </form>
        <?php else: ?>
            <div class="alert alert-danger text-center">
                ❌ User not found.
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
