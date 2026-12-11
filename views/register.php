<?php
require_once __DIR__ . '/../core/core.php';
$base = '../';

if (is_logged_in()) {
    redirect('../index.php');
}

include __DIR__ . '/layout/header.php';
?>
<div class="panel">
    <h2 style="text-align: center; color: #3e2723; font-family: Georgia, serif;"><?= __('create_account') ?></h2>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="error" style="line-height: 1.5;"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['success'])): ?>
        <div class="success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    
    <form action="../actions/register_action.php" method="POST">
        <div class="form-group">
            <label><?= __('full_name') ?>:</label>
            <input type="text" name="name" required pattern="^[a-zA-Z\s]{3,100}$" title="Name must contain only letters and spaces.">
        </div>
        <div class="form-group">
            <label><?= __('email') ?>:</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label><?= __('password') ?>:</label>
            <input type="password" name="password" required minlength="8" pattern="^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d@$!%*#?&]{8,}$" title="Password must be at least 8 characters long, containing at least 1 letter and 1 number.">
            <small style="color: #666; font-size: 12px; display: block; margin-top: 5px;"><?= __('password_rule') ?></small>
        </div>
        <div class="form-group">
            <label><?= __('phone_number') ?>:</label>
            <input type="text" name="phone" required pattern="^(?=.*[1-9])[0-9+\-\s]{7,15}$" title="Please enter a valid phone number (7 to 15 digits).">
        </div>
        <div class="form-group">
            <label><?= __('city') ?>:</label>
            <input type="text" name="city" required pattern="^[a-zA-Z\s]{2,50}$" title="City must contain only letters and spaces.">
        </div>
        <button type="submit" class="btn btn-gold"><?= __('register') ?></button>
        <p style="text-align: center; margin-top: 15px;"><?= __('have_account') ?> <a href="login.php" style="color: #3e2723;"><?= __('login') ?></a></p>
    </form>
</div>
<?php include __DIR__ . '/layout/footer.php'; ?>