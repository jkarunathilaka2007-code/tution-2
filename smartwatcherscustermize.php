<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Add Smartwatch - Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body{margin:0;font-family:'Poppins',sans-serif;background:#0f172a;color:#fff;display:flex;justify-content:center;align-items:flex-start;padding:20px;}
form{background:rgba(255,255,255,0.05);padding:25px;border-radius:12px;width:100%;max-width:700px;overflow-y:auto;max-height:90vh;box-shadow:0 0 20px rgba(0,0,0,0.4);}
h2{text-align:center;color:#38bdf8;margin-bottom:15px;}
label{display:block;margin-top:10px;font-weight:600;}
input, textarea{width:100%;padding:8px;margin-top:4px;border:none;border-radius:6px;background:#1e293b;color:#fff;}
textarea{resize:none;}
input[type="file"]{padding:6px;}
button{width:100%;padding:12px;margin-top:15px;border:none;border-radius:8px;font-weight:700;cursor:pointer;transition:0.3s;}
button.save{background:#38bdf8;color:#000;}
button.save:hover{background:#0ea5e9;}
button.back{background:#64748b;color:#fff;margin-top:10px;}
button.back:hover{background:#475569;}
.preview-img{width:150px;height:150px;object-fit:cover;margin-top:10px;border-radius:8px;border:1px solid rgba(255,255,255,0.2);}
.extra-preview{display:flex;flex-wrap:wrap;gap:10px;margin-top:10px;}
.notification{position:fixed;top:20px;right:20px;padding:15px;background:#38bdf8;color:#000;border-radius:8px;z-index:9999;}
</style>
</head>
<body>

<form method="POST" enctype="multipart/form-data">
<h2>Add New Smartwatch</h2>

<label>Brand / Manufacturer:</label>
<input type="text" name="brand" required>

<label>Model Name / Number:</label>
<input type="text" name="model_name" required>

<label>Display Type & Size:</label>
<input type="text" name="display_type_size">

<label>Resolution:</label>
<input type="text" name="resolution">

<label>Touchscreen:</label>
<input type="text" name="touchscreen">

<label>Operating System (OS):</label>
<input type="text" name="operating_system">

<label>Processor / Chipset:</label>
<input type="text" name="processor_chipset">

<label>Battery Capacity & Life:</label>
<input type="text" name="battery_capacity_life">

<label>Charging Type:</label>
<input type="text" name="charging_type">

<label>Connectivity:</label>
<input type="text" name="connectivity">

<label>Sensors:</label>
<input type="text" name="sensors">

<label>Water Resistance / IP Rating:</label>
<input type="text" name="water_resistance_ip">

<label>Memory / Storage:</label>
<input type="text" name="memory_storage">

<label>Strap / Build Material:</label>
<input type="text" name="strap_build_material">

<label>Weight & Dimensions:</label>
<input type="text" name="weight_dimensions">

<label>Features:</label>
<textarea name="features" rows="3"></textarea>

<label>Main Image:</label>
<input type="file" name="main_image" accept="image/*" onchange="previewMain(event)">
<img id="mainPreview" class="preview-img" src="">

<label>Extra Images:</label>
<input type="file" name="extra_images[]" accept="image/*" multiple onchange="previewExtra(event)">
<div id="extraPreview" class="extra-preview"></div>

<label>Review Link 1:</label>
<input type="text" name="review_link1">

<label>Review Link 2:</label>
<input type="text" name="review_link2">

<button type="submit" name="save" class="save">Save</button>
<button type="button" class="back" onclick="window.location.href='pagecustermize.php'">Back</button>
</form>

<script>
function previewMain(event){
    const output=document.getElementById('mainPreview');
    output.src=URL.createObjectURL(event.target.files[0]);
}
function previewExtra(event){
    const container=document.getElementById('extraPreview');
    container.innerHTML='';
    for(let i=0;i<event.target.files.length;i++){
        const img=document.createElement('img');
        img.src=URL.createObjectURL(event.target.files[i]);
        img.className='preview-img';
        container.appendChild(img);
    }
}
</script>

<?php
if(isset($_POST['save'])){
    $mainPath='';
    if(!empty($_FILES['main_image']['name'])){
        $mainPath='uploads/'.uniqid().'_'.basename($_FILES['main_image']['name']);
        move_uploaded_file($_FILES['main_image']['tmp_name'],$mainPath);
    }

    $extraImages=[];
    if(!empty($_FILES['extra_images']['name'][0])){
        foreach($_FILES['extra_images']['tmp_name'] as $k=>$tmp){
            $imgPath='uploads/'.uniqid().'_'.basename($_FILES['extra_images']['name'][$k]);
            move_uploaded_file($tmp,$imgPath);
            $extraImages[]=$imgPath;
        }
    }
    $extraStr=implode(",",$extraImages);

    $sql="INSERT INTO smartwatchers 
    (brand,model_name,display_type_size,resolution,touchscreen,operating_system,processor_chipset,battery_capacity_life,charging_type,connectivity,sensors,water_resistance_ip,memory_storage,strap_build_material,weight_dimensions,features,main_image,extra_images,review_link1,review_link2)
    VALUES
    ('{$_POST['brand']}','{$_POST['model_name']}','{$_POST['display_type_size']}','{$_POST['resolution']}','{$_POST['touchscreen']}','{$_POST['operating_system']}','{$_POST['processor_chipset']}','{$_POST['battery_capacity_life']}','{$_POST['charging_type']}','{$_POST['connectivity']}','{$_POST['sensors']}','{$_POST['water_resistance_ip']}','{$_POST['memory_storage']}','{$_POST['strap_build_material']}','{$_POST['weight_dimensions']}','{$_POST['features']}','$mainPath','$extraStr','{$_POST['review_link1']}','{$_POST['review_link2']}')";

    if($conn->query($sql)===TRUE){
        echo "<script>
            const notif=document.createElement('div');
            notif.className='notification';
            notif.innerText='Smartwatch added successfully!';
            document.body.appendChild(notif);
            setTimeout(()=>{notif.remove();},3000);
            window.scrollTo({top:0,behavior:'smooth'});
        </script>";
    }else{
        echo "<script>alert('Error: ".$conn->error."');</script>";
    }
}
?>
</body>
</html>