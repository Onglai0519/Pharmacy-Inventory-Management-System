<?php
include("db.php");

if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $delete = "DELETE FROM medicines WHERE id=$id";
  if (mysqli_query($conn, $delete)) {
    header("Location: inventory.php");
    exit();
  } else {
    echo "Delete failed: " . mysqli_error($conn);
  }
} else {
  echo "No ID provided.";
}
?>
