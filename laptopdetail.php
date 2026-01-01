<?php
include 'db.php';

// Get laptop ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { die("Invalid laptop ID"); }

// Fetch laptop from DB
$stmt = $conn->prepare("SELECT * FROM laptops WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) { die("Laptop not found"); }
$laptop = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= htmlspecialchars($laptop['laptop_name']) ?> - Tech Knowledge Hub</title>
<style>
body { font-family:Arial,sans-serif; background:#0e0f1a; color:#fff; padding:20px; }
.container { max-width:900px; margin:40px auto; padding:20px; background:#1b1f35; border-radius:10px; }
h1 { text-align:center; margin-bottom:20px; color:#00b7ff; }
.back-link { display:inline-block; margin-bottom:20px; text-decoration:none; color:#00b7ff; }
.back-link:hover { color:#ff008c; }
.main-img { width:auto; height:auto; max-width:100%; display:block; margin:0 auto 20px; border-radius:10px; }
.extra-grid { display:flex; flex-wrap:wrap; gap:12px; justify-content:center; margin-bottom:20px; }
.extra-grid img { width:120px; height:120px; object-fit:cover; border-radius:10px; transition:0.3s; cursor:pointer; }
.extra-grid img:hover { transform:scale(1.05); }
.table { width:100%; border-collapse:collapse; margin-top:10px; }
.table th, .table td { padding:10px; text-align:left; border-bottom:1px solid rgba(255,255,255,0.1); }
.table th { background:rgba(255,255,255,0.05); width:30%; }
.review-btn { padding:10px 20px; margin:5px; background:#00b7ff; color:#fff; border-radius:10px; text-decoration:none; display:inline-block; }
.review-btn:hover { background:#ff008c; }
</style>
</head>
<body>

<div class="container">
<a href="laptops.php" class="back-link">&larr; Back to Laptops</a>
<h1><?= htmlspecialchars($laptop['laptop_name']) ?></h1>

<?php
// Main Image
$mainImage = !empty($laptop['main_image']) ? $laptop['main_image'] : 'uploads/placeholder.png';
?>
<img src="<?= $mainImage ?>" class="main-img" alt="<?= htmlspecialchars($laptop['laptop_name']) ?>">

<?php
// Extra images (if any)
if (!empty($laptop['extra_images'])) {
    $extra_images = explode(",", $laptop['extra_images']);
    echo '<div class="extra-grid">';
    foreach ($extra_images as $img) {
        echo '<img src="'.htmlspecialchars($img).'" alt="Extra Image" onclick="document.querySelector(\'.main-img\').src=this.src;">';
    }
    echo '</div>';
}
?>

<table class="table">
<?php
foreach ($laptop as $key => $value) {
    if (in_array($key, ['id','laptop_name','main_image','extra_images','review_link1','review_link2'])) continue;
    echo "<tr><th>".ucwords(str_replace("_"," ",$key))."</th><td>".htmlspecialchars($value)."</td></tr>";
}
?>
</table>

<?php if(!empty($laptop['review_link1']) || !empty($laptop['review_link2'])): ?>
<div style="text-align:center;margin-top:20px;">
    <?php if(!empty($laptop['review_link1'])): ?>
        <a href="<?= htmlspecialchars($laptop['review_link1']) ?>" target="_blank" class="review-btn">Review 1</a>
    <?php endif; ?>
    <?php if(!empty($laptop['review_link2'])): ?>
        <a href="<?= htmlspecialchars($laptop['review_link2']) ?>" target="_blank" class="review-btn">Review 2</a>
    <?php endif; ?>
</div>
<?php endif; ?>

</div>
</body>
</html>