<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Import Inventory CSV</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>📥 Import Inventory CSV</h2>
    <form method="post" enctype="multipart/form-data" action="import_csv.php">
      <input type="file" name="csv_file" accept=".csv" required>
      <button type="submit">Upload</button>
    </form>
    <br>
    <a href="dashboard.php" class="btn">← Back to Dashboard</a>

    <?php
    include("db.php");

    if (isset($_FILES['csv_file']['tmp_name'])) {
        $file = fopen($_FILES['csv_file']['tmp_name'], "r");
        fgetcsv($file); // skip header row

        while (($row = fgetcsv($file)) !== FALSE) {
            $name = mysqli_real_escape_string($conn, $row[0]);
            $cat = mysqli_real_escape_string($conn, $row[1]);
            $qty = (int)$row[2];
            $exp = mysqli_real_escape_string($conn, $row[3]);
            $sql = "INSERT INTO medicines (name, category, quantity, expiry_date)
                    VALUES ('$name', '$cat', '$qty', '$exp')";
            mysqli_query($conn, $sql);
        }
        fclose($file);
        echo "<p style='color:green;'>✅ Import successful!</p>";
    }
    ?>
  </div>
</body>
</html>
