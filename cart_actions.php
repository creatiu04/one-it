<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = isset($_GET['action']) ? $_GET['action'] : '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($action === 'add' && $id > 0) {
    // รับค่าสี, ความจุ, และจำนวน
    $color = isset($_POST['color']) ? $_POST['color'] : null;
    $storage = isset($_POST['storage']) ? $_POST['storage'] : null;
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1; // รับค่าจำนวน
    if ($quantity < 1) $quantity = 1; // ป้องกันจำนวนติดลบ

    // สร้าง key ที่ไม่ซ้ำกันสำหรับสินค้าที่มีตัวเลือกต่างกัน
    $cart_key = $id . ($color ? "-".trim($color) : "") . ($storage ? "-".trim($storage) : "");
    
    if (isset($_SESSION['cart'][$cart_key])) {
        // ถ้ามีอยู่แล้ว ให้บวกจำนวนเข้าไป
        $_SESSION['cart'][$cart_key]['quantity'] += $quantity;
    } else {
        // ถ้ายังไม่มี ให้ดึงข้อมูลจาก DB แล้วเพิ่มเข้าไปใหม่
        $stmt = $conn->prepare("SELECT name, price, promo_price, image_url FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($product = $result->fetch_assoc()) {
            // ใช้ราคาโปรโมชั่นถ้ามี, ไม่งั้นใช้ราคาปกติ
            $price_to_use = !empty($product['promo_price']) && $product['promo_price'] > 0 ? $product['promo_price'] : $product['price'];

            $_SESSION['cart'][$cart_key] = [
                'id' => $id,
                'name' => $product['name'],
                'price' => $price_to_use,
                'image_url' => $product['image_url'],
                'quantity' => $quantity, // ใช้จำนวนที่รับมา
                'color' => $color,
                'storage' => $storage
            ];
        }
    }
}

// การลบและการอัปเดตต้องใช้ cart_key แทน id
if ($action === 'remove') {
    $cart_key = $_GET['key'];
    unset($_SESSION['cart'][$cart_key]);
}

if ($action === 'update') {
    $cart_key = $_POST['key'];
    $quantity = (int)$_POST['quantity'];
    if (isset($_SESSION['cart'][$cart_key])) {
        if ($quantity > 0) {
            $_SESSION['cart'][$cart_key]['quantity'] = $quantity;
        } else {
            // ถ้าใส่จำนวนเป็น 0 หรือน้อยกว่า ให้ลบออก
            unset($_SESSION['cart'][$cart_key]);
        }
    }
}

header('Location: cart.php');
exit();