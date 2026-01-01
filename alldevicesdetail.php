<?php
include 'db.php';

// Sanitize inputs
$table = $_GET['table'] ?? '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$allowedTables = ['devices', 'laptops', 'smartwatchers', 'cameras'];
if (!in_array($table, $allowedTables)) {
  die("Invalid table!");
}

$stmt = $conn->prepare("SELECT * FROM $table WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) die("Device not found!");

$device = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($device['name']) ?> - Details</title>
  <style>
    body {
      font-family: Poppins, sans-serif;
      background: #0f172a;
      color: #fff;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 30px;
    }
    .container {
      background: #1e293b;
      border-radius: 16px;
      padding: 30px;
      width: 90%;
      max-width: 700px;
      box-shadow: 0 0 20px rgba(56,189,248,0.4);
    }
    img {
      width: 100%;
      border-radius: 10px;
    }
    h1 {
      text-align: center;
      color: #38bdf8;
      margin-bottom: 15px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    td {
      padding: 10px;
      border-bottom: 1px solid #334155;
    }
    .btn {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 18px;
      background: #38bdf8;
      color: #0f172a;
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
    }
    .btn:hover {
      background: #7dd3fc;
    }
  </style>
</head>
<body>

<div class="container">
  <img src="<?= htmlspecialchars($device['main_image']) ?>" alt="<?= htmlspecialchars($device['name']) ?>">
  <h1><?= htmlspecialchars($device['name']) ?></h1>
  <table>
    <?php foreach ($device as $key => $value): ?>
      <?php if ($key !== 'id' && $key !== 'main_image'): ?>
        <tr>
          <td><b><?= htmlspecialchars(ucfirst($key)) ?></b></td>
          <td><?= htmlspecialchars($value) ?></td>
        </tr>
      <?php endif; ?>
    <?php endforeach; ?>
  </table>
  <a href="alldevices.php" class="btn">⬅ Back</a>
</div>

</body>
</html>