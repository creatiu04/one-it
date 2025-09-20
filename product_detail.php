<?php
session_start();
require 'db_connect.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($product_id === 0) {
    header('Location: index.php');
    exit();
}

// ดึงข้อมูลสินค้าจาก ID
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    echo "ไม่พบสินค้านี้";
    exit();
}

// แปลงข้อมูล colors และ storage ที่คั่นด้วยลูกน้ำให้เป็น array
$colors = !empty($product['colors']) ? explode(',', $product['colors']) : [];
$storages = !empty($product['storage_options']) ? explode(',', $product['storage_options']) : [];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name']) ?> - ONE IT</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #f8f9fa; }
        .container { max-width: 1200px; margin: 2rem auto; padding: 2rem; background-color: #fff; }
        /* ===== ส่วนใหม่: ปุ่มย้อนกลับ ===== */
        .back-link { 
            display: inline-block;
            margin-bottom: 2rem;
            color: #007bff;
            text-decoration: none;
            font-weight: 500;
        }
        .back-link:hover { text-decoration: underline; }
        .product-main { display: flex; gap: 3rem; }
        .product-gallery { flex: 1; max-width: 50%; }
        .product-gallery img { width: 100%; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .product-info { flex: 1; }
        .product-title { font-size: 2.5rem; margin: 0 0 1rem 0; }
        .price-box { margin-bottom: 1.5rem; }
        .promo-price { font-size: 2.2rem; color: #e60000; font-weight: 700; }
        .original-price { font-size: 1.5rem; color: #888; text-decoration: line-through; margin-left: 1rem; }
        .option-group { margin-bottom: 1.5rem; }
        .option-group h3 { font-size: 1.2rem; margin-bottom: 0.8rem; }
        .option-buttons { display: flex; flex-wrap: wrap; gap: 0.8rem; }
        .option-btn { padding: 0.6rem 1.2rem; border: 2px solid #ddd; border-radius: 20px; cursor: pointer; transition: all 0.3s; }
        .option-btn.selected { border-color: #007bff; background-color: #007bff; color: #fff; }
        
        /* ===== ส่วนใหม่: ตัวเลือกจำนวนสินค้า ===== */
        .quantity-selector { display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem; }
        .quantity-selector input[type="number"] {
            width: 70px;
            padding: 0.6rem;
            text-align: center;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 1.1rem;
        }
        
        .add-to-cart-btn { display: block; width: 100%; padding: 1rem; background-color: #28a745; color: #fff; border: none; border-radius: 5px; font-size: 1.2rem; cursor: pointer; text-align: center; text-decoration: none; }
        .details-section { margin-top: 3rem; border-top: 1px solid #eee; padding-top: 2rem; }
        .details-section h3 { font-size: 1.5rem; }
        .details-section p, .details-section ul { color: #555; line-height: 1.8; }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">❮ กลับไปหน้าแรก</a>

        <div class="product-main">
            <div class="product-gallery">
                <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
            </div>
            <div class="product-info">
                <h1 class="product-title"><?= htmlspecialchars($product['name']) ?></h1>
                <div class="price-box">
                    <?php if (!empty($product['promo_price']) && $product['promo_price'] > 0): ?>
                        <span class="promo-price">฿<?= number_format($product['promo_price'], 2) ?></span>
                        <span class="original-price">฿<?= number_format($product['price'], 2) ?></span>
                    <?php else: ?>
                        <span class="promo-price">฿<?= number_format($product['price'], 2) ?></span>
                    <?php endif; ?>
                </div>

                <form action="cart_actions.php?action=add&id=<?= $product['id'] ?>" method="post">
                    <?php if (!empty($colors)): ?>
                    <div class="option-group">
                        <h3>เลือกสี</h3>
                        <div class="option-buttons" id="color-options">
                            <?php foreach($colors as $index => $color): ?>
                                <div class="option-btn <?= $index === 0 ? 'selected' : '' ?>" data-value="<?= htmlspecialchars($color) ?>"><?= htmlspecialchars($color) ?></div>
                            <?php endforeach; ?>
                        </div>
                        <input type="hidden" name="color" id="selected-color" value="<?= htmlspecialchars($colors[0]) ?>">
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($storages)): ?>
                    <div class="option-group">
                        <h3>เลือกความจุ</h3>
                        <div class="option-buttons" id="storage-options">
                            <?php foreach($storages as $index => $storage): ?>
                                <div class="option-btn <?= $index === 0 ? 'selected' : '' ?>" data-value="<?= htmlspecialchars($storage) ?>"><?= htmlspecialchars($storage) ?></div>
                            <?php endforeach; ?>
                        </div>
                         <input type="hidden" name="storage" id="selected-storage" value="<?= htmlspecialchars($storages[0]) ?>">
                    </div>
                    <?php endif; ?>
                    
                    <div class="quantity-selector">
                        <h3>จำนวน:</h3>
                        <input type="number" name="quantity" value="1" min="1" max="10">
                    </div>
                    
                    <button type="submit" class="add-to-cart-btn">เพิ่มลงตะกร้า</button>
                </form>

                <div class="details-section">
                    <?php if (!empty($product['description'])): ?>
                        <h3>คำอธิบายสินค้า</h3>
                        <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
                    <?php endif; ?>
                    <?php if (!empty($product['specs'])): ?>
                        <h3>คุณสมบัติ</h3>
                        <ul>
                            <?php foreach(explode(',', $product['specs']) as $spec): ?>
                            <li><?= htmlspecialchars(trim($spec)) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                     <?php if (!empty($product['camera_details'])): ?>
                        <h3>กล้อง</h3>
                        <p><?= nl2br(htmlspecialchars($product['camera_details'])) ?></p>
                    <?php endif; ?>
                     <?php if (!empty($product['battery_details'])): ?>
                        <h3>แบตเตอรี่และพลังงาน</h3>
                        <p><?= nl2br(htmlspecialchars($product['battery_details'])) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

<script>
    function handleOptionSelection(containerId, hiddenInputId) {
        const container = document.getElementById(containerId);
        const hiddenInput = document.getElementById(hiddenInputId);
        if (container) {
            container.addEventListener('click', function(e) {
                if (e.target.classList.contains('option-btn')) {
                    container.querySelectorAll('.option-btn').forEach(btn => btn.classList.remove('selected'));
                    e.target.classList.add('selected');
                    hiddenInput.value = e.target.getAttribute('data-value');
                }
            });
        }
    }
    handleOptionSelection('color-options', 'selected-color');
    handleOptionSelection('storage-options', 'selected-storage');
</script>

</body>
</html>