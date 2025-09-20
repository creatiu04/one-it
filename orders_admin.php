<?php
require 'db_connect.php';

// ===== ส่วนดึงข้อมูลสรุปยอด (Dashboard) =====

// -- ยอดขายวันนี้ (จากออเดอร์ที่ 'จัดส่งสำเร็จ' แล้วเท่านั้น) --
$stmt_daily_sales = $conn->prepare("SELECT SUM(total_amount) AS daily_sales FROM orders WHERE DATE(order_date) = CURDATE() AND status = 'จัดส่งสำเร็จ'");
$stmt_daily_sales->execute();
$daily_sales_result = $stmt_daily_sales->get_result()->fetch_assoc();
$daily_sales = $daily_sales_result['daily_sales'] ?? 0;

// -- ยอดขายเดือนนี้ (จากออเดอร์ที่ 'จัดส่งสำเร็จ' แล้วเท่านั้น) --
$stmt_monthly_sales = $conn->prepare("SELECT SUM(total_amount) AS monthly_sales FROM orders WHERE MONTH(order_date) = MONTH(CURDATE()) AND YEAR(order_date) = YEAR(CURDATE()) AND status = 'จัดส่งสำเร็จ'");
$stmt_monthly_sales->execute();
$monthly_sales_result = $stmt_monthly_sales->get_result()->fetch_assoc();
$monthly_sales = $monthly_sales_result['monthly_sales'] ?? 0;

// -- จำนวนเครื่องที่ขายได้วันนี้ (จากออเดอร์ที่ 'จัดส่งสำเร็จ' แล้วเท่านั้น) --
$stmt_daily_units = $conn->prepare("SELECT SUM(oi.quantity) AS daily_units FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE DATE(o.order_date) = CURDATE() AND o.status = 'จัดส่งสำเร็จ'");
$stmt_daily_units->execute();
$daily_units_result = $stmt_daily_units->get_result()->fetch_assoc();
$daily_units = $daily_units_result['daily_units'] ?? 0;

// -- จำนวนออเดอร์ใหม่ที่ต้องจัดการ --
$stmt_pending = $conn->prepare("SELECT COUNT(id) AS pending_orders FROM orders WHERE status = 'รอตรวจสอบ'");
$stmt_pending->execute();
$pending_result = $stmt_pending->get_result()->fetch_assoc();
$pending_orders = $pending_result['pending_orders'] ?? 0;


// ===== ส่วนดึงข้อมูลรายการออเดอร์ (เหมือนเดิม) =====
$filter_status = isset($_GET['filter']) ? $_GET['filter'] : 'ทั้งหมด';
$sql = "SELECT * FROM orders";
if ($filter_status != 'ทั้งหมด') {
    $sql .= " WHERE status = ?";
}
$sql .= " ORDER BY order_date DESC";

