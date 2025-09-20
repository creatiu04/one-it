<?php
require 'db_connect.php';

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($order_id === 0) {
    header('Location: orders_admin.php');
    exit();
}
// ไม่ต้องมีส่วนอัปเดต POST แล้ว เพราะเราย้ายไปที่ update_order_status.php

// ดึงข้อมูลออเดอร์
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

// ดึงข้อมูลรายการสินค้าในออเดอร์
$stmt_items = $conn->prepare("SELECT p.name, oi.quantity, oi.price, oi.options_text FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$stmt_items->bind_param("i", $order_id);
$stmt_items->execute();
$items = $stmt_items->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายละเอียดคำสั่งซื้อ #<?= $order_id ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #f8f9fa; }
        .container { max-width: 900px; margin: 2rem auto; }
        .card { background: #fff; padding: 2rem; border-radius: 8px; margin-bottom: 2rem; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        h1, h2, h3 { margin-top: 0; }
        .action-box { text-align: center; border-top: 1px solid #eee; margin-top: 1.5rem; padding-top: 1.5rem; }
        .action-box p { margin: 0 0 1rem 0; font-size: 1.1rem; }
        .action-button { display: inline-block; padding: 1rem 3rem; color: #fff; text-decoration: none; border-radius: 5px; font-size: 1.2rem; font-weight: 500; }
        .btn-pack { background-color: #fd7e14; }
        .btn-ship { background-color: #17a2b8; }
        .status-completed { font-size: 1.2rem; font-weight: 500; color: #28a745; }
    </style>
</head>
<body>
<div class="container">
    <a href="orders_admin.php">❮ กลับไปหน้ารายการ</a>
    <h1>รายละเอียดคำสั่งซื้อ #<?= $order_id ?></h1>

    <div class="card">
        <h3>ข้อมูลลูกค้าและที่อยู่จัดส่ง</h3>
        <p><strong>ชื่อ:</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
        <p><strong>เบอร์โทรศัพท์:</strong> <?= htmlspecialchars($order['customer_phone']) ?></p>
        <p><strong>ที่อยู่:</strong><br><?= nl2br(htmlspecialchars($order['customer_address'])) ?></p>
    </div>
    <div class="card">
        <h3>รายการสินค้าและสถานะ</h3>
        <p><strong>สถานะปัจจุบัน:</strong> <?= htmlspecialchars($order['status']) ?></p>
        <table>
            </table>

        <div class="action-box">
            <?php if ($order['status'] == 'รอตรวจสอบ'): ?>
                <p>คำสั่งซื้อใหม่! ยืนยันและดำเนินการแพ็คสินค้า</p>
                <a href="update_order_status.php?id=<?= $order['id'] ?>&status=แพ็คแล้วรอส่ง" class="action-button btn-pack">ยืนยันและแพ็คสินค้า</a>
            <?php elseif ($order['status'] == 'แพ็คแล้วรอส่ง'): ?>
                <p>สินค้าพร้อมแล้ว! ยืนยันการจัดส่ง</p>
                <a href="update_order_status.php?id=<?= $order['id'] ?>&status=จัดส่งสำเร็จ" class="action-button btn-ship">ยืนยันการจัดส่ง</a>
            <?php elseif ($order['status'] == 'จัดส่งสำเร็จ'): ?>
                <p class="status-completed">✓ คำสั่งซื้อนี้จัดส่งเรียบร้อยแล้ว</p>
            <?php else: ?>
                 <p>สถานะ: <?= htmlspecialchars($order['status']) ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>