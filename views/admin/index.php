<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../../core/core.php';
require_once __DIR__ . '/../../controllers/productController.php';
require_admin(); 

$base = '../../';
$controller = new productController();
$stats = $controller->getDashboardStats(); 

include __DIR__ . '/../layout/header.php';
?>
<div style="text-align: center; margin-bottom: 40px;">
    <h1 style="font-family: Georgia, serif; color: #3e2723;">Admin Dashboard</h1>
    <p>Welcome back, <strong><?= htmlspecialchars($_SESSION['customer_name']) ?></strong>. Here is your store at a glance.</p>
</div>

<!-- QUICK STATS (KPIs) -->
<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 40px;">
    
    <!-- Clickable Products Card (Links to Inventory List) -->
    <a href="all_products.php" style="text-decoration: none; display: block; background: white; padding: 25px; border-radius: 8px; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border-top: 4px solid #d4af37; transition: 0.3s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 15px rgba(0,0,0,0.1)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 10px rgba(0,0,0,0.05)';">
        <i class="fa fa-cubes" style="font-size: 30px; color: #d4af37; margin-bottom: 10px;"></i>
        <h2 style="margin: 0; font-size: 36px; color: #3e2723;"><?= $stats['products'] ?></h2>
        <p style="color: #666; margin: 5px 0 0 0; font-weight: bold; text-transform: uppercase; font-size: 12px;">Total Products</p>
    </a>

    <!-- Clickable Orders Card (Links to Orders Overview) -->
    <a href="all_orders.php" style="text-decoration: none; display: block; background: white; padding: 25px; border-radius: 8px; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border-top: 4px solid #4CAF50; transition: 0.3s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 15px rgba(0,0,0,0.1)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 10px rgba(0,0,0,0.05)';">
        <i class="fa fa-shopping-bag" style="font-size: 30px; color: #4CAF50; margin-bottom: 10px;"></i>
        <h2 style="margin: 0; font-size: 36px; color: #3e2723;"><?= $stats['orders'] ?></h2>
        <p style="color: #666; margin: 5px 0 0 0; font-weight: bold; text-transform: uppercase; font-size: 12px;">Total Orders</p>
    </a>

    <!-- Clickable Customers Card (Links to Customer List) -->
    <a href="customers.php" style="text-decoration: none; display: block; background: white; padding: 25px; border-radius: 8px; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border-top: 4px solid #2563eb; transition: 0.3s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 15px rgba(0,0,0,0.1)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 10px rgba(0,0,0,0.05)';">
        <i class="fa fa-users" style="font-size: 30px; color: #2563eb; margin-bottom: 10px;"></i>
        <h2 style="margin: 0; font-size: 36px; color: #3e2723;"><?= $stats['customers'] ?></h2>
        <p style="color: #666; margin: 5px 0 0 0; font-weight: bold; text-transform: uppercase; font-size: 12px;">Total Customers</p>
    </a>
</div>

<!-- MANAGEMENT CARDS -->
<h3 style="font-family: Georgia, serif; color: #3e2723; margin-bottom: 20px;">Quick Actions</h3>
<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
    
    <!-- Managing the Products -->
    <a href="products.php" style="text-decoration: none; color: inherit; background: white; padding: 30px; border-radius: 8px; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,0.05); transition: 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
        <i class="fa fa-cubes" style="font-size: 50px; color: #d4af37; margin-bottom: 15px;"></i>
        <h2 style="color: #3e2723; margin-bottom: 10px; font-size: 20px;">Manage Products</h2>
        <p style="color: #666; font-size: 14px;">Add, edit, or remove dresses.</p>
    </a>

    <!-- Managing the Categories -->
    <a href="categories.php" style="text-decoration: none; color: inherit; background: white; padding: 30px; border-radius: 8px; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,0.05); transition: 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
        <i class="fa fa-tags" style="font-size: 50px; color: #d4af37; margin-bottom: 15px;"></i>
        <h2 style="color: #3e2723; margin-bottom: 10px; font-size: 20px;">Manage Categories</h2>
        <p style="color: #666; font-size: 14px;">Organize your collection.</p>
    </a>

    <!-- Viewing the Orders (Management page) -->
    <a href="orders.php" style="text-decoration: none; color: inherit; background: white; padding: 30px; border-radius: 8px; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,0.05); transition: 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
        <i class="fa fa-shopping-bag" style="font-size: 50px; color: #d4af37; margin-bottom: 15px;"></i>
        <h2 style="color: #3e2723; margin-bottom: 10px; font-size: 20px;">View Orders</h2>
        <p style="color: #666; font-size: 14px;">Process, pack, and ship orders.</p>
    </a>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>