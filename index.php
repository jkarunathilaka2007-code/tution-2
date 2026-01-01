<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Tech Knowledge Hub</title>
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
body{font-family:"Poppins",sans-serif;background:linear-gradient(180deg,var(--bg-1),var(--bg-2));color:#fff;line-height:1.5;}
header{display:flex;justify-content:space-between;align-items:center;padding:16px 24px;background:rgba(255,255,255,0.05);border-bottom:1px solid rgba(255,255,255,0.07);position:sticky;top:0;backdrop-filter:blur(8px);z-index:100;}
.logo{font-weight:700;color:var(--accent);font-size:1.2rem;letter-spacing:0.5px;}
nav a{color:#fff;text-decoration:none;margin-left:20px;font-weight:500;transition:0.2s;}
nav a:hover{color:var(--accent);}
.hero{min-height:70vh;display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center;padding:80px 16px 40px;background: url('bg.jpg') center/cover no-repeat;position: relative;overflow: hidden;}
.hero::before{content:'';position:absolute;top:0; left:0; right:0; bottom:0;background: rgba(0,0,0,0.5);z-index:0;}
.hero h1, .hero p, .hero-btns{opacity:0;transform: translateY(30px);animation: fadeUp 1s forwards;position: relative;z-index:1;}
.hero h1{animation-delay:0.3s; font-size:2.8rem; color:var(--accent);}
.hero p{animation-delay:0.6s; max-width:700px; color:var(--text-soft);}
.hero-btns{animation-delay:0.9s;display:flex;gap:16px;flex-wrap:wrap;justify-content:center;}
@keyframes fadeUp{to{opacity:1;transform:translateY(0);}}
.btn{background:var(--accent);color:#fff;border:none;border-radius:var(--radius);padding:12px 30px;font-size:1rem;font-weight:600;cursor:pointer;transition:all 0.25s ease;text-decoration:none;}
.btn:hover{transform:translateY(-3px);background:var(--accent2);}
.categories-section{padding:60px 16px;text-align:center;}
.categories-section h2{font-size:2rem;color:var(--accent);margin-bottom:40px;}
.category-grid{display:flex;flex-wrap:wrap;justify-content:center;gap:20px;}
.category-card{width:160px;height:160px;border-radius:18px;display:flex;flex-direction:column;align-items:center;justify-content:center;color:white;font-weight:600;cursor:pointer;transition:all 0.3s ease;box-shadow:0 6px 15px rgba(0,0,0,0.3);position:relative;overflow:hidden;}
.category-card::after{content:'';position:absolute;inset:0;background: rgba(0,0,0,0.2);opacity:0;transition:opacity 0.3s ease;border-radius:18px;}
.category-card:hover::after{opacity:1;}
.category-card .icon{font-size:2.5em;margin-bottom:10px;transition: transform 0.3s ease;}
.category-card:hover .icon{transform: rotate(10deg) scale(1.1);}
.category-card h3{margin:0; font-size:1em;}
.devices{padding:60px 16px;max-width:1100px;margin:auto;}
.devices h2{text-align:center;font-size:1.8rem;color:var(--accent);margin-bottom:40px;}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:24px;}
.trend-card{background: rgba(255,255,255,0.05);border-radius: var(--radius);padding: 20px;text-align: center;transition: all 0.3s ease;box-shadow: 0 4px 15px rgba(0,0,0,0.2);}
.trend-card:hover{background: var(--accent);transform: translateY(-8px);box-shadow: 0 10px 25px rgba(0,183,255,0.4);}
.trend-card img{width:100%;height:180px;object-fit:cover;border-radius:var(--radius);margin-bottom:12px;}
.trend-card h3{font-size:1.1rem;font-weight:600;color:#fff;}
.feature-card{transition:all 0.3s ease;opacity:0;transform:translateY(30px);animation:fadeUp 1s forwards;margin:10px;}
.feature-card:hover{transform:translateY(-8px) scale(1.05);background:linear-gradient(135deg,#ff008c,#ff63a5);}
.testimonial-card{transition:all 0.3s ease;}
.testimonial-card:hover{transform:translateY(-5px);background:var(--accent);}
.blog-card{transition:all 0.3s ease;}
.blog-card:hover{transform:translateY(-5px);background:var(--accent);}
.newsletter input{outline:none;}
.newsletter button:hover{transform:translateY(-3px);}
footer a{transition:0.2s;}
@media(max-width:700px){.hero h1{font-size:2rem;}nav{display:none;}.hero p{font-size:0.95rem;}.btn{padding:10px 24px;font-size:0.95rem;}.trend-card img{height:150px;}.category-card{width:140px;height:140px;}.feature-card{max-width:90%;margin:auto;}}
</style>
</head>
<body>

<header>
  <div class="logo">Tech Knowledge Hub</div>
  <nav>
    <a href="#">Home</a>
    <a href="#categories">Devices</a>
    <a href="aboutus.php">About Us</a>
    <a href="privecy.php">Privacy</a>
  </nav>
</header>

<section class="hero">
  <h1>Discover the Future of Technology</h1>
  <p>Explore insights about the latest smartphones, laptops, smartwatches, and more. Learn, compare, and stay updated with the digital world!</p>
  <div class="hero-btns">
    <a href="login.php" class="btn">Login</a>
    <a href="signin.php" class="btn">Sign Up</a>
  </div>
</section>

<section id="categories" class="categories-section">
  <h2>Explore by Category ⚙</h2>
  <div class="category-grid">
  <?php
  $categories = [
    ["name" => "Mobile Phones", "icon" => "📱", "link" => "phones.php", "color" => "linear-gradient(135deg,#38bdf8,#0ea5e9)"],
    ["name" => "Laptops", "icon" => "💻", "link" => "laptops.php", "color" => "linear-gradient(135deg,#4ade80,#16a34a)"],
    ["name" => "Smartwatches", "icon" => "⌚", "link" => "smartwatches.php", "color" => "linear-gradient(135deg,#a855f7,#7e22ce)"],
    ["name" => "Cameras", "icon" => "📷", "link" => "cameras.php", "color" => "linear-gradient(135deg,#f97316,#ea580c)"],
    ["name" => "All Devices", "icon" => "⚡", "link" => "alldevices.php", "color" => "linear-gradient(135deg,#facc15,#eab308)"]
  ];
  foreach ($categories as $cat) {
    echo "<div class='category-card' style='background:{$cat['color']}' data-link='{$cat['link']}'><div class='icon'>{$cat['icon']}</div><h3>{$cat['name']}</h3></div>";
  }
  ?>
  </div>
</section>

<section class="devices">
<h2>Trending Devices</h2>
<div class="grid">
<?php
$sql = "SELECT id, name, main_image FROM devices ORDER BY RAND() LIMIT 4";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    echo "<a href='detail.php?id={$row['id']}' class='trend-card'><img src='uploads/{$row['main_image']}' alt='{$row['name']}'><h3>{$row['name']}</h3></a>";
  }
} else {
  echo "<p style='text-align:center;color:gray;'>No devices found.</p>";
}
?>
</div>
</section>

<section class="features-section" style="padding:60px 16px;text-align:center;background:rgba(255,255,255,0.03);">
<h2 style="font-size:2rem;color:var(--accent);margin-bottom:40px;opacity:0;transform:translateY(30px);animation:fadeUp 1s forwards;animation-delay:0.3s;">Why Choose Tech Knowledge Hub?</h2>
<div class="features-grid" style="display:flex;flex-wrap:wrap;justify-content:center;gap:20px;max-width:1100px;margin:auto;">
<?php
$features = [
  ["icon"=>"💡","title"=>"Expert Reviews","text"=>"Get honest and detailed reviews of the latest tech gadgets."],
  ["icon"=>"⚡","title"=>"Latest Updates","text"=>"Stay ahead with the newest trends and tech news."],
  ["icon"=>"📊","title"=>"Compare Devices","text"=>"Easily compare specifications and prices of devices."],
  ["icon"=>"🌐","title"=>"Global Insights","text"=>"Insights and analysis from tech markets worldwide."]
];
foreach($features as $f){
  echo "<div class='feature-card' style='background:linear-gradient(135deg,#0ea5e9,#3b82f6);padding:30px;border-radius:var(--radius);flex:1 1 220px;max-width:250px;color:#fff;text-align:center;margin:10px;'>
    <div style='font-size:2.5rem;margin-bottom:15px;'>{$f['icon']}</div>
    <h3 style='font-size:1.2rem;font-weight:600;margin-bottom:10px;'>{$f['title']}</h3>
    <p style='font-size:0.95rem;'>{$f['text']}</p>
  </div>";
}
?>
</div>
</section>

<script>
document.querySelectorAll('.category-card').forEach(card=>{
  card.addEventListener('mouseenter',()=>{card.style.transform='scale(1.07)';});
  card.addEventListener('mouseleave',()=>{card.style.transform='scale(1)';});
  card.addEventListener('click',()=>{window.location.href=card.dataset.link;});
});
</script>

<footer>© 2025 Tech Knowledge Hub — Created by Janith</footer>
</body>
</html>