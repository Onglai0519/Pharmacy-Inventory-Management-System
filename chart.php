<?php
include "db.php";
$data = $conn->query("SELECT name, category, quantity FROM medicines");

// Prepare arrays for labels, values, and categories
$labels = [];
$values = [];
$categories = [];

while ($row = $data->fetch_assoc()) {
  $labels[] = $row['name'];
  $values[] = $row['quantity'];
  $categories[] = $row['category'];
}

$uniqueCategories = array_unique($categories);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Stock Chart</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="container" style="max-width: 900px; margin: auto;">
    <h2>📊 Medicine Stock Levels</h2>

    <!-- Category Filter -->
    <select id="categoryFilter" onchange="updateChart()" style="margin-bottom: 1rem; padding: 0.5rem; font-size: 1rem;">
      <option value="all">All Categories</option>
      <?php foreach ($uniqueCategories as $cat): ?>
        <option value="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></option>
      <?php endforeach; ?>
    </select>

    <!-- Chart -->
    <div style="height: 500px;">
      <canvas id="stockChart"></canvas>
    </div>

    <a href="dashboard.php" class="btn" style="margin-top: 1rem;">Back</a>
  </div>

  <!-- Chart JS -->
  <script>
    const allLabels = <?php echo json_encode($labels); ?>;
    const allValues = <?php echo json_encode($values); ?>;
    const allCategories = <?php echo json_encode($categories); ?>;

    let chart; // global chart instance

    function updateChart() {
      const selected = document.getElementById("categoryFilter").value;
      const filteredLabels = [];
      const filteredValues = [];

      for (let i = 0; i < allLabels.length; i++) {
        if (selected === "all" || allCategories[i] === selected) {
          filteredLabels.push(allLabels[i]);
          filteredValues.push(allValues[i]);
        }
      }

      chart.data.labels = filteredLabels;
      chart.data.datasets[0].data = filteredValues;
      chart.update();
    }

    // Initialize Chart
    const ctx = document.getElementById('stockChart').getContext('2d');
    chart = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: allLabels,
        datasets: [{
          label: 'Quantity',
          data: allValues,
          backgroundColor: 'rgba(0, 150, 136, 0.7)'
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });
  </script>
</body>
</html>
