<?php
session_start(); // <--- จุดที่แก้ไข คือการเพิ่มบรรทัดนี้เข้ามาครับ
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ตะกร้าสินค้า</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #f8f9fa; }
        .container { max-width: 1000px; margin: 2rem auto; padding: 2rem; background: #fff; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        h1 { text-align: center; margin-bottom: 2rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 1rem; text-align: left; border-bottom: 1px solid #dee2e6; }
        th { background-color: #f1f1f1; }
        img { width: 60px; height: 60px; object-fit: cover; border-radius: 4px; }
        .total-row { font-weight: bold; font-size: 1.2rem; }
        .actions { text-align: right; margin-top: 2rem; }
        .btn { padding: .8rem 1.5rem; text-decoration: none; border-radius: 5px; color: #fff; font-size: 1rem; display: inline-block; margin-left: 1rem; }
        .btn-checkout { background-color: #28a745; }
        .btn-back { background-color: #6c757d; }
    </style>
</head>
<body>
<div class="container">
    <h1>ตะกร้าสินค้าของคุณ</h1>
    <?php if (empty($_SESSION['cart'])): ?>
        <p style="text-align:center;">ตะกร้าของคุณว่างเปล่า</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th colspan="2">สินค้า</th>
                    <th>ราคา</th>
                    <th>จำนวน</th>
                    <th>ราคารวม</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total = 0;
                foreach ($_SESSION['cart'] as $key => $product):
                    $subtotal = $product['price'] * $product['quantity'];
                    $total += $subtotal;
                ?>
                <tr>
                    <td><img src="<?= htmlspecialchars($product['image_url']) ?>" alt=""></td>
                    <td>
                        <?= htmlspecialchars($product['name']) ?><br>
                        <small style="color:#777;">
                            <?php if(!empty($product['color'])) echo "สี: " . htmlspecialchars($product['color']); ?>
                            <?php if(!empty($product['storage'])) echo " ความจุ: " . htmlspecialchars($product['storage']); ?>
                        </small>
                    </td>
                    <td>฿<?= number_format($product['price'], 2) ?></td>
                    <td>
                        <form action="cart_actions.php?action=update" method="post" style="display:inline;">
                           <input type="hidden" name="key" value="<?= $key ?>">
                           <input type="number" name="quantity" value="<?= $product['quantity'] ?>" min="0" style="width: 60px;" onchange="this.form.submit()">
                        </form>
                    </td>
                    <td>฿<?= number_format($subtotal, 2) ?></td>
                    <td><a href="cart_actions.php?action=remove&key=<?= $key ?>" style="color:red; text-decoration:none;">ลบ</a></td>
                </tr>
                <?php endforeach; ?>
                <tr class="total-row">
                    <td colspan="4" style="text-align:right;">ราคารวมทั้งหมด:</td>
                    <td colspan="2">฿<?= number_format($total, 2) ?></td>
                </tr>
            </tbody>
        </table>
    <?php endif; ?>
    <div class="actions">
        <a href="index.php" class="btn btn-back">กลับไปเลือกซื้อสินค้า</a>
        <?php if (!empty($_SESSION['cart'])): ?>
        <a href="checkout.php" class="btn btn-checkout">ดำเนินการสั่งซื้อ</a>
        <?php endif; ?>
    </div>
</div>
</body>
</html>