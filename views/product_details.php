<?php
/*
 * AI Contribution: 20%
 * Independent Contribution: 80%
 *
 * AI-assisted sections:
 * - Debugging the initial 500 error by setting up the PDO database connection block.
 * - Assisting with the logic to display the French description dynamically based on session language.
 *
 * Independently developed:
 * - Product layout design, responsive CSS styling, and image display.
 * - Integration of the "Add to Cart" form with size and quantity inputs.
 */

require_once __DIR__ . '/../core/core.php';

if (!is_logged_in()) redirect('login.php');

$base = '../';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    redirect('../index.php'); 
}

if (!isset($pdo)) {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
}

try {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE product_id = ? LIMIT 1"); 
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$product) {
        include __DIR__ . '/layout/header.php';
        echo '<div class="panel" style="text-align:center; margin: 50px auto; max-width: 500px;">
                <h2>Product Not Found</h2>
                <p>The product you are looking for does not exist or has been removed.</p>
                <a href="' . $base . 'index.php" class="btn btn-gold" style="margin-top:20px;">Back to Shop</a>
              </div>';
        include __DIR__ . '/layout/footer.php';
        exit;
    }
} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}

include __DIR__ . '/layout/header.php';
?>

<div class="panel" style="max-width: 1000px; margin: 50px auto; padding: 30px; display: flex; flex-wrap: wrap; gap: 40px; box-sizing: border-box; background: #fff; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
    
    <!-- Large Product Image -->
    <div style="flex: 1; min-width: 300px; max-width: 500px;">
        <img src="<?= $base ?>images/products/<?= htmlspecialchars($product['image_url'] ?? '') ?>" 
             alt="<?= htmlspecialchars($product['product_name'] ?? 'Product') ?>" 
             style="width: 100%; border-radius: 8px; object-fit: cover;">
    </div>

    <!-- Product Details -->
    <div style="flex: 1; min-width: 300px; display: flex; flex-direction: column; justify-content: center;">
        <h1 style="font-family: Georgia, serif; color: #3e2723; margin-top: 0; font-size: 32px;">
            <?= htmlspecialchars($product['product_name'] ?? 'Unknown Product') ?>
        </h1>
        
        <!-- GHS and FCFA Pricing -->
        <h2 style="color: #d4af37; margin: 10px 0; font-size: 28px;">
            GHS <?= number_format((float)($product['price'] ?? 0), 2) ?> 
            <span style="font-size: 16px; color: #666; font-weight: normal;">
                (~ FCFA <?= number_format((float)($product['price'] ?? 0) * 50.53, 0) ?>)
            </span>
        </h2>

        <!-- Details List (TRANSLATED) -->
        <div style="color: #444; line-height: 1.8; font-size: 16px; margin-top: 20px; background: #f9f6f0; padding: 15px; border-radius: 6px;">
            <strong><?= __('category') ?? 'Category' ?>:</strong> <?= htmlspecialchars($product['category_id'] ?? 'N/A') ?><br>
            <strong><?= __('stock') ?? 'Stock Available' ?>:</strong> <?= (int)($product['stock_quantity'] ?? 10) ?><br>
            
            <strong><?= __('description') ?? 'Description' ?>:</strong><br>
            <span style="font-size: 15px; color: #555;">
                <?php 
                if (($_SESSION['lang'] ?? 'en') === 'fr' && !empty($product['description_fr'])) {
                    echo nl2br(htmlspecialchars($product['description_fr']));
                } else {
                    echo nl2br(htmlspecialchars($product['description'] ?? 'Beautiful Mauritanian design crafted with elegance.'));
                }
                ?>
            </span>
        </div>

        <hr style="border: 0; border-top: 1px solid #eee; margin: 25px 0;">
        
        <!-- Add to Cart Form -->
        <form action="<?= $base ?>actions/add_to_cart_action.php" method="POST">
            <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
            
            <?php if (!empty($product['sizes'])): ?>
                <!-- Show available sizes clearly as text -->
                <p style="margin-bottom: 10px; font-size: 15px; color: #3e2723;">
                    <strong><?= __('available_sizes') ?? 'Available Sizes' ?>:</strong> <?= htmlspecialchars($product['sizes']) ?>
                </p>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="font-weight: bold; margin-bottom: 8px; display: block; font-size: 16px;"><?= __('select_size') ?? 'Select Size' ?>:</label>
                    <select name="size" required style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; font-size: 16px;">
                        <option value=""><?= __('choose_size') ?? '-- Choose a Size --' ?></option>
                        <?php 
                            $sizes = explode(',', $product['sizes']); 
                            foreach ($sizes as $size) {
                                echo '<option value="' . htmlspecialchars(trim($size)) . '">' . htmlspecialchars(trim($size)) . '</option>';
                            }
                        ?>
                    </select>
                </div>
            <?php endif; ?>

            <!-- Quantity -->
            <div class="form-group" style="margin-bottom: 25px;">
                <label style="font-weight: bold; margin-bottom: 8px; display: block; font-size: 16px;"><?= __('quantity') ?? 'Quantity' ?>:</label>
                <input type="number" name="quantity" value="1" min="1" max="<?= max(1, (int)($product['stock_quantity'] ?? 10)) ?>" required 
                       style="width: 100px; padding: 12px; border: 1px solid #ccc; border-radius: 4px; font-size: 16px;">
            </div>

            <!-- Add to Cart Button -->
            <button type="submit" class="btn btn-gold" style="width: 100%; padding: 15px; font-size: 18px; font-weight: bold; cursor: pointer;">
                <i class="fa fa-shopping-cart"></i> <?= __('add_to_cart') ?? 'Add to Cart' ?>
            </button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/layout/footer.php'; ?>