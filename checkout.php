<?php session_start();
if (empty($_SESSION['cart'])) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ดำเนินการสั่งซื้อ</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #f8f9fa; }
        .container { max-width: 600px; margin: 2rem auto; padding: 2rem; background: #fff; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        h1 { text-align: center; margin-bottom: 2rem; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: .5rem; }
        input[type="text"], textarea { width: 100%; padding: .5rem; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .payment-options { border: 1px solid #ddd; padding: 1rem; border-radius: 4px; }
        button { width: 100%; padding: .8rem; background-color: #007bff; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-size: 1.1rem; }
    </style>
</head>
<body>
<div class="container">
    <h1>กรอกข้อมูลเพื่อจัดส่ง</h1>
    <form action="place_order.php" method="post">
        <div class="form-group">
            <label for="name">ชื่อ-นามสกุล:</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="address">ที่อยู่:</label>
            <textarea id="address" name="address" rows="4" required></textarea>
        </div>
        <div class="form-group">
            <label for="phone">เบอร์โทรศัพท์:</label>
            <input type="text" id="phone" name="phone" required>
        </div>
        <div class="form-group">
            <h3>เลือกวิธีชำระเงิน</h3>
            <div class="payment-options">
                <input type="radio" id="cod" name="payment_method" value="cod" checked required>
                <label for="cod">เก็บเงินปลายทาง (COD)</label><br><br>
                <input type="radio" id="qr" name="payment_method" value="qr_promptpay">
                <label for="qr">สแกน QR Code (PromptPay)</label>
            </div>
        </div>
        <button type="submit">ยืนยันคำสั่งซื้อ</button>
    </form>
</div>
</body>
</html>