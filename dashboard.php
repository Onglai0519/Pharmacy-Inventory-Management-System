<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['username'], $_POST['password'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $u);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // ✅ Verify hashed password
        if (password_verify($p, $user['password'])) {
            $_SESSION['user'] = $u;
        } else {
            die("Invalid credentials");
        }
    } else {
        die("Invalid credentials");
    }
}
// Filter logic
$where = [];
if (!empty($_GET['category'])) {
    $category = $conn->real_escape_string($_GET['category']);
    $where[] = "category = '$category'";
}
if (!empty($_GET['expiry'])) {
    $expiry = $conn->real_escape_string($_GET['expiry']);
    $where[] = "expiry_date <= '$expiry'";
}
if (isset($_GET['min'])) {
    $min = (int)$_GET['min'];
    $where[] = "quantity >= $min";
}
if (isset($_GET['max'])) {
    $max = (int)$_GET['max'];
    $where[] = "quantity <= $max";
}

$whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$totalItems = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM medicines"));
$lowStockCount = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM medicines WHERE quantity < 10"));
$expiringSoonCount = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM medicines WHERE expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)"));
$expiredCount = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM medicines WHERE expiry_date < CURDATE()"));

$medicines = $conn->query("SELECT * FROM medicines $whereClause");
if (!$medicines) {
    die("SQL Error: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Pharmacy Inventory</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="icon" href="icons/favicon.png" type="image/png" />
  <style>
    .sidebar {
  height: 100%;
  width: 0;
  position: fixed;
  z-index: 999;
  top: 0;
  left: 0;
  background: #009688;
  overflow-x: hidden;
  transition: 0.3s;
  padding-top: 60px;
  color: white;
}
.sidebar a {
  padding: 10px 20px;
  text-decoration: none;
  font-size: 18px;
  color: white;
  display: block;
  transition: 0.2s;
}
.sidebar a:hover {
  background: #035149FF;
}
.open-sidebar {
  position: fixed;
  top: 20px;
  left: 20px;
  background: #009688;
  color: white;
  border: none;
  padding: 10px 16px;
  font-size: 18px;
  cursor: pointer;
  border-radius: 4px;
  z-index: 1000;
}
.close-btn {
  position: absolute;
  top: 10px;
  right: 20px;
  font-size: 24px;
  background: none;
  border: none;
  color: white;
  cursor: pointer;
}

    .expired { background-color: #ffe0e0; }
    .expiring-soon { background-color: #fff9c4; }
    .section-filter {
      margin-top: 2rem;
      padding: 1rem;
      border: 1px solid #ccc;
      border-radius: 8px;
      background-color: #f9f9f9;
    }
  </style>
</head>
<body>
<!-- Sidebar Drawer -->
<div id="sidebar" class="sidebar">
  <button class="close-btn" onclick="toggleSidebar()">✖</button>
 <h3 style="margin-top: 1rem; color: white;"></h3>
  <a href="dashboard.php">🏠 Dashboard</a>
  <a href="user.php">👥 Users</a>
  <a href="logout.php" style="color:red;">🚪 Logout</a>
</div>

<!-- Open Button -->
<button onclick="toggleSidebar()" class="open-sidebar">☰</button>

<div class="dashboard-container">
  <img src="icons/pharmacy_logo.png" alt="Pharmacy Sign" class="dashboard-logo" style="max-width: 200px; margin-bottom: 1rem;" />
  <h2>🩺 Medicine Dashboard</h2>

  <!-- Summary Cards --> 
  <div class="dashboard-summary" style="display:flex; gap:1rem; justify-content:center; flex-wrap:wrap; margin-bottom:2rem;">
    <div onclick="filterRows('all')" class="summary-card" style="background:#e0f7fa; padding:1rem 1.5rem; border-radius:10px; text-align:center; cursor:pointer;">
      <h3>Total Items</h3>
      <p style="font-size:1.2rem; margin:0;"><?= $totalItems ?></p>
    </div>
    <div onclick="filterRows('low')" class="summary-card" style="background:#fff8e1; padding:1rem 1.5rem; border-radius:10px; text-align:center; cursor:pointer;">
      <h3>Low Stock</h3>
      <p style="font-size:1.2rem; margin:0;"><?= $lowStockCount ?></p>
    </div>
    <div onclick="filterRows('expiring-soon')" class="summary-card" style="background:#fff9c4; padding:1rem 1.5rem; border-radius:10px; text-align:center; cursor:pointer;">
      <h3>Expiring Soon</h3>
      <p style="font-size:1.2rem; margin:0;"><?= $expiringSoonCount ?></p>
    </div>
    <div onclick="filterRows('expired')" class="summary-card" style="background:#ffcdd2; padding:1rem 1.5rem; border-radius:10px; text-align:center; cursor:pointer;">
      <h3>Expired</h3>
      <p style="font-size:1.2rem; margin:0;"><?= $expiredCount ?></p>
    </div>
  </div>

  <!-- Dashboard Buttons -->
  <div class="dashboard-buttons">
    <a href="inventory.php" class="chart">📋 Full Inventory</a>
    <a href="add_medicine.php" class="add">➕ Add Medicine</a>
    <a href="chart.php" class="chart">📊 View Stock Chart</a>
    <a href="inventory_alert.php" class="chart">📩 Inventory Alerts</a>
    <a href="export_inventory.php" class="chart">📄 Export to PDF</a>
    <a href="import_csv.php" class="chart">📤 Import CSV</a>
    <a href="export_csv.php" class="chart">⬇️ Export to CSV</a>
  </div>

  <!-- Filter Section -->
  <div class="section-filter">
    <h3>🔍 Filter Medicines</h3>
    <form method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;">
      <select name="category">
        <option value="">All Categories</option>
        <?php
          $cats = $conn->query("SELECT DISTINCT category FROM medicines");
          while ($c = $cats->fetch_assoc()) {
            $selected = ($_GET['category'] ?? '') === $c['category'] ? 'selected' : '';
            echo "<option value='{$c['category']}' $selected>{$c['category']}</option>";
          }
        ?>
      </select>

      <label>Expiry before:
        <input type="date" name="expiry" value="<?= $_GET['expiry'] ?? '' ?>">
      </label>

      <label>Min Qty:
        <input type="number" name="min" style="width: 70px;" value="<?= $_GET['min'] ?? '' ?>">
      </label>

      <label>Max Qty:
        <input type="number" name="max" style="width: 70px;" value="<?= $_GET['max'] ?? '' ?>">
      </label>

      <button type="submit" style="padding: 0.4rem 0.8rem;">Apply</button>
      <a href="dashboard.php" style="margin-left: 0.5rem; color: #00796b; text-decoration: underline;">Reset</a>
    </form>
  </div>

  <!-- Inventory Table -->
  <table class="dashboard-table">
    <tr>
      <th>Name</th>
      <th>Category</th>
      <th>Quantity</th>
      <th>Expiry</th>
      <th>Actions</th>
    </tr>
    <?php while ($row = $medicines->fetch_assoc()) {
      $expDate = strtotime($row['expiry_date'] . ' 00:00:00');
      $now = strtotime(date('Y-m-d') . ' 00:00:00');
      $rowClass = '';

      if ($expDate < $now) {
        $rowClass = 'expired';
      } elseif ($expDate < strtotime('+30 days', $now)) {
        $rowClass = 'expiring-soon';
      }
    ?>
    <tr class="<?= $rowClass ?>">
      <td><?= htmlspecialchars($row['name']) ?></td>
      <td><?= htmlspecialchars($row['category']) ?></td>
      <td><?= $row['quantity'] ?></td>
      <td>
        <?= $row['expiry_date'] ?>
        <?php if ($rowClass == 'expired') echo "<span style='color:red;'> ❌ Expired</span>"; ?>
        <?php if ($rowClass == 'expiring-soon') echo "<span style='color:#ff9800;'> ⚠️ Soon</span>"; ?>
      </td>
      <td>
        <a href="edit_medicine.php?id=<?= $row['id'] ?>">✏️</a>
        <a href="delete_medicine.php?id=<?= $row['id'] ?>">🗑️</a>
      </td>
    </tr>
    <?php } ?>
  </table>

  <script>
  function filterRows(type) {
    const rows = document.querySelectorAll(".dashboard-table tbody tr");
    rows.forEach(row => {
      const qty = parseInt(row.children[2].textContent);
      row.style.display = 'table-row';

      if (type === 'expired' && !row.classList.contains('expired')) {
        row.style.display = 'none';
      } else if (type === 'expiring-soon' && !row.classList.contains('expiring-soon')) {
        row.style.display = 'none';
      } else if (type === 'low' && qty >= 10) {
        row.style.display = 'none';
      } else if (type === 'all') {
        row.style.display = 'table-row';
      }
    });
  }
function toggleSidebar() {
  const sidebar = document.getElementById("sidebar");
  sidebar.style.width = sidebar.style.width === "250px" ? "0" : "250px";
}
  </script>
</div>
</body>
</html>
