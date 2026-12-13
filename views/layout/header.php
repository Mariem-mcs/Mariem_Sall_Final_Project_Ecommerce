<?php
require_once __DIR__ . '/../../core/core.php';
$base = $base ?? '../../';
$current_page = end(explode('/', $_SERVER['PHP_SELF'])); 

// To force english for the admin:
if (is_logged_in() && is_admin()) {
    $_SESSION['lang'] = 'en';
}
?>
<!DOCTYPE html>
<html lang="<?= $_SESSION['lang'] ?? 'en' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dar Al'Jamal | Premium Fashion</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; background-color: #f9f6f0; color: #333; }
        
        /* Navbar */
        nav { background-color: #3e2723; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .brand { font-family: 'Georgia', serif; font-size: 26px; color: #d4af37; text-decoration: none; font-weight: bold; letter-spacing: 1px; white-space: nowrap; }
        .nav-links { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; }
        
        /* Spacing and styling for links */
        .nav-links a { color: #fff; text-decoration: none; margin-left: 20px; font-weight: 500; font-size: 15px; transition: 0.3s; }
        .nav-links a:hover { color: #d4af37; }
        
        /* Visual separators */
        .divider { color: #6b4f4a; margin: 0 12px; font-size: 18px; }
        
        /* Welcome text */
        .welcome-text { color: #d4af37; font-weight: 600; font-size: 14px; margin-left: 15px; letter-spacing: 0.5px; }
        
        /* Container */
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; min-height: 70vh; }
        
        /* Forms & Alerts */
        .panel { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); max-width: 500px; margin: auto; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: bold; color: #3e2723; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; font-size: 16px; }
        
        /* Buttons */
        .btn { background-color: #3e2723; color: white; padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; width: 100%; font-weight: bold; transition: 0.3s; }
        .btn:hover { background-color: #5d4037; }
        .btn-gold { background-color: #d4af37; color: #3e2723; }
        .btn-gold:hover { background-color: #b5952f; }
        
        /* Alerts */
        .success { background-color: #ddffdd; color: #270; padding: 15px; margin-bottom: 20px; border-left: 6px solid #4CAF50; border-radius: 4px; }
        .error { background-color: #ffdddd; color: #a00; padding: 15px; margin-bottom: 20px; border-left: 6px solid #f44336; border-radius: 4px; }

        /* Main Layout for Index */
        .main-layout { display: grid; grid-template-columns: 250px 1fr; gap: 30px; padding-top: 20px; }
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; }
        
        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            nav { flex-direction: column; padding: 15px; text-align: center; }
            .nav-links { justify-content: center; margin-top: 15px; gap: 10px; }
            .nav-links a { margin-left: 0; display: inline-block; padding: 5px 0; }
            .divider { display: none; } /* Hide dividers on mobile */
            .welcome-text { display: block; width: 100%; margin: 10px 0; }
            #featured { grid-template-columns: 1fr !important; }
            .panel { padding: 20px !important; max-width: 100% !important; margin: 10px; }
            table { display: block; overflow-x: auto; white-space: nowrap; }
            
            /* Stack layout on mobile */
            .main-layout { grid-template-columns: 1fr !important; gap: 20px; }
            .product-grid { grid-template-columns: 1fr !important; }
        }
    </style>
</head>
<body>
    <nav>
        <a href="<?= $base ?>index.php" class="brand">Dar Al'Jamal</a>
        <div class="nav-links">
            
            <?php if (!is_logged_in() || !is_admin()): ?>
                <a href="?lang=<?= ($_SESSION['lang'] ?? 'en') === 'en' ? 'fr' : 'en' ?>" 
                   style="color: #d4af37; font-weight: bold; border: 1px solid #d4af37; padding: 4px 12px; border-radius: 4px;"
                   onmouseover="this.style.background='#d4af37'; this.style.color='#3e2723';" 
                   onmouseout="this.style.background='transparent'; this.style.color='#d4af37';">
                    <?= ($_SESSION['lang'] ?? 'en') === 'en' ? 'FR' : 'EN' ?>
                </a>
            <?php endif; ?>

            <?php if (is_logged_in()): ?>
                <?php if (is_admin()): ?>
                    <!-- ADMIN NAVIGATION -->
                    <a href="<?= $base ?>views/admin/index.php">Dashboard</a>
                    <a href="<?= $base ?>views/admin/products.php">Manage Products</a>
                    <!-- NEW LINK ADDED HERE -->
                    <a href="<?= $base ?>views/admin/support_messages.php">Support Messages</a>
                    <a href="<?= $base ?>index.php" target="_blank">Shop &nearr;</a>
                
                    <span class="divider">|</span>
                    
                    <span class="welcome-text">Welcome, <?= htmlspecialchars($_SESSION['customer_name']) ?> (Admin)</span>
                    <a href="<?= $base ?>logout.php" style="color: #ff8a80;">Logout</a>
                    
                <?php else: ?>
                    <!-- CUSTOMER NAVIGATION -->
                    <a href="<?= $base ?>index.php"><?= __('shop') ?></a>
                    <a href="<?= $base ?>views/cart.php">
                        <i class="fa fa-shopping-cart"></i> <?= __('cart') ?> 
                        <?php 
                        if (!isset($cartModel)) {
                            require_once __DIR__ . '/../../classes/cartClass.php';
                            $cartModel = new cartClass();
                        }
                        $count = $cartModel->getCartCount($_SESSION['customer_id']);
                        if ($count > 0) {
                            echo "<span style='background: #d4af37; color: #3e2723; padding: 2px 8px; border-radius: 12px; font-size: 12px; margin-left: 5px; font-weight: bold;'>$count</span>";
                        }
                        ?>
                    </a>
                    <a href="<?= $base ?>views/my_orders.php"><?= __('my_orders') ?></a>
                    
                    <span class="divider">|</span>
                    
                    <span class="welcome-text"><i class="fa fa-user"></i> <?= htmlspecialchars($_SESSION['customer_name']) ?></span>
                    <a href="<?= $base ?>logout.php" style="color: #ff8a80;"><?= __('logout') ?></a>
                <?php endif; ?>

            <?php else: ?>
                <!-- GUEST NAVIGATION -->
                <a href="<?= $base ?>index.php"><?= __('shop') ?></a>
                
                <?php if ($current_page != 'login.php'): ?>
                    <a href="<?= $base ?>views/login.php"><?= __('login') ?></a>
                <?php endif; ?>

                <?php if ($current_page != 'register.php'): ?>
                    <a href="<?= $base ?>views/register.php"><?= __('register') ?></a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </nav>
    <div class="container">