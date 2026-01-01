<?php
require_once 'db.php';
$result = $mysqli->query("SELECT id, brand, name, main_image FROM devices ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Mobile Devices - Tech Knowledge Hub</title>
<style>
:root{
  --bg-1:#0e0f1a;
  --bg-2:#1b1f35;
  --accent:#00b7ff;
  --accent2:#ff008c;
  --text-soft:#dbe8ff;
  --radius:14px;
}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:"Poppins",sans-serif;background:linear-gradient(180deg,var(--bg-1),var(--bg-2));color:#fff;line-height:1.5;padding:0;margin:0;}
header{display:flex;justify-content:space-between;align-items:center;padding:16px 24px;background:rgba(255,255,255,0.05);border-bottom:1px solid rgba(255,255,255,0.07);position:sticky;top:0;backdrop-filter:blur(8px);z-index:100;}
.logo{font-weight:700;color:var(--accent);font-size:1.2rem;letter-spacing:0.5px;}
nav a{color:#fff;text-decoration:none;margin-left:20px;font-weight:500;transition:0.2s;}
nav a:hover{color:var(--accent);}
.search-bar{display:flex;justify-content:center;margin:20px 0;}
.search-bar input{padding:12px 18px;border-radius:var(--radius) 0 0 var(--radius);border:none;width:300px;font-size:1rem;outline:none;background:rgba(255,255,255,0.1);color:#fff;}
.search-bar input::placeholder{color:var(--text-soft);}
.search-bar button{padding:12px 18px;border:none;border-radius:0 var(--radius) var(--radius) 0;background:var(--accent);color:#fff;font-weight:600;cursor:pointer;transition:0.2s;}
.search-bar button:hover{background:var(--accent2);}
.container{max-width:1200px;margin:0 auto;padding:0 20px;}
.grid{display:flex;flex-wrap:wrap;gap:20px;justify-content:center;}
.card{width:220px;height:340px;background:#1b1f35;border-radius:10px;overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,0.3);text-align:center;text-decoration:none;color:#fff;display:flex;flex-direction:column;align-items:center;transition:0.3s;}
.card:hover{transform:translateY(-4px);box-shadow:0 6px 18px rgba(0,0,0,0.5);}
.card img{width:207px;height:292px;object-fit:cover;margin-top:10px;border-radius:6px;}
.card h4{margin:10px 0 0 0;font-size:1rem;font-weight:600;text-align:center;padding:0 5px;}
@media(max-width:768px){.search-bar input{width:200px;}.card{width:48%;height:auto;}}
@media(max-width:480px){.card{width:100%;height:auto;}}
select{padding:8px 12px;margin-bottom:15px;border-radius:8px;border:none;}
</style>
</head>
<body>

<header>
  <div class="logo">Tech Knowledge Hub</div>
  <nav>
    <a href="index.php">Home</a>
    <a href="mobile.php">Devices</a>
    <a href="#">About Us</a>
    <a href="#">Privecy</a>
  </nav>
</header>

<div class="search-bar">
  <input type="text" id="searchInput" placeholder="Search mobile devices..." />
  <button onclick="searchDevice()">Search</button>
</div>

<div style="text-align:center;margin-bottom:20px;">
  <select id="brandFilter" onchange="filterByBrand()">
    <option value="">All Brands</option>
    <?php
    $brands = $mysqli->query("SELECT DISTINCT brand FROM devices ORDER BY brand ASC");
    while($b = $brands->fetch_assoc()){
        $bName = htmlspecialchars($b['brand']);
        echo "<option value='$bName'>$bName</option>";
    }
    ?>
  </select>
</div>

<div class="container">
  <div class="grid" id="deviceGrid">
    <?php
    if($result->num_rows>0){
        while($row=$result->fetch_assoc()){
            $id = $row['id'];
            $name = htmlspecialchars($row['name']);
            $brand = htmlspecialchars($row['brand']);
            $img = $row['main_image'] ? "uploads/".htmlspecialchars($row['main_image']) : "uploads/placeholder.png";
            echo "<a class='card' href='detail.php?id=$id' data-name='$name' data-brand='$brand'>
                    <img src='$img' alt='$name'>
                    <h4>$name</h4>
                  </a>";
        }
    } else {
        echo "<p style='color:#fff;text-align:center;width:100%;'>No devices found.</p>";
    }
    ?>
  </div>
</div>

<script>
function searchDevice(){
    let input = document.getElementById('searchInput').value.toLowerCase();
    let cards = document.querySelectorAll('#deviceGrid .card');
    cards.forEach(card=>{
        let name = card.getAttribute('data-name').toLowerCase();
        let brand = card.getAttribute('data-brand').toLowerCase();
        let selectedBrand = document.getElementById('brandFilter').value.toLowerCase();
        if(name.includes(input) && (selectedBrand === "" || brand === selectedBrand)){
            card.style.display='flex';
        } else {
            card.style.display='none';
        }
    });
}

function filterByBrand(){
    searchDevice(); // reuse same function
}
</script>

</body>
</html>