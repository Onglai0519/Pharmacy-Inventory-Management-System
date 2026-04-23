<?php
include('db.php');

$limit = 1000;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Get joined data: medicine + user + upload_time
$query = "
SELECT m.*, u.username AS added_by, ul.upload_time
FROM medicines m
LEFT JOIN uploads ul ON m.id = ul.medicine_id
LEFT JOIN users u ON ul.user_id = u.id
LIMIT $start, $limit
";

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Inventory List</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .expired { background-color: #ffe6e6; }
    .expiring-soon { background-color: #fff3cd; }
    #searchBar {
      margin-bottom: 10px;
      padding: 5px;
      width: 50%;
      font-size: 1rem;
    }
    .dashboard-container {
      width: 90%;
      margin: auto;
      padding-top: 30px;
    }
    .dashboard-table {
      width: 100%;
      border-collapse: collapse;
    }
    .dashboard-table th, .dashboard-table td {
      padding: 10px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }
    .btn {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 15px;
      background-color: #007bff;
      color: white;
      text-decoration: none;
      border-radius: 5px;
    }
  </style>
</head>
<body>
  <div class="dashboard-container">
    <h2>📋 Inventory List</h2>
    <input type="text" id="searchBar" onkeyup="filterTable()" placeholder="Search by name..." />

    <table class="dashboard-table" id="inventoryTable">
      <thead>
        <tr>
          <th>Name</th>
          <th>Category</th>
          <th>Stock</th>
          <th>Expiry</th>
          <th>Added By</th>
          <th>Last Updated</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) {
          $expDate = strtotime($row['expiry_date']);
          $now = time();
          $rowClass = '';
          if ($expDate < $now) $rowClass = 'expired';
          else if ($expDate < strtotime("+30 days")) $rowClass = 'expiring-soon';
        ?>
          <tr class="<?= $rowClass ?>">
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['category']) ?></td>
            <td><?= $row['quantity'] ?></td>
            <td><?= $row['expiry_date'] ?></td>
            <td><?= htmlspecialchars($row['added_by'] ?? 'Unknown') ?></td>
            <td><?= $row['upload_time'] ?? '-' ?></td>
            <td>
              <a href="edit_medicine.php?id=<?= $row['id'] ?>">Edit</a> |
              <a href="delete_medicine.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this?')">Delete</a>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>

    <a href="dashboard.php" class="btn">← Back to Dashboard</a>
  </div>

  <script>
    function filterTable() {
      let input = document.getElementById("searchBar").value.toLowerCase();
      let rows = document.querySelectorAll("#inventoryTable tbody tr");
      rows.forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(input) ? "" : "none";
      });
    }
  </script>
</body>
</html>
