<?php
require_once __DIR__ . '/../../core/core.php';
require_once __DIR__ . '/../../controllers/productController.php';

$controller = new productController();
$categories = $controller->getAllCategories();

if (!is_array($categories)) $categories = [];
?>
<aside class="sidebar" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); height: fit-content;">
    <h3 style="font-family: Georgia, serif; color: #3e2723; margin-top: 0; border-bottom: 2px solid #d4af37; padding-bottom: 10px;">
        <?= __('categories') ?>
    </h3>
    <ul style="list-style: none; padding: 0; margin: 0;">
        <?php foreach ($categories as $cat): ?>
            <li style="margin-bottom: 10px;">
                <a href="index.php?cat=<?= $cat['category_id'] ?>" style="color: #3e2723; text-decoration: none; font-weight: 500; transition: 0.3s;" onmouseover="this.style.color='#d4af37'" onmouseout="this.style.color='#3e2723'">
                    <i class="fa fa-angle-right" style="color: #d4af37;"></i> <?= htmlspecialchars($cat['category_name']) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</aside>