$stmt = $conn->prepare($sql);
if ($filter_status != 'ทั้งหมด') {
    $stmt->bind_param("s", $filter_status);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Admin - Dashboard & Orders</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #f4f7f6; margin: 0; }
        .container { max-width: 1400px; margin: 2rem auto; padding: 0 2rem; }
        h1 { text-align: center; color: #333; }
        
        /* ===== Dashboard Stats CSS ===== */
        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        .stat-card {
            background: #fff;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
        }
        .stat-card h3 {
            margin: 0 0 0.5rem 0;
            font-size: 1.1rem;
            color: #555;
            font-weight: 500;
        }
        .stat-card .value {
            font-size: 2.5rem;
            font-weight: 700;
            color: #111;
        }
        .stat-card .unit {
            font-size: 1.5rem;
            color: #888;
            margin-left: 0.5rem;
        }
        /* สีพิเศษสำหรับออเดอร์ใหม่ */
        .stat-card.highlight .value { color: #ff6f00; }

        /* ===== Order List CSS ===== */
        .order-list-container {
            background: #fff;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .filter-nav { display: flex; justify-content: flex-start; gap: 1rem; margin-bottom: 2rem; border-bottom: 1px solid #eee; padding-bottom: 1rem; }
        .filter-nav a { padding: 0.6rem 1.2rem; text-decoration: none; color: #555; border: none; border-radius: 8px; font-weight: 500;}
        .filter-nav a.active { background-color: #007bff; color: #fff; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 1rem; text-align: left; border-bottom: 1px solid #dee2e6; vertical-align: middle; }
        th { background-color: #f9fafb; }
        .status { padding: .3rem .6rem; border-radius: 15px; color: #fff; font-size: 0.9rem; text-align: center; }
        .status.pending { background-color: #ffc107; color: #000; }
        .status.packing { background-color: #fd7e14; }
        .status.completed { background-color: #28a745; }
        .status.cancelled { background-color: #dc3545; }
        .action-btn { padding: .5rem 1rem; color: #fff; text-decoration: none; border-radius: 5px; font-size: 0.9rem; margin-left: 0.5rem;}
        .btn-pack { background-color: #fd7e14; }
        .btn-ship { background-color: #17a2b8; }
        .btn-view { background-color: #6c757d; }
    </style>
</head>
<body>
<div class="container">
    <h1>Dashboard ภาพรวมร้านค้า</h1>

    <div class="dashboard-stats">
        <div class="stat-card">
            <h3>ยอดขายวันนี้</h3>
            <p><span class="value"><?= number_format($daily_sales, 2) ?></span><span class="unit">บาท</span></p>
        </div>
        <div class="stat-card">
            <h3>ยอดขายเดือนนี้</h3>
            <p><span class="value"><?= number_format($monthly_sales, 2) ?></span><span class="unit">บาท</span></p>
        </div>
        <div class="stat-card">
            <h3>ขายได้วันนี้</h3>
            <p><span class="value"><?= number_format($daily_units) ?></span><span class="unit">เครื่อง</span></p>
        </div>
        <div class="stat-card highlight">
            <h3>ออเดอร์ใหม่ (รอตรวจสอบ)</h3>
            <p><span class="value"><?= number_format($pending_orders) ?></span><span class="unit">รายการ</span></p>
        </div>
    </div>

    <div class="order-list-container">
        <h2>รายการคำสั่งซื้อ</h2>
        <div class="filter-nav">
            <a href="?filter=ทั้งหมด" class="<?= $filter_status == 'ทั้งหมด' ? 'active' : '' ?>">ทั้งหมด</a>
            <a href="?filter=รอตรวจสอบ" class="<?= $filter_status == 'รอตรวจสอบ' ? 'active' : '' ?>">รอตรวจสอบ</a>
            <a href="?filter=แพ็คแล้วรอส่ง" class="<?= $filter_status == 'แพ็คแล้วรอส่ง' ? 'active' : '' ?>">แพ็คแล้วรอส่ง</a>
            <a href="?filter=จัดส่งสำเร็จ" class="<?= $filter_status == 'จัดส่งสำเร็จ' ? 'active' : '' ?>">จัดส่งสำเร็จ</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>เลขที่สั่งซื้อ</th>
                    <th>ลูกค้า</th>
                    <th>วันที่</th>
                    <th>ยอดรวม</th>
                    <th>สถานะ</th>
                    <th style="text-align: right;">จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($order = $result->fetch_assoc()): ?>
                    <tr>
                        <td>#<?= $order['id'] ?></td>
                        <td><?= htmlspecialchars($order['customer_name']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($order['order_date'])) ?></td>
                        <td>฿<?= number_format($order['total_amount'], 2) ?></td>
                        <td>
                            <?php
                                $status_class = '';
                                if ($order['status'] == 'รอตรวจสอบ') $status_class = 'pending';
                                elseif ($order['status'] == 'แพ็คแล้วรอส่ง') $status_class = 'packing';
                                elseif ($order['status'] == 'จัดส่งสำเร็จ') $status_class = 'completed';
                                elseif ($order['status'] == 'ยกเลิก') $status_class = 'cancelled';
                            ?>
                            <span class="status <?= $status_class ?>"><?= htmlspecialchars($order['status']) ?></span>
                        </td>
                        <td style="text-align: right;">
                            <?php if ($order['status'] == 'รอตรวจสอบ'): ?>
                                <a href="update_order_status.php?id=<?= $order['id'] ?>&status=แพ็คแล้วรอส่ง" class="action-btn btn-pack">แพ็คสินค้า</a>
                            <?php elseif ($order['status'] == 'แพ็คแล้วรอส่ง'): ?>
                                <a href="update_order_status.php?id=<?= $order['id'] ?>&status=จัดส่งสำเร็จ" class="action-btn btn-ship">ส่งสินค้าแล้ว</a>
                            <?php endif; ?>
                            <a href="order_detail_admin.php?id=<?= $order['id'] ?>" class="action-btn btn-view">ดูรายละเอียด</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" style="text-align:center;">ไม่พบคำสั่งซื้อในสถานะนี้</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>