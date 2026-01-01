<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Laptop Details</title>
  <style>
    body{
      font-family:Poppins, sans-serif;
      background:#0f172a;
      color:#fff;
      display:flex;
      justify-content:center;
      align-items:center;
      height:100vh;
    }
    form{
      background:rgba(255,255,255,0.05);
      padding:25px;
      border-radius:10px;
      width:600px;
      box-shadow:0 0 15px rgba(0,0,0,0.3);
      overflow-y:auto;
      max-height:90vh;
    }
    h2{
      text-align:center;
      margin-bottom:15px;
      color:#38bdf8;
    }
    label{
      display:block;
      margin-top:10px;
    }
    input, textarea{
      width:100%;
      padding:8px;
      margin-top:4px;
      border:none;
      border-radius:6px;
    }
    input[type="file"]{
      background:#1e293b;
      color:#fff;
      padding:8px;
      border-radius:6px;
    }
    button{
      background:#38bdf8;
      border:none;
      padding:10px 20px;
      margin-top:15px;
      width:100%;
      border-radius:8px;
      color:#000;
      font-weight:bold;
      cursor:pointer;
      transition:0.3s;
    }
    button:hover{
      background:#0ea5e9;
    }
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

<form method="POST" enctype="multipart/form-data">
  <h2>Add New Laptop</h2>

  <label>Brand:</label>
  <input type="text" name="brand" required>

  <label>Laptop Name:</label>
  <input type="text" name="laptop_name" required>

  <label>Main Image:</label>
  <input type="file" name="main_image" accept="image/*" required>

  <label>Extra Images (multiple):</label>
  <input type="file" name="extra_images[]" accept="image/*" multiple>

  <label>Processor:</label>
  <input type="text" name="processor">

  <label>Chipset:</label>
  <input type="text" name="chipset">

  <label>Storage:</label>
  <input type="text" name="storage">

  <label>Memory:</label>
  <input type="text" name="memory">

  <label>Display:</label>
  <input type="text" name="display">

  <label>Graphics:</label>
  <input type="text" name="graphics">

  <label>Screen to body ratio:</label>
  <input type="text" name="screen_to_body_ratio">

  <label>Color Gamut:</label>
  <input type="text" name="color_gamut">

  <label>Brightness:</label>
  <input type="text" name="brightness">

  <label>Dimensions:</label>
  <input type="text" name="dimensions">

  <label>Weight:</label>
  <input type="text" name="weight">

  <label>Battery Type:</label>
  <input type="text" name="battery_type">

  <label>Battery Life:</label>
  <input type="text" name="battery_life">

  <label>Battery Recharge Time:</label>
  <input type="text" name="battery_recharge_time">

  <label>Wireless:</label>
  <input type="text" name="wireless">

  <label>Product Color:</label>
  <input type="text" name="product_color">

  <label>Keyboard:</label>
  <input type="text" name="keyboard">

  <label>Camera:</label>
  <input type="text" name="camera">

  <label>Audio:</label>
  <input type="text" name="audio">

  <label>Pointing Device:</label>
  <input type="text" name="pointing_device">

  <label>Ports:</label>
  <textarea name="ports" rows="2"></textarea>

  <label>Power Supply Type:</label>
  <input type="text" name="power_supply_type">

  <label>Operating System:</label>
  <input type="text" name="operating_system">

  <label>Review Link 1:</label>
  <input type="text" name="review_link1">

  <label>Review Link 2:</label>
  <input type="text" name="review_link2">

  <button type="submit" name="save">Save</button>
  <button type="button" class="back-btn" onclick="window.location.href='pagecustermize.php'">Back</button>
</form>

<?php
if (isset($_POST['save'])) {
    // ----------- Upload main image ------------
    $mainImageName = $_FILES['main_image']['name'];
    $mainTmpName = $_FILES['main_image']['tmp_name'];
    $mainPath = "uploads/" . uniqid() . "_" . basename($mainImageName);
    move_uploaded_file($mainTmpName, $mainPath);

    // ----------- Upload extra images ------------
    $extraImages = [];
    if (!empty($_FILES['extra_images']['name'][0])) {
        foreach ($_FILES['extra_images']['tmp_name'] as $key => $tmp_name) {
            $imgName = $_FILES['extra_images']['name'][$key];
            $imgPath = "uploads/" . uniqid() . "_" . basename($imgName);
            move_uploaded_file($tmp_name, $imgPath);
            $extraImages[] = $imgPath;
        }
    }
    $extraImagesStr = implode(",", $extraImages);

    // ----------- Insert to DB ------------
    $sql = "INSERT INTO laptops (
      brand, laptop_name, main_image, extra_images, processor, chipset, storage, memory, display, graphics,
      screen_to_body_ratio, color_gamut, brightness, dimensions, weight,
      battery_type, battery_life, battery_recharge_time, wireless, product_color, keyboard, camera,
      audio, pointing_device, ports, power_supply_type, operating_system, review_link1, review_link2
    ) VALUES (
      '{$_POST['brand']}','{$_POST['laptop_name']}','$mainPath','$extraImagesStr','{$_POST['processor']}','{$_POST['chipset']}',
      '{$_POST['storage']}','{$_POST['memory']}','{$_POST['display']}','{$_POST['graphics']}',
      '{$_POST['screen_to_body_ratio']}','{$_POST['color_gamut']}','{$_POST['brightness']}',
      '{$_POST['dimensions']}','{$_POST['weight']}','{$_POST['battery_type']}','{$_POST['battery_life']}',
      '{$_POST['battery_recharge_time']}','{$_POST['wireless']}','{$_POST['product_color']}',
      '{$_POST['keyboard']}','{$_POST['camera']}','{$_POST['audio']}','{$_POST['pointing_device']}',
      '{$_POST['ports']}','{$_POST['power_supply_type']}','{$_POST['operating_system']}',
      '{$_POST['review_link1']}','{$_POST['review_link2']}'
    )";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Laptop details added successfully!');</script>";
    } else {
        echo "<script>alert('Database Error: " . $conn->error . "');</script>";
    }
}
?>
</body>
</html>