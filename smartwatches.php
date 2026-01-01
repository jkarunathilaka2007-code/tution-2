<?php
include 'db.php';

$result = $conn->query("SELECT id, brand, model_name, main_image FROM smartwatchers ORDER BY id ASC");
$brands_result = $conn->query("SELECT DISTINCT brand FROM smartwatchers ORDER BY brand ASC");
$brands = [];
while($b = $brands_result->fetch_assoc()){ $brands[] = $b['brand']; }
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Smartwatchers - Tech Knowledge Hub</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
:root{
  --bg-1:#0e0f1a; --bg-2:#1b1f35; --accent:#00b7ff; --accent2:#ff008c; --text-soft:#dbe8ff; --radius:14px;
}
body{font-family:'Poppins',sans-serif;margin:0;background:linear-gradient(180deg,var(--bg-1),var(--bg-2));color:#fff;}
header{display:flex;justify-content:space-between;align-items:center;padding:16px 24px;background:rgba(255,255,255,0.05);border-bottom:1px solid rgba(255,255,255,0.07);position:sticky;top:0;backdrop-filter:blur(8px);z-index:100;}
.logo{font-weight:700;color:var(--accent);font-size:1.2rem;}
nav a{color:#fff;text-decoration:none;margin-left:20px;font-weight:500;transition:0.2s;}
nav a:hover{color:var(--accent);}
.search-bar{display:flex;justify-content:center;margin:20px 0;}
.search-bar input{padding:12px 18px;border-radius:var(--radius) 0 0 var(--radius);border:none;width:250px;font-size:1rem;background:rgba(255,255,255,0.1);color:#fff;}
.search-bar input::placeholder{color:var(--text-soft);}
.search-bar button{padding:12px 18px;border:none;border-radius:0 var(--radius) var(--radius) 0;background:var(--accent);color:#fff;font-weight:600;cursor:pointer;transition:0.2s;}
.search-bar button:hover{background:var(--accent2);}
.container{max-width:1200px;margin:0 auto;padding:0 20px;display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:20px;}
.card{background:#1b1f35;border-radius:var(--radius);overflow:hidden;cursor:pointer;transition:0.3s;display:flex;flex-direction:column;align-items:center;text-align:center;padding:15px;}
.card:hover{transform:translateY(-5px);}
.card img{width:100%;height:300px;object-fit:cover;border-radius:8px;}
.card span{margin-top:10px;font-weight:600;color:var(--accent);}
select{padding:8px 12px;margin-left:10px;border-radius:8px;border:none;background:rgba(255,255,255,0.1);color:#fff;}
@media(max-width:768px){.search-bar input{width:150px;}}
</style>
</head>
<body>

<header>
  <div class="logo">Tech Knowledge Hub</div>
  <nav>
    <a href="index.php">Home</a>
    <a href="index.php#categories.php">Devices</a>
    <a href="aboutus.php">About Us</a>
    <a href="privacy.php">Privacy</a>
  </nav>
</header>

<div class="search-bar">
  <input type="text" id="searchInput" placeholder="Search smartwatches...">
  <select id="brandFilter" onchange="searchWatch()">
    <option value="">All Brands</option>
    <?php foreach($brands as $bName){ echo "<option value='".htmlspecialchars($bName)."'>$bName</option>"; } ?>
  </select>
  <button onclick="searchWatch()">Search</button>
</div>

<div class="container" id="watchContainer">
<?php
if($result->num_rows>0){
    while($row=$result->fetch_assoc()){
        $id=$row['id'];
        $name=htmlspecialchars($row['model_name']);
        $brand=htmlspecialchars($row['brand']);
        $img=!empty($row['main_image'])?$row['main_image']:'uploads/placeholder.png';
        echo "<a class='card' href='smartwatchersdetail.php?id=$id' data-name='$name' data-brand='$brand'>
                <img src='$img' alt='$name'>
                <span>$name</span>
              </a>";
    }
}else{ echo "<p style='text-align:center;width:100%;'>No smartwatches found.</p>"; }
?>
</div>

<script>
function searchWatch(){
    let input=document.getElementById('searchInput').value.toLowerCase();
    let selected=document.getElementById('brandFilter').value.toLowerCase();
    let cards=document.querySelectorAll('#watchContainer .card');
    cards.forEach(card=>{
        let name=card.getAttribute('data-name').toLowerCase();
        let brand=card.getAttribute('data-brand').toLowerCase();
        card.style.display = (name.includes(input) && (selected==="" || brand===selected)) ? 'flex' : 'none';
    });
}
</script>

</body>
</html>