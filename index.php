<?php
require_once __DIR__ . '/core/core.php';
require_once __DIR__ . '/controllers/productController.php';

$base = '';
$controller = new productController();

if (isset($_GET['cat'])) {
    $products = $controller->getProductsByCategory((int)$_GET['cat']);
    $pageTitle = __('featured'); 
} else {
    $products = $controller->getAllProducts();
    $pageTitle = __('featured');
}

include __DIR__ . '/views/layout/header.php';
?>
<?php if (isset($_SESSION['error'])): ?>
    <div class="error" style="max-width: 800px; margin: 20px auto;"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php endif; ?>
<?php if (isset($_SESSION['success'])): ?>
    <div class="success" style="max-width: 800px; margin: 20px auto;"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>

<!-- Hero Banner -->
<div style="background-color: #3e2723; color: #fff; text-align: center; padding: 80px 20px; border-radius: 8px; margin-bottom: 40px;">
    <h1 style="font-family: Georgia, serif; font-size: 3rem; margin-bottom: 10px; color: #d4af37;">
        <?= __('hero_title') ?>
    </h1>
    <p style="font-size: 1.2rem; margin-bottom: 30px;">
        <?= __('hero_sub') ?>
    </p>
    
    <?php if (is_admin()): ?>
        <a href="views/admin/index.php" class="btn btn-gold" style="width: auto; padding: 12px 30px; font-size: 18px; text-decoration: none; display: inline-block;">Admin Dashboard</a>
    <?php elseif (is_logged_in()): ?>
        <a href="#featured" class="btn btn-gold" style="width: auto; padding: 12px 30px; font-size: 18px; text-decoration: none; display: inline-block;"><?= __('shop_now') ?></a>
    <?php else: ?>
        <a href="views/login.php" class="btn btn-gold" style="width: auto; padding: 12px 30px; font-size: 18px; text-decoration: none; display: inline-block;"><?= __('login_to_shop') ?></a>
    <?php endif; ?>
</div>

<!-- Main Layout with Sidebar (UPDATED: Removed inline grid to fix Mobile) -->
<div id="featured" class="main-layout">
    
    <!-- Left Side: Sidebar -->
    <?php include __DIR__ . '/views/layout/sidebar.php'; ?>

    <!-- Right Side: Product Grid -->
    <main>
        <h2 style="font-family: Georgia, serif; color: #3e2723; margin-top: 0; margin-bottom: 20px;"><?= $pageTitle ?></h2>
        
        <div class="product-grid">
            <?php if (empty($products)): ?>
                <p style="grid-column: 1/-1; text-align: center; color: #666;"><?= __('no_products') ?></p>
            <?php else: ?>
                <?php foreach ($products as $p): ?>
                    <div style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05); transition: 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                        
                        <?php $image_link = is_logged_in() ? "views/product_details.php?id={$p['product_id']}" : "views/login.php"; ?>
                        <a href="<?= $image_link ?>">
                            <?php if ($p['image_url']): ?>
                                <img src="images/products/<?= htmlspecialchars($p['image_url']) ?>" style="width: 100%; height: 250px; object-fit: cover;">
                            <?php else: ?>
                                <div style="width: 100%; height: 250px; background: #eee; display: flex; align-items: center; justify-content: center; color: #999;">No Image</div>
                            <?php endif; ?>
                        </a>
                        
                        <div style="padding: 15px;">
                            <h3 style="margin: 0 0 10px 0; font-size: 16px; color: #3e2723;">
                                <a href="<?= $image_link ?>" style="text-decoration: none; color: inherit;"><?= htmlspecialchars($p['product_name']) ?></a>
                            </h3>
                            <p style="color: #d4af37; font-weight: bold; font-size: 16px; margin: 0 0 15px 0;">
                                <?= format_price($p['price']) ?>
                            </p>
                            
                            <?php if (is_admin()): ?>
                                <a href="views/admin/products.php" class="btn" style="text-align: center; display: block; text-decoration: none; font-size: 14px; background: #666;">Manage Product</a>
                            <?php elseif (is_logged_in()): ?>
                                <form action="actions/add_to_cart_action.php" method="POST" style="margin: 0;">
                                    <input type="hidden" name="product_id" value="<?= $p['product_id'] ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-gold" style="width: 100%; font-size: 14px; padding: 10px;"><?= __('cart') ?></button>
                                </form>
                            <?php else: ?>
                                <a href="views/login.php" class="btn" style="text-align: center; display: block; text-decoration: none; font-size: 14px; background: #555;"><?= __('login_to_shop') ?></a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php include __DIR__ . '/views/layout/footer.php'; ?>