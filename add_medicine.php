<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Medicine</title>
  <link rel="stylesheet" href="style.css" />
  
  <!-- Font Awesome for back icon -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <!-- Select2 and jQuery -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
</head>
<body>
  <div class="container">
    <h2>Add New Medicine</h2>
    <form method="POST">
      <label for="name">Medicine Name:</label>
      <select id="medicine-select" name="name" required style="width:100%;">
        <option value="">-- Select Medicine --</option>
        <option value="Amoxicillin" data-category="Antibiotic">Amoxicillin</option>
        <option value="Aspirin" data-category="Diabetes">Aspirin</option>
        <option value="Azithromycin" data-category="Antihistamine">Azithromycin</option>
        <option value="Cetirizine" data-category="Antihistamine">Cetirizine</option>
        <option value="Doxycycline" data-category="Anti-inflammatory">Doxycycline</option>
        <option value="Ibuprofen" data-category="Diabetes">Ibuprofen</option>
        <option value="Loratadine" data-category="Anti-inflammatory">Loratadine</option>
        <option value="Metformin" data-category="Diabetes">Metformin</option>
        <option value="Omeprazole" data-category="Anti-inflammatory">Omeprazole</option>
        <option value="Panadol" data-category="Painkiller">Panadol</option>
        <option value="Paracetamol" data-category="Painkiller">Paracetamol</option>
      </select><br><br>

      <label for="category">Category:</label>
      <input type="text" id="category-input" name="category" readonly required style="width:100%;"><br><br>

      <label for="quantity">Quantity:</label>
      <input type="number" name="quantity" required style="width:100%;"><br><br>

      <label for="expiry_date">Expiry Date:</label>
      <input type="date" name="expiry_date" required style="width:100%;"><br><br>

      <button type="submit">Save</button>
      <a href="dashboard.php" class="btn">Back</a>
    </form>
  </div>

  <script>
    $(document).ready(function () {
      $('#medicine-select').select2();
      $('#medicine-select').on('change', function () {
        var category = $(this).find(':selected').data('category');
        $('#category-input').val(category || '');
      });
    });
  </script>
</body>
</html>
<?php
include "db.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $cat = $_POST["category"];
    $qty = $_POST["quantity"];
    $exp = $_POST["expiry_date"];

    // Insert into medicines table
    $stmt = $conn->prepare("INSERT INTO medicines (name, category, quantity, expiry_date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $name, $cat, $qty, $exp);
    $stmt->execute();
    $medicine_id = $stmt->insert_id;
    $stmt->close();

    // Get user ID from session
    $userId = null;
    if (isset($_SESSION['user']) && isset($_SESSION['user']['id'])) {
        $userId = $_SESSION['user']['id'];
    } else {
        $username = $_SESSION['user']['username'] ?? 'admin';
        $userRes = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $userRes->bind_param("s", $username);
        $userRes->execute();
        $userResult = $userRes->get_result();
        $userId = $userResult->fetch_assoc()['id'] ?? null;
        $userRes->close();
    }

    // Upload record
    if ($userId !== null) {
        $uploadStmt = $conn->prepare("INSERT INTO uploads (user_id, medicine_id, upload_time) VALUES (?, ?, NOW())");
        $uploadStmt->bind_param("ii", $userId, $medicine_id);
        $uploadStmt->execute();
        $uploadStmt->close();
    }

    // Redirect to inventory
    header("Location: inventory.php");
    exit();
}
?>


