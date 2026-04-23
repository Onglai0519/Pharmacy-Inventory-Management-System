<?php
include "db.php";
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.html");
    exit();
}

$id = $_GET['id'];
$user = $_SESSION['user']['username'];

// Get current user ID from username
$userResult = $conn->prepare("SELECT id FROM users WHERE username = ?");
$userResult->bind_param("s", $user);
$userResult->execute();
$userResult->bind_result($user_id);
$userResult->fetch();
$userResult->close();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $category = $_POST["category"];
    $quantity = $_POST["quantity"];
    $expiry = $_POST["expiry_date"];

    // Update medicine table
    $stmt = $conn->prepare("UPDATE medicines SET name=?, category=?, quantity=?, expiry_date=? WHERE id=?");
    $stmt->bind_param("ssisi", $name, $category, $quantity, $expiry, $id);
    $stmt->execute();
    $stmt->close();

    // Update uploads table
    $updateUpload = $conn->prepare("UPDATE uploads SET user_id = ?, upload_time = NOW() WHERE medicine_id = ?");
    $updateUpload->bind_param("ii", $user_id, $id);
    $updateUpload->execute();
    $updateUpload->close();

    header("Location: inventory.php");
    exit();
}

// Get existing medicine data
$medicine = $conn->prepare("SELECT * FROM medicines WHERE id=?");
$medicine->bind_param("i", $id);
$medicine->execute();
$result = $medicine->get_result();
$data = $result->fetch_assoc();
$medicine->close();

// Safely handle values for display
$nameValue = is_array($data['name']) ? implode(", ", $data['name']) : $data['name'];
$catValue = is_array($data['category']) ? implode(", ", $data['category']) : $data['category'];
$qtyValue = is_array($data['quantity']) ? implode(", ", $data['quantity']) : $data['quantity'];
$expValue = is_array($data['expiry_date']) ? implode(", ", $data['expiry_date']) : $data['expiry_date'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Medicine</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>Edit Medicine</h2>
    <form method="POST">
      <label>Name:</label>
      <input type="text" name="name" value="<?= htmlspecialchars($nameValue) ?>" required><br><br>
      <label>Category:</label>
      <input type="text" name="category" value="<?= htmlspecialchars($catValue) ?>" required><br><br>
      <label>Quantity:</label>
      <input type="number" name="quantity" value="<?= htmlspecialchars($qtyValue) ?>" required><br><br>
      <label>Expiry Date:</label>
      <input type="date" name="expiry_date" value="<?= htmlspecialchars($expValue) ?>" required><br><br>
      <button type="submit">Update</button>
      <a href="inventory.php" class="btn">Cancel</a>
    </form>
  </div>
</body>
</html>
