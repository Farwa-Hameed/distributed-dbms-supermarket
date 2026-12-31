<?php
include 'db.php';
$msg = "";

// 1. Live Price Update (Trigger Test)
if (isset($_POST['update_price'])) {
    $pid = intval($_POST['product_id']);
    $new_price = floatval($_POST['unit_price']);
    $sql = "UPDATE head_office_db.products SET unit_price = $new_price WHERE product_id = $pid";
    if ($conn->query($sql)) {
        $msg = "Price updated in Head Office! Trigger ne Lahore aur Faisalabad mein khud sync kar diya.";
    }
}

// 2. Live Stock Transfer (Distributed Transaction Test)
if (isset($_POST['transfer_stock'])) {
    $pid = intval($_POST['transfer_pid']);
    $qty = intval($_POST['transfer_qty']);
    $conn->begin_transaction();
    try {
        $conn->query("UPDATE lahore_branch_db.inventory_lhr SET stock_qty = stock_qty - $qty WHERE product_id = $pid");
        $conn->query("UPDATE faisalabad_branch_db.inventory_fsd SET stock_qty = stock_qty + $qty WHERE product_id = $pid");
        $conn->commit();
        $msg = "Transaction COMMIT ho gaya! $qty units Lahore se Faisalabad transfer ho gaye.";
    } catch (Exception $e) {
        $conn->rollback();
        $msg = "Error aaya — Transaction ROLLBACK kar diya gaya!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Multi-Branch Supermarket - Distributed DBMS</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 20px; color: #222; }
        h1 { text-align: center; color: #1b365d; margin-bottom: 5px; }
        .sub { text-align: center; color: #6b1d2f; font-size: 14px; margin-bottom: 25px; }
        .msg { background: #d4edda; color: #155724; padding: 12px; border-radius: 6px; margin-bottom: 20px; text-align: center; font-weight: bold; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .card { background: #fff; padding: 18px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); }
        h2 { color: #1b365d; font-size: 18px; margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 6px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 14px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #1b365d; color: #fff; }
        tr:nth-child(even) { background: #f9f9f9; }
        form { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; margin-top: 10px; }
        input, select, button { padding: 8px 12px; border-radius: 4px; border: 1px solid #ccc; font-size: 14px; }
        button { background: #6b1d2f; color: #fff; border: none; cursor: pointer; font-weight: bold; }
        button:hover { background: #4e1422; }
    </style>
</head>
<body>

    <h1>Multi-Branch Supermarket Management System</h1>
    <div class="sub">Distributed Database Frontend | Head Office • Lahore Branch • Faisalabad Branch</div>

    <?php if ($msg): ?>
        <div class="msg"><?= $msg ?></div>
    <?php endif; ?>

    <!-- LIVE ACTIONS ROW -->
    <div class="grid">
        <div class="card">
            <h2>1. Update Price (Head Office → Auto-Sync Trigger)</h2>
            <form method="POST">
                <select name="product_id">
                    <option value="101">101 - Basmati Rice 5kg</option>
                    <option value="102">102 - Cooking Oil 5L</option>
                    <option value="103">103 - Tapal Tea 950g</option>
                    <option value="104">104 - Olpers Milk 1L</option>
                </select>
                <input type="number" step="0.01" name="unit_price" placeholder="New Price (Rs.)" required>
                <button type="submit" name="update_price">Update & Sync</button>
            </form>
        </div>

        <div class="card">
            <h2>2. Stock Transfer (Lahore → Faisalabad Transaction)</h2>
            <form method="POST">
                <select name="transfer_pid">
                    <option value="101">101 - Basmati Rice 5kg</option>
                    <option value="102">102 - Cooking Oil 5L</option>
                </select>
                <input type="number" name="transfer_qty" placeholder="Qty" min="1" max="20" required>
                <button type="submit" name="transfer_stock">Transfer Stock</button>
            </form>
        </div>
    </div>

    <!-- DATA TABLES ROW 1 -->
    <div class="grid">
        <div class="card">
            <h2>Global Sales Report (UNION ALL: LHR + FSD)</h2>
            <table>
                <tr><th>ID</th><th>Branch</th><th>Product</th><th>Qty</th><th>Amount</th><th>Date</th></tr>
                <?php
                $res = $conn->query("
                    SELECT s.sale_id, s.branch_city, p.product_name, s.quantity, s.total_amount, s.sale_date
                    FROM lahore_branch_db.sales_lhr s JOIN head_office_db.products p ON s.product_id = p.product_id
                    UNION ALL
                    SELECT s.sale_id, s.branch_city, p.product_name, s.quantity, s.total_amount, s.sale_date
                    FROM faisalabad_branch_db.sales_fsd s JOIN head_office_db.products p ON s.product_id = p.product_id
                ");
                while ($row = $res->fetch_assoc()) {
                    echo "<tr><td>{$row['sale_id']}</td><td>{$row['branch_city']}</td><td>{$row['product_name']}</td><td>{$row['quantity']}</td><td>{$row['total_amount']}</td><td>{$row['sale_date']}</td></tr>";
                }
                ?>
            </table>
        </div>

        <div class="card">
            <h2>Employees (Vertical Join: Public + Salary)</h2>
            <table>
                <tr><th>ID</th><th>Name</th><th>Designation</th><th>City</th><th>Salary</th></tr>
                <?php
                $res = $conn->query("
                    SELECT e.emp_id, e.emp_name, e.designation, e.branch_city, c.salary
                    FROM lahore_branch_db.emp_public_lhr e
                    JOIN head_office_db.emp_salary_confidential c ON e.emp_id = c.emp_id
                ");
                while ($row = $res->fetch_assoc()) {
                    echo "<tr><td>{$row['emp_id']}</td><td>{$row['emp_name']}</td><td>{$row['designation']}</td><td>{$row['branch_city']}</td><td>Rs. {$row['salary']}</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>

    <!-- DATA TABLES ROW 2 -->
    <div class="grid">
        <div class="card">
            <h2>Product Prices Across All 3 Sites (Replication Check)</h2>
            <table>
                <tr><th>Site</th><th>Product</th><th>Price (Rs.)</th></tr>
                <?php
                $res = $conn->query("
                    SELECT 'Head Office' AS site, product_name, unit_price FROM head_office_db.products WHERE product_id = 101
                    UNION ALL
                    SELECT 'Lahore Branch' AS site, product_name, unit_price FROM lahore_branch_db.products WHERE product_id = 101
                    UNION ALL
                    SELECT 'Faisalabad Branch' AS site, product_name, unit_price FROM faisalabad_branch_db.products WHERE product_id = 101
                ");
                while ($row = $res->fetch_assoc()) {
                    echo "<tr><td>{$row['site']}</td><td>{$row['product_name']}</td><td>{$row['unit_price']}</td></tr>";
                }
                ?>
            </table>
        </div>

        <div class="card">
            <h2>Branch Inventory Stock (Lahore vs Faisalabad)</h2>
            <table>
                <tr><th>Branch</th><th>Product ID</th><th>Stock Qty</th></tr>
                <?php
                $res = $conn->query("
                    SELECT 'Lahore Branch' AS branch, product_id, stock_qty FROM lahore_branch_db.inventory_lhr
                    UNION ALL
                    SELECT 'Faisalabad Branch' AS branch, product_id, stock_qty FROM faisalabad_branch_db.inventory_fsd
                ");
                while ($row = $res->fetch_assoc()) {
                    echo "<tr><td>{$row['branch']}</td><td>{$row['product_id']}</td><td>{$row['stock_qty']}</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>

</body>
</html>