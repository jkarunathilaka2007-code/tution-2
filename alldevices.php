<?php
include 'db.php';

// Get data from all 4 tables
$devices = $conn->query("SELECT id, name, main_image FROM devices");
$laptops = $conn->query("SELECT id, laptop_name, main_image FROM laptops");
$smartwatchers = $conn->query("SELECT id, model_name, main_image FROM smartwatchers");
$cameras = $conn->query("SELECT id, model, main_image FROM cameras");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All Devices</title>
  <style>
    body {
      font-family: Poppins, sans-serif;
      background: #0f172a;
      color: #fff;
      margin: 0;
      padding: 0;
    }
    h1 {
      text-align: center;
      margin: 30px 0;
    }
    .section {
      margin: 40px auto;
      width: 90%;
      max-width: 1100px;
    }
    .section h2 {
      color: #38bdf8;
      border-bottom: 2px solid #38bdf8;
      padding-bottom: 8px;
    }
    .card-container {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      margin-top: 20px;
      justify-content: center;
    }
    .card {
      background: #1e293b;
      border-radius: 12px;
      width: 200px;
      padding: 10px;
      text-align: center;
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .card:hover {
      transform: scale(1.05);
      box-shadow: 0 0 20px rgba(56,189,248,0.5);
    }
    .card img {
      width: 100%;
      height: 150px;
      object-fit: cover;
      border-radius: 10px;
    }
    .card h3 {
      margin: 10px 0;
      font-size: 16px;
    }
    .btn {
      display: inline-block;
      padding: 8px 15px;
      background: #38bdf8;
      color: #0f172a;
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
      transition: background 0.3s;
    }
    .btn:hover {
      background: #7dd3fc;
    }
  </style>
</head>
<body>
  <h1>All Devices</h1>

 

  <!-- Laptops Section -->
  <div class="section">
    <h2>Laptops</h2>
    <div class="card-container">
      <?php while($row = $laptops->fetch_assoc()): ?>
        <div class="card">
          <img src="<?= htmlspecialchars($row['main_image']) ?>" alt="<?= htmlspecialchars($row['laptop_name']) ?>">
          <h3><?= htmlspecialchars($row['laptop_name']) ?></h3>
          <a href="alldevicesdetail.php?table=laptops&id=<?= $row['id'] ?>" class="btn">View Details</a>
        </div>
      <?php endwhile; ?>
    </div>
  </div>

  <!-- Smartwatchers Section -->
  <div class="section">
    <h2>Smartwatchers</h2>
    <div class="card-container">
      <?php while($row = $smartwatchers->fetch_assoc()): ?>
        <div class="card">
          <img src="<?= htmlspecialchars($row['main_image']) ?>" alt="<?= htmlspecialchars($row['model_name']) ?>">
          <h3><?= htmlspecialchars($row['model_name']) ?></h3>
          <a href="alldevicesdetail.php?table=smartwatchers&id=<?= $row['id'] ?>" class="btn">View Details</a>
        </div>
      <?php endwhile; ?>
    </div>
  </div>

  <!-- Cameras Section -->
  <div class="section">
    <h2>Cameras</h2>
    <div class="card-container">
      <?php while($row = $cameras->fetch_assoc()): ?>
        <div class="card">
          <img src="<?= htmlspecialchars($row['main_image']) ?>" alt="<?= htmlspecialchars($row['model']) ?>">
          <h3><?= htmlspecialchars($row['model']) ?></h3>
          <a href="alldevicesdetail.php?table=cameras&id=<?= $row['id'] ?>" class="btn">View Details</a>
        </div>
      <?php endwhile; ?>
    </div>
  </div>

</body>
</html>