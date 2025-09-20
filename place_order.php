<?php
session_start();
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_SESSION['cart'])) {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $payment_method = $_POST['payment_method'];
    
    // คำนวณราคารวม
    $total = 0;
    foreach ($_SESSION['cart'] as $product) {
        $total += $product['price'] * $product['quantity'];
    }

    // ===== แก้ไขจุดที่ 1: เพิ่มการตั้งค่า status เริ่มต้น =====
    $initial_status = 'รอตรวจสอบ';
    $stmt = $conn->prepare("INSERT INTO orders (customer_name, customer_address, customer_phone, payment_method, status, total_amount) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssd", $name, $address, $phone, $payment_method, $initial_status, $total);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    // ===== แก้ไขจุดที่ 2: บันทึกรายการสินค้าให้ถูกต้อง =====
    $stmt_items = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price, options_text) VALUES (?, ?, ?, ?, ?)");
    
    // แก้ไข Loop ให้ดึงข้อมูลจากใน Array ของตะกร้าให้ถูกต้อง
    foreach ($_SESSION['cart'] as $cart_key => $product) {
        // สร้างข้อความสำหรับแสดงตัวเลือก (เช่น สี: Blue Titanium, ความจุ: 256GB)
        $options_text = '';
        if (!empty($product['color'])) {
            $options_text .= 'สี: ' . $product['color'];
        }
        if (!empty($product['storage'])) {
            $options_text .= (!empty($options_text) ? ', ' : '') . 'ความจุ: ' . $product['storage'];
        }

        // ดึง product_id ที่ถูกต้องจาก $product['id'] ไม่ใช่จาก key ของตะกร้า
        $product_id = $product['id']; 
        
        $stmt_items->bind_param("iiids", $order_id, $product_id, $product['quantity'], $product['price'], $options_text);
        $stmt_items->execute();
    }

    // 3. แยกไปตามวิธีชำระเงิน (ส่วนนี้เหมือนเดิม)
    if ($payment_method === 'qr_promptpay') {
        header('Location: payment_qr.php?order_id=' . $order_id);
    } else {
        header('Location: receipt.php?order_id=' . $order_id);
    }
    exit();

} else {
    header('Location: index.php');
    exit();
}