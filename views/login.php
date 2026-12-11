<?php
require_once __DIR__ . '/../core/core.php';
$base = '../';

if (is_logged_in()) {
    redirect('../index.php');
}

include __DIR__ . '/layout/header.php';
?>
<div class="panel">
    <h2 style="text-align: center; color: #3e2723; font-family: Georgia, serif;"><?= __('welcome_back') ?></h2>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['success'])): ?>
        <div class="success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <form action="../actions/login_action.php" method="POST">
        <div class="form-group">
            <label><?= __('email') ?>:</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label><?= __('password') ?>:</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-gold"><?= __('login') ?></button>
        <p style="text-align: center; margin-top: 15px;"><?= __('no_account') ?> <a href="register.php" style="color: #3e2723;"><?= __('register') ?></a></p>
    </form>
</div>
<?php include __DIR__ . '/layout/footer.php'; ?>