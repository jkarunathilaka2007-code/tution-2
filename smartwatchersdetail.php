<?php
include 'db.php';
$id=isset($_GET['id'])?(int)$_GET['id']:0;
if($id<=0) die("Invalid ID");

$stmt=$conn->prepare("SELECT * FROM smartwatchers WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$res=$stmt->get_result();
if($res->num_rows===0) die("Smartwatch not found");
$watch=$res->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=htmlspecialchars($watch['model_name'])?></title>
<style>
body{font-family:Poppins,sans-serif;background:#0e0f1a;color:#fff;margin:0;padding:20px;}
.container{max-width:900px;margin:0 auto;}
h2{color:#00b7ff;text-align:center;}
img#mainImg{
    width:auto;       /* original width */
    height:auto;      /* original height */
    max-width:100%;   /* responsive */
    display:block;
    margin:0 auto 20px;
    border-radius:10px;
}
.extra{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin-bottom:20px;}
.extra img{width:100px;height:100px;object-fit:cover;border-radius:8px;cursor:pointer;transition:0.3s;}
.extra img:hover{transform:scale(1.05);}
table{width:100%;border-collapse:collapse;margin-top:15px;}
table th,table td{padding:10px;border-bottom:1px solid rgba(255,255,255,0.1);}
table th{background:rgba(255,255,255,0.05);width:30%;}
.review-btn{display:inline-block;margin:5px;padding:10px 20px;background:#00b7ff;color:#fff;border-radius:10px;text-decoration:none;transition:0.3s;}
.review-btn:hover{background:#ff008c;}
.back-link{display:inline-block;margin-bottom:15px;color:#00b7ff;text-decoration:none;}
</style>
</head>
<body>

<div class="container">
<a href="smartwatches.php" class="back-link">&larr; Back to List</a>
<h2><?=htmlspecialchars($watch['model_name'])?></h2>

<img src="<?=!empty($watch['main_image'])?$watch['main_image']:'uploads/placeholder.png'?>" id="mainImg">

<?php if(!empty($watch['extra_images'])){
$extras=explode(",",$watch['extra_images']);
echo '<div class="extra">';
foreach($extras as $img){
    echo "<img src='".htmlspecialchars($img)."' onclick='document.getElementById(\"mainImg\").src=this.src'>";
}
echo '</div>'; } ?>

<table>
<?php
foreach($watch as $k=>$v){
    if(in_array($k,['id','main_image','extra_images','review_link1','review_link2'])) continue;
    echo "<tr><th>".ucwords(str_replace("_"," ",$k))."</th><td>".htmlspecialchars($v)."</td></tr>";
}
?>
</table>

<?php if(!empty($watch['review_link1']) || !empty($watch['review_link2'])): ?>
<div style="text-align:center;margin-top:20px;">
<?php if(!empty($watch['review_link1'])): ?>
<a href="<?=htmlspecialchars($watch['review_link1'])?>" target="_blank" class="review-btn">Review 1</a>
<?php endif; ?>
<?php if(!empty($watch['review_link2'])): ?>
<a href="<?=htmlspecialchars($watch['review_link2'])?>" target="_blank" class="review-btn">Review 2</a>
<?php endif; ?>
</div>
<?php endif; ?>

</div>
</body>
</html>