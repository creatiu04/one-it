<?php
session_start(); // สำคัญมาก! ต้องอยู่บรรทัดแรกสุด
require 'db_connect.php'; // ใช้ไฟล์เชื่อมต่อฐานข้อมูล

// --- การดึงข้อมูลสินค้า (เหมือนเดิม) ---
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
$sql = "SELECT * FROM products"; // แก้ไข: ดึงข้อมูลทั้งหมดมาแสดงราคาโปรโมชั่น
$is_searching = !empty($search_query);

if ($is_searching) {
    $sql .= " WHERE name LIKE ?";
    $stmt = $conn->prepare($sql);
    $search_param = "%" . $search_query . "%";
    $stmt->bind_param("s", $search_param);
} else {
    $sql .= " ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
}
$stmt->execute();
$result = $stmt->get_result();

// นับจำนวนสินค้าในตะกร้าสำหรับแสดงบนไอคอน
$cart_count = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ONE IT - Ultimate IT & Gaming Shop</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        /* CSS เหมือนเดิมจากครั้งก่อน... */
        :root { --primary-color: #e60000; --secondary-color: #007bff; --dark-bg: #1a1a1a; --light-bg: #f8f9fa; --text-color: #333; --border-color: #dee2e6; }
        body { font-family: 'Kanit', sans-serif; margin: 0; background-color: var(--light-bg); color: var(--text-color); }
        .container { max-width: 1320px; margin: 0 auto; padding: 0 1rem; }
        header { background-color: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.05); padding: 1rem 0; position: sticky; top: 0; z-index: 1000; }
        .header-container { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 2rem; font-weight: 700; color: #111; text-decoration: none; }
        .search-form { display: flex; width: 50%; border: 1px solid var(--border-color); border-radius: 5px; overflow: hidden; }
        .search-form input { border: none; padding: 0.7rem 1rem; font-size: 1rem; width: 100%; outline: none; }
        .search-form button { border: none; background-color: var(--secondary-color); color: white; padding: 0 1.5rem; font-size: 1rem; cursor: pointer; }
        .header-actions { position: relative; }
        .header-actions a { font-size: 1.5rem; color: #555; text-decoration: none; }
        .cart-badge { position: absolute; top: -8px; right: -12px; background-color: var(--primary-color); color: white; border-radius: 50%; padding: 2px 6px; font-size: 0.8rem; font-weight: bold; }
        .nav-bar { background-color: var(--dark-bg); padding: 0.8rem 0; }
        .nav-links { display: flex; justify-content: center; gap: 2.5rem; }
        .nav-links a { color: #fff; text-decoration: none; font-weight: 500; font-size: 1.1rem; }
        .hero-banner { margin: 2rem auto; padding: 0 1rem; max-width: 1320px; }
        .hero-banner img { width: 100%; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .product-section { padding: 2rem 0; }
        .title-wrapper { text-align: center; margin-bottom: 2rem; }
        .section-title { font-size: 2rem; font-weight: 700; margin-bottom: 2rem; text-align: center; border-bottom: 3px solid var(--primary-color); display: inline-block; padding-bottom: 0.5rem; }
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1.5rem; }
        .product-card { background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); transition: transform 0.3s, box-shadow 0.3s; display: flex; flex-direction: column; }
        .product-card:hover { transform: translateY(-10px); box-shadow: 0 12px 20px rgba(0,0,0,0.1); }
        .product-image { width: 100%; height: 250px; object-fit: cover; background-color: #f0f0f0; }
        .product-content { padding: 1rem; display: flex; flex-direction: column; flex-grow: 1; }
        .product-name { font-size: 1.1rem; font-weight: 500; margin: 0 0 0.5rem 0; height: 50px; }
        .product-price { font-size: 1.4rem; font-weight: 700; color: var(--primary-color); margin: auto 0 1rem 0; }
        .add-to-cart-btn { background-color: var(--secondary-color); color: white; border: none; padding: 0.8rem; border-radius: 5px; cursor: pointer; font-size: 1rem; font-weight: 500; text-decoration: none; text-align: center; }
        .add-to-cart-btn:hover { background-color: #0056b3; }
    </style>
</head>
<body>

    <header>
        <div class="container header-container">
            <a href="index.php" class="logo">ONE IT</a>
            <form action="index.php" method="get" class="search-form">
                <input type="text" name="search" placeholder="ค้นหาสินค้าที่คุณต้องการ..." value="<?= htmlspecialchars($search_query) ?>">
                <button type="submit">ค้นหา</button>
            </form>
            <div class="header-actions">
                <a href="cart.php">🛒
                    <?php if ($cart_count > 0): ?>
                        <span class="cart-badge"><?= $cart_count ?></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </header>
    
    <div class="nav-bar">
        <div class="container">
            <div class="nav-links">
                <a href="#">โทรศัพท์มือถือ</a>
                <a href="#">บริการของเรา</a>
                <a href="#">ติดต่อเรา</a>
                <a href="#">โปรโมชั่น</a>
                <a href="#">สินค้าลดราคา</a>
            </div>
        </div>
    </div>

    <main>
        <?php if (!$is_searching): ?>
        <section class="hero-banner">
            <img src="https://i.imgur.com/gK2xog0.png" alt="Main Promotion Banner">
        </section>
        <?php endif; ?>

        <section class="product-section container">
            <div class="title-wrapper">
                 <h2 class="section-title"><?= $is_searching ? 'ผลการค้นหา' : 'สินค้าล่าสุด' ?></h2>
            </div>
            
            <div class="product-grid">
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                ?>
                    <div class="product-card">
                        <img class="product-image" src="<?= htmlspecialchars($row['image_url']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                        <div class="product-content">
                            <h3 class="product-name"><?= htmlspecialchars($row['name']) ?></h3>
                            
                            <p class="product-price">
                                <?php if (!empty($row['promo_price']) && $row['promo_price'] > 0): ?>
                                    <span style="color: #e60000;">฿<?= number_format($row['promo_price'], 2) ?></span>
                                    <span style="text-decoration: line-through; color: #888; font-size: 1rem; margin-left: 0.5rem;">฿<?= number_format($row['price'], 2) ?></span>
                                <?php else: ?>
                                    ฿<?= number_format($row['price'], 2) ?>
                                <?php endif; ?>
                            </p>
                            
                            <a href="product_detail.php?id=<?= $row['id'] ?>" class="add-to-cart-btn">ดูรายละเอียด</a>
                        </div>
                    </div>
                <?php
                    }
                } else {
                    echo "<p class='no-results'>ไม่พบสินค้า</p>";
                }
                $conn->close();
                ?>
            </div>
        </section>
    </main>

</body>
</html>