<?php
include 'db.php';

// Fetch laptops
$result = $conn->query("SELECT id, laptop_name, brand, main_image FROM laptops ORDER BY id ASC");

// Fetch distinct brands for filter
$brands_result = $conn->query("SELECT DISTINCT brand FROM laptops ORDER BY brand ASC");
$brands = [];
while($b = $brands_result->fetch_assoc()){
    $brands[] = $b['brand'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Laptops - Tech Knowledge Hub</title>
<style>
:root{
  --bg-1:#0e0f1a;
  --bg-2:#1b1f35;
  --accent:#00b7ff;
  --accent2:#ff008c;
  --text-soft:#dbe8ff;
  --radius:14px;
}
body { font-family:Poppins,sans-serif; background:linear-gradient(180deg,var(--bg-1),var(--bg-2)); color:#fff; margin:0; padding:0; }
header { display:flex; justify-content:space-between; align-items:center; padding:16px 24px; background:rgba(255,255,255,0.05); border-bottom:1px solid rgba(255,255,255,0.07); position:sticky; top:0; backdrop-filter:blur(8px); z-index:100; }
.logo { font-weight:700; color:var(--accent); font-size:1.2rem; letter-spacing:0.5px; }
nav a { color:#fff; text-decoration:none; margin-left:20px; font-weight:500; transition:0.2s; }
nav a:hover { color:var(--accent); }
.search-bar { display:flex; justify-content:center; margin:20px 0; }
.search-bar input { padding:12px 18px; border-radius:var(--radius) 0 0 var(--radius); border:none; width:300px; font-size:1rem; outline:none; background:rgba(255,255,255,0.1); color:#fff; }
.search-bar input::placeholder { color:var(--text-soft); }
.search-bar button { padding:12px 18px; border:none; border-radius:0 var(--radius) var(--radius) 0; background:var(--accent); color:#fff; font-weight:600; cursor:pointer; transition:0.2s; }
.search-bar button:hover { background:var(--accent2); }
.container { max-width:1200px; margin:0 auto; padding:0 20px; }
.row { display:flex; justify-content:center; gap:20px; margin-bottom:20px; flex-wrap:nowrap; }
.card { width:350px; height:350px; background:#1b1f35; border-radius:10px; overflow:hidden; text-align:center; display:flex; flex-direction:column; align-items:center; transition:0.3s; cursor:pointer; }
.card:hover { transform:translateY(-4px); }
.card img { width:260px; height:260px; object-fit:cover; margin-top:10px; border-radius:6px; }
.card span { margin-top:10px; font-weight:bold; color:var(--accent); }
select { padding:8px 12px; margin-bottom:15px; border-radius:8px; border:none; background:rgba(255,255,255,0.1); color:#fff; }
@media(max-width:768px){ .card{width:48%; height:auto;} .search-bar input{width:200px;} }
@media(max-width:480px){ .card{width:100%; height:auto;} }
</style>
</head>
<body>

<header>
  <div class="logo">Tech Knowledge Hub</div>
  <nav>
    <a href="index.php">Home</a>
    <a href="laptops.php">Laptops</a>
    <a href="aboutus.php">About Us</a>
    <a href="privecy.php">Privacy</a>
  </nav>
</header>

<div class="search-bar">
  <input type="text" id="searchInput" placeholder="Search laptops...">
  <button onclick="searchLaptop()">Search</button>
</div>

<div style="text-align:center;margin-bottom:20px;">
  <select id="brandFilter" onchange="searchLaptop()">
    <option value="">All Brands</option>
    <?php foreach($brands as $bName){ echo "<option value='".htmlspecialchars($bName)."'>$bName</option>"; } ?>
  </select>
</div>

<div class="container" id="laptopContainer">
<?php
$counter = 0;
if($result->num_rows>0){
    echo '<div class="row">';
    while($row = $result->fetch_assoc()){
        $id = $row['id'];
        $name = htmlspecialchars($row['laptop_name']);
        $brand = htmlspecialchars($row['brand']);
        $imgPath = !empty($row['main_image']) ? $row['main_image'] : 'uploads/placeholder.png';

        echo "<a class='card' href='laptopdetail.php?id=$id' data-name='$name' data-brand='$brand'>
                <img src='$imgPath' alt='$name'>
                <span>$name</span>
              </a>";

        $counter++;
        if($counter % 3 == 0){ echo '</div><div class="row">'; }
    }
    echo '</div>';
}else{
    echo "<p style='color:#fff;text-align:center;width:100%;'>No laptops found.</p>";
}
?>
</div>

<script>
function searchLaptop(){
    let input = document.getElementById('searchInput').value.toLowerCase();
    let selectedBrand = document.getElementById('brandFilter').value.toLowerCase();
    let cards = document.querySelectorAll('#laptopContainer .card');

    cards.forEach(card=>{
        let name = card.getAttribute('data-name').toLowerCase();
        let brand = card.getAttribute('data-brand').toLowerCase();
        if(name.includes(input) && (selectedBrand === "" || brand === selectedBrand)){
            card.style.display='flex';
        } else {
            card.style.display='none';
        }
    });
}
</script>

</body>
</html>