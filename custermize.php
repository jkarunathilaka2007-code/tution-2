<?php
require_once 'db.php';

if($_SERVER['REQUEST_METHOD']=="POST"){
    $brand = $_POST['brand'];
    $name = $_POST['name'];
    $ram = $_POST['ram'];
    $storage = $_POST['storage'];
    $battery = $_POST['battery'];
    $network = $_POST['network'];
    $launch = $_POST['launch'];
    $body = $_POST['body'];
    $display = $_POST['display'];
    $platform = $_POST['platform'];
    $memory = $_POST['memory'];
    $main_camera = $_POST['main_camera'];
    $selfie_camera = $_POST['selfie_camera'];
    $sounds = $_POST['sounds'];
    $comms = $_POST['comms'];
    $features = $_POST['features'];
    $review1 = $_POST['review1'];
    $review2 = $_POST['review2'];

    // main image upload
    $mainImageFilename="";
    if(isset($_FILES['main_image']) && $_FILES['main_image']['error']==0){
        $ext = pathinfo($_FILES['main_image']['name'], PATHINFO_EXTENSION);
        $mainImageFilename = uniqid().".$ext";
        move_uploaded_file($_FILES['main_image']['tmp_name'], "uploads/$mainImageFilename");
    }

    $stmt = $mysqli->prepare("INSERT INTO devices (brand, name, main_image, ram, storage, battery, network, launch, body, display, platform, memory, main_camera, selfie_camera, sounds, comms, features, review1, review2) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("sssssssssssssssssss", $brand, $name, $mainImageFilename, $ram, $storage, $battery, $network, $launch, $body, $display, $platform, $memory, $main_camera, $selfie_camera, $sounds, $comms, $features, $review1, $review2);
    if($stmt->execute()){
        echo "<p style='color:green;'>Device saved successfully!</p>";
    }else{
        echo "<p style='color:red;'>Error: ".$stmt->error."</p>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Add Device</title>
<style>
body{font-family:Arial,sans-serif;background:#111;color:#fff;padding:20px;}
form{max-width:600px;margin:0 auto;background:#1b1f35;padding:20px;border-radius:10px;}
input,textarea{width:100%;margin:8px 0;padding:10px;border-radius:6px;border:none;}
button{padding:12px 20px;background:#00b7ff;border:none;color:#fff;border-radius:8px;cursor:pointer;}
button:hover{background:#ff008c;}
label{font-weight:600;margin-top:10px;display:block;}
 .back-btn{
      background:#64748b;
      color:#fff;
      margin-top:10px;
    }
    .back-btn:hover{
      background:#475569;
    }
</style>
</head>
<body>
<h2 style="text-align:center;">Add New Mobile</h2>
<form method="post" enctype="multipart/form-data">
<label>Brand:</label>
<input type="text" name="brand" placeholder="Enter device brand" required>
<label>Device Name:</label>
<input type="text" name="name" required>
<label>Main Image:</label>
<input type="file" name="main_image" accept="image/*" required>
<label>RAM:</label><input type="text" name="ram">
<label>Storage:</label><input type="text" name="storage">
<label>Battery:</label><input type="text" name="battery">
<label>Network:</label><input type="text" name="network">
<label>Launch:</label><input type="text" name="launch">
<label>Body:</label><input type="text" name="body">
<label>Display:</label><input type="text" name="display">
<label>Platform:</label><input type="text" name="platform">
<label>Memory:</label><input type="text" name="memory">
<label>Main Camera:</label><input type="text" name="main_camera">
<label>Selfie Camera:</label><input type="text" name="selfie_camera">
<label>Sounds:</label><input type="text" name="sounds">
<label>Comms:</label><input type="text" name="comms">
<label>Features:</label><textarea name="features"></textarea>
<label>YouTube Review 1:</label><input type="url" name="review1" placeholder="https://www.youtube.com/...">
<label>YouTube Review 2:</label><input type="url" name="review2" placeholder="https://www.youtube.com/...">
<button type="submit">Save Device</button>
<button type="button" class="back-btn" onclick="window.location.href='pagecustermize.php'">Back</button>
</form>
</body>
</html>