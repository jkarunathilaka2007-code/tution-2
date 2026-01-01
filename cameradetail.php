<?php
include 'db.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) die("Invalid ID");

$stmt = $conn->prepare("SELECT * FROM cameras WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) die("Camera not found");
$camera = $res->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($camera['model']) ?></title>
<style>
body {
  font-family: Poppins, sans-serif;
  background: #0e0f1a;
  color: #fff;
  margin: 0;
  padding: 20px;
}
.container {
  max-width: 900px;
  margin: 0 auto;
}
h2 {
  color: #00b7ff;
  text-align: center;
}
img#mainImg {
  width: auto;
  height: auto;
  max-width: 100%;
  display: block;
  margin: 0 auto 20px;
  border-radius: 10px;
}
.extra {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  justify-content: center;
  margin-bottom: 20px;
}
.extra img {
  width: 100px;
  height: 100px;
  object-fit: cover;
  border-radius: 8px;
  cursor: pointer;
  transition: 0.3s;
}
.extra img:hover {
  transform: scale(1.05);
}
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 15px;
}
table th, table td {
  padding: 10px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}
table th {
  background: rgba(255, 255, 255, 0.05);
  width: 35%;
}
.review-btn {
  display: inline-block;
  margin: 5px;
  padding: 10px 20px;
  background: #00b7ff;
  color: #fff;
  border-radius: 10px;
  text-decoration: none;
  transition: 0.3s;
}
.review-btn:hover {
  background: #ff008c;
}
.back-link {
  display: inline-block;
  margin-bottom: 15px;
  color: #00b7ff;
  text-decoration: none;
}
</style>
</head>
<body>

<div class="container">
<a href="cameras.php" class="back-link">&larr; Back to Camers</a>
<h2><?= htmlspecialchars($camera['brand'] . " " . $camera['model']) ?></h2>

<img src="<?= !empty($camera['main_image']) ? $camera['main_image'] : 'uploads/placeholder.png' ?>" id="mainImg">

<?php if (!empty($camera['extra_image'])): ?>
<div class="extra">
  <?php
  $extras = explode(",", $camera['extra_image']);
  foreach ($extras as $img) {
    echo "<img src='".htmlspecialchars(trim($img))."' onclick='document.getElementById(\"mainImg\").src=this.src'>";
  }
  ?>
</div>
<?php endif; ?>

<table>
<?php
$skip = ['id', 'main_image', 'extra_image', 'review_link1', 'review_link2'];
foreach ($camera as $key => $val) {
  if (in_array($key, $skip)) continue;
  echo "<tr><th>".ucwords(str_replace("_", " ", $key))."</th><td>".htmlspecialchars($val)."</td></tr>";
}
?>
</table>

<?php if (!empty($camera['review_link1']) || !empty($camera['review_link2'])): ?>
<div style="text-align:center;margin-top:20px;">
  <?php if (!empty($camera['review_link1'])): ?>
  <a href="<?= htmlspecialchars($camera['review_link1']) ?>" target="_blank" class="review-btn">Review 1</a>
  <?php endif; ?>
  <?php if (!empty($camera['review_link2'])): ?>
  <a href="<?= htmlspecialchars($camera['review_link2']) ?>" target="_blank" class="review-btn">Review 2</a>
  <?php endif; ?>
</div>
<?php endif; ?>

</div>
</body>
</html>