<?php
require_once 'db.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($id<=0){ die("Invalid device ID"); }

$stmt = $mysqli->prepare("SELECT * FROM devices WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows===0){ die("Device not found"); }
$device = $result->fetch_assoc();
$stmt->close();

$review1 = $device['review1'];
$review2 = $device['review2'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=htmlspecialchars($device['name'])?> - Tech Knowledge Hub</title>
<style>
body{font-family:Arial,sans-serif;background:#0e0f1a;color:#fff;padding:20px;}
.container{max-width:900px;margin:40px auto;padding:20px;background:#1b1f35;border-radius:10px;}
h1{text-align:center;margin-bottom:20px;color:#00b7ff;}
.back-link{display:inline-block;margin-bottom:20px;text-decoration:none;color:#00b7ff;}
.back-link:hover{color:#ff008c;}
.main-img{width:auto;height:auto;max-width:100%;display:block;margin:0 auto 20px;border-radius:10px;}
.extra-grid{display:flex;flex-wrap:wrap;gap:12px;justify-content:center;margin-bottom:20px;}
.extra-grid img{width:120px;height:120px;object-fit:cover;border-radius:10px;transition:0.3s;cursor:pointer;}
.extra-grid img:hover{transform:scale(1.05);}
.table{width:100%;border-collapse:collapse;margin-top:10px;}
.table th,.table td{padding:10px;text-align:left;border-bottom:1px solid rgba(255,255,255,0.1);}
.table th{background:rgba(255,255,255,0.05);width:30%;}
.review-btn{padding:10px 20px;margin:5px;background:#00b7ff;color:#fff;border-radius:10px;text-decoration:none;display:inline-block;}
.review-btn:hover{background:#ff008c;}
</style>
</head>
<body>
<div class="container">
<a href="phones.php" class="back-link">&larr; Back to Devices</a>
<h1><?=htmlspecialchars($device['name'])?></h1>
<img src="<?= $device['main_image'] ? 'uploads/'.htmlspecialchars($device['main_image']) : 'uploads/placeholder.png' ?>" class="main-img" alt="Main Image">

<?php if(!empty($device['extra_images'])): 
$extra_images = json_decode($device['extra_images'],true);
?>
<div class="extra-grid">
<?php foreach($extra_images as $img): ?>
<img src="uploads/<?=htmlspecialchars($img)?>" alt="Extra Image" onclick="document.querySelector('.main-img').src=this.src;">
<?php endforeach; ?>
</div>
<?php endif; ?>

<table class="table">
<tr><th>RAM</th><td><?=htmlspecialchars($device['ram'])?></td></tr>
<tr><th>Storage</th><td><?=htmlspecialchars($device['storage'])?></td></tr>
<tr><th>Battery</th><td><?=htmlspecialchars($device['battery'])?></td></tr>
<tr><th>Network</th><td><?=htmlspecialchars($device['network'])?></td></tr>
<tr><th>Launch</th><td><?=htmlspecialchars($device['launch'])?></td></tr>
<tr><th>Body</th><td><?=htmlspecialchars($device['body'])?></td></tr>
<tr><th>Display</th><td><?=htmlspecialchars($device['display'])?></td></tr>
<tr><th>Platform</th><td><?=htmlspecialchars($device['platform'])?></td></tr>
<tr><th>Memory</th><td><?=htmlspecialchars($device['memory'])?></td></tr>
<tr><th>Main Camera</th><td><?=htmlspecialchars($device['main_camera'])?></td></tr>
<tr><th>Selfie Camera</th><td><?=htmlspecialchars($device['selfie_camera'])?></td></tr>
<tr><th>Sounds</th><td><?=htmlspecialchars($device['sounds'])?></td></tr>
<tr><th>Comms</th><td><?=htmlspecialchars($device['comms'])?></td></tr>
<tr><th>Features</th><td><?=nl2br(htmlspecialchars($device['features']))?></td></tr>
</table>

<?php if($review1 || $review2): ?>
<div style="text-align:center;margin-top:20px;">
  <?php if($review1): ?>
    <a href="<?=htmlspecialchars($review1)?>" target="_blank" class="review-btn">Review 1</a>
  <?php endif; ?>
  <?php if($review2): ?>
    <a href="<?=htmlspecialchars($review2)?>" target="_blank" class="review-btn">Review 2</a>
  <?php endif; ?>
</div>
<?php endif; ?>

</div>
</body>
</html>