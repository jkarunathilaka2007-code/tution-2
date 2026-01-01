<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Camera Details</title>
  <style>
    body {
      font-family: Poppins, sans-serif;
      background: #0f172a;
      color: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    form {
      background: rgba(255, 255, 255, 0.05);
      padding: 25px;
      border-radius: 10px;
      width: 600px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.3);
      overflow-y: auto;
      max-height: 90vh;
    }
    h2 {
      text-align: center;
      margin-bottom: 15px;
      color: #38bdf8;
    }
    label {
      display: block;
      margin-top: 10px;
    }
    input, textarea {
      width: 100%;
      padding: 8px;
      margin-top: 4px;
      border: none;
      border-radius: 6px;
    }
    input[type="file"] {
      background: #1e293b;
      color: #fff;
      padding: 8px;
      border-radius: 6px;
    }
    button {
      background: #38bdf8;
      border: none;
      padding: 10px 20px;
      margin-top: 15px;
      width: 100%;
      border-radius: 8px;
      color: #000;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover {
      background: #0ea5e9;
    }
    .back-btn {
      background: #64748b;
      color: #fff;
      margin-top: 10px;
    }
    .back-btn:hover {
      background: #475569;
    }
  </style>
</head>
<body>

<form method="POST" enctype="multipart/form-data">
  <h2>Add New Camera</h2>

  <label>Brand:</label>
  <input type="text" name="brand" required>

  <label>Model:</label>
  <input type="text" name="model" required>

  <label>Camera Type:</label>
  <input type="text" name="camera_type">

  <label>Sensor Type:</label>
  <input type="text" name="sensor_type">

  <label>Megapixels:</label>
  <input type="text" name="megapixels">

  <label>Lens / Focal Length:</label>
  <input type="text" name="lens_focal_length">

  <label>Aperture:</label>
  <input type="text" name="aperture">

  <label>Zoom:</label>
  <input type="text" name="zoom">

  <label>ISO Range:</label>
  <input type="text" name="iso_range">

  <label>Shutter Speed:</label>
  <input type="text" name="shutter_speed">

  <label>Image Stabilization:</label>
  <input type="text" name="image_stabilization">

  <label>Display:</label>
  <input type="text" name="display">

  <label>Viewfinder:</label>
  <input type="text" name="viewfinder">

  <label>Video Resolution:</label>
  <input type="text" name="video_resolution">

  <label>Connectivity:</label>
  <input type="text" name="connectivity">

  <label>Battery Life:</label>
  <input type="text" name="battery_life">

  <label>Storage Type:</label>
  <input type="text" name="storage_type">

  <label>Weight:</label>
  <input type="text" name="weight">

  <label>Dimensions:</label>
  <input type="text" name="dimensions">

  <label>Additional Features:</label>
  <textarea name="additional_features" rows="3"></textarea>

  <label>Main Image:</label>
  <input type="file" name="main_image" accept="image/*" required>

  <label>Extra Images (multiple):</label>
  <input type="file" name="extra_images[]" accept="image/*" multiple>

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
    $sql = "INSERT INTO cameras (
      brand, model, camera_type, sensor_type, megapixels, lens_focal_length, aperture, zoom, iso_range,
      shutter_speed, image_stabilization, display, viewfinder, video_resolution, connectivity,
      battery_life, storage_type, weight, dimensions, additional_features,
      main_image, extra_image, review_link1, review_link2
    ) VALUES (
      '{$_POST['brand']}','{$_POST['model']}','{$_POST['camera_type']}','{$_POST['sensor_type']}',
      '{$_POST['megapixels']}','{$_POST['lens_focal_length']}','{$_POST['aperture']}','{$_POST['zoom']}',
      '{$_POST['iso_range']}','{$_POST['shutter_speed']}','{$_POST['image_stabilization']}',
      '{$_POST['display']}','{$_POST['viewfinder']}','{$_POST['video_resolution']}',
      '{$_POST['connectivity']}','{$_POST['battery_life']}','{$_POST['storage_type']}',
      '{$_POST['weight']}','{$_POST['dimensions']}','{$_POST['additional_features']}',
      '$mainPath','$extraImagesStr','{$_POST['review_link1']}','{$_POST['review_link2']}'
    )";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
          alert('Camera details added successfully!');
          window.location.href='pagecustermize.php';
        </script>";
    } else {
        echo "<script>alert('Database Error: " . $conn->error . "');</script>";
    }
}
?>
</body>
</html>