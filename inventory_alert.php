<?php
include "db.php";

$threshold = 10;
$today = date('Y-m-d');
$soon = date('Y-m-d', strtotime('+30 days'));

$result = $conn->query("SELECT * FROM medicines");

$expired = [];
$expiringSoon = [];
$lowStock = [];

while ($row = $result->fetch_assoc()) {
    $name = htmlspecialchars($row['name']);
    $qty = (int)$row['quantity'];
    $exp = $row['expiry_date'];

    if ($qty < $threshold) {
        $lowStock[] = "$name – <strong>$qty</strong> left";
    }

    if ($exp < $today) {
        $expired[] = "$name (Expiry: <strong>$exp</strong>)";
    } elseif ($exp <= $soon) {
        $expiringSoon[] = "$name (Expiry: <strong>$exp</strong>)";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Inventory Alerts</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #e0f7fa;
      padding: 2rem;
      max-width: 1000px;
      margin: auto;
    }
    h2 {
      color: #00695c;
      margin-bottom: 1rem;
    }
    .section {
      background: #ffffff;
      border-left: 6px solid #009688;
      padding: 1rem 1.5rem;
      margin-bottom: 1.5rem;
      border-radius: 8px;
    }
    ul {
      list-style: none;
      padding-left: 0;
      margin: 0.5rem 0 0 0;
    }
    li {
      margin-bottom: 0.4rem;
      font-size: 1.05rem;
    }
    .btn {
      display: inline-block;
      margin-top: 2rem;
      padding: 0.6rem 1.2rem;
      background-color: #00796b;
      color: white;
      text-decoration: none;
      border-radius: 5px;
    }
    .btn:hover {
      background-color: #004d40;
    }
    .filters {
      display: flex;
      gap: 2rem;
      margin-bottom: 1rem;
      font-size: 1rem;
    }
    .filters label {
      cursor: pointer;
    }
  </style>
</head>
<body>
  <h2>📢 Inventory Alerts</h2>

  <?php if (empty($expired) && empty($expiringSoon) && empty($lowStock)): ?>
    <div class="section">
      <p>✅ No critical alerts. Inventory is healthy.</p>
    </div>
  <?php else: ?>

    <!-- Filter Checkboxes -->
    <div class="filters">
      <label><input type="checkbox" checked onchange="toggleSection('expired')"> ❌ Expired</label>
      <label><input type="checkbox" checked onchange="toggleSection('soon')"> 📅 Expiring Soon</label>
      <label><input type="checkbox" checked onchange="toggleSection('low')"> ⚠️ Low Stock</label>
    </div>

    <!-- Sections -->
    <div style="display: flex; gap: 1rem; flex-wrap: wrap; justify-content: space-between;">
      <?php if (!empty($expired)): ?>
      <div class="section" id="expired" style="flex: 1; min-width: 250px;">
        <h3>❌ Expired</h3>
        <ul>
          <?php foreach ($expired as $item): ?>
            <li>• <?= $item ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>

      <?php if (!empty($expiringSoon)): ?>
      <div class="section" id="soon" style="flex: 1; min-width: 250px;">
        <h3>📅 Expiring Soon</h3>
        <ul>
          <?php foreach ($expiringSoon as $item): ?>
            <li>• <?= $item ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>

      <?php if (!empty($lowStock)): ?>
      <div class="section" id="low" style="flex: 1; min-width: 250px;">
        <h3>⚠️ Low Stock</h3>
        <ul>
          <?php foreach ($lowStock as $item): ?>
            <li>• <?= $item ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <a href="dashboard.php" class="btn"> Back </a>

  <script>
    function toggleSection(id) {
      const section = document.getElementById(id);
      if (section) {
        section.style.display = section.style.display === "none" ? "block" : "none";
      }
    }
  </script>
</body>
</html>
