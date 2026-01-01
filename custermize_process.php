<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $device_name = $_POST['device_name'];
    $display_size = $_POST['display_size'];
    $camera = $_POST['camera'];
    $ram = $_POST['ram'];
    $battery = $_POST['battery'];
    $network = $_POST['network'];
    $launch = $_POST['launch'];
    $body = $_POST['body'];

    // Image upload
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir);
    $target_file = $target_dir . basename($_FILES["image"]["name"]);

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $stmt = $conn->prepare("INSERT INTO devices (device_name, image, display_size, camera, ram, battery, network, launch, body) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssss", $device_name, $target_file, $display_size, $camera, $ram, $battery, $network, $launch, $body);

        if ($stmt->execute()) {
            echo "<script>
                alert('✅ Device added successfully!');
                window.location='custermize.php';
            </script>";
        } else {
            echo "Database Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "❌ Image upload failed.";
    }

    $conn->close();
}
?>