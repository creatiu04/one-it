<?php
require 'db_connect.php';

// รับค่า ID และสถานะใหม่จาก URL
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$new_status = isset($_GET['status']) ? $_GET['status'] : '';

// ป้องกันการใส่ค่าสถานะที่ไม่รู้จัก
$allowed_statuses = ['แพ็คแล้วรอส่ง', 'จัดส่งสำเร็จ', 'ยกเลิก'];

if ($order_id > 0 && in_array($new_status, $allowed_statuses)) {
    // อัปเดตสถานะในฐานข้อมูล
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $order_id);
    $stmt->execute();
}

// หลังจากอัปเดตเสร็จ ให้พากลับไปหน้าเดิมที่กดมา
// HTTP_REFERER คือ URL ของหน้าก่อนหน้านี้
if (isset($_SERVER['HTTP_REFERER'])) {
    header('Location: ' . $_SERVER['HTTP_REFERER']);
} else {
    // ถ้าไม่มีหน้าก่อนหน้า ให้กลับไปหน้าหลักของแอดมิน
    header('Location: orders_admin.php');
}
exit();