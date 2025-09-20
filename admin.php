<?php
require 'db_connect.php'; // ใช้ไฟล์เชื่อมต่อฐานข้อมูลเดิม

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    
    // การจัดการไฟล์อัปโหลด
    $target_dir = "images/"; // โฟลเดอร์ที่เราจะเก็บรูป
    // สร้างชื่อไฟล์ใหม่ที่ไม่ซ้ำกันเพื่อป้องกันการเขียนทับ
    $image_extension = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
    $target_file = $target_dir . uniqid() . '.' . $image_extension;
    
    $uploadOk = 1;

    // ตรวจสอบว่าเป็นไฟล์รูปภาพจริงหรือไม่
    $check = getimagesize($_FILES["image"]["tmp_name"]);
    if($check !== false) {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // อัปโหลดสำเร็จ, บันทึกข้อมูลลง DB
            $sql = "INSERT INTO products (name, price, image_url) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sds", $name, $price, $target_file);
            if ($stmt->execute()) {
                $message = "เพิ่มสินค้า '$name' เรียบร้อยแล้ว!";
            } else {
                $message = "เกิดข้อผิดพลาดในการบันทึกข้อมูล: " . $conn->error;
            }
        } else {
            $message = "ขออภัย, เกิดข้อผิดพลาดในการอัปโหลดไฟล์";
        }
    } else {
        $message = "ไฟล์ที่อัปโหลดไม่ใช่รูปภาพ";
        $uploadOk = 0;
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Admin - เพิ่มสินค้า</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .container { background: #fff; padding: 2rem; border-radius: 8px; box-shadow: 0 0 15px rgba(0,0,0,0.1); width: 400px; }
        h2 { text-align: center; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: .5rem; }
        input[type="text"], input[type="number"], input[type="file"] { width: 100%; padding: .5rem; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: .7rem; background-color: #007bff; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem; }
        button:hover { background-color: #0056b3; }
        .message { text-align: center; padding: 1rem; margin-top: 1rem; border-radius: 4px; background-color: #e2f0e8; color: #3c763d; }
    </style>
</head>
<body>
    <div class="container">
        <h2>เพิ่มสินค้าใหม่</h2>
        <?php if (!empty($message)): ?>
            <div class="message"><?= $message ?></div>
        <?php endif; ?>
        <form action="admin.php" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">ชื่อสินค้า:</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="price">ราคา:</label>
                <input type="number" id="price" name="price" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="image">รูปภาพสินค้า:</label>
                <input type="file" id="image" name="image" required>
            </div>
            <button type="submit">เพิ่มสินค้า</button>
        </form>
    </div>
</body>
</html>