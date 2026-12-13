<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Structuring the JavaScript logic to dynamically calculate shipping fees based on country.
 * - Implementing the Paystack `channels` restriction to hide Mobile Money for international customers.
 *
 * Independently developed:
 * - Form layout, order summary UI, and CSS styling.
 * - Integration of the HTML form with the backend payment processing action.
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/cartController.php';

if (!is_logged_in()) redirect('login.php');
if (is_admin()) redirect('../admin/index.php');   

$base = '../';
$controller = new cartController();
$items = $controller->getCartItems($_SESSION['customer_id']);

if (empty($items)) redirect('cart.php');

$grand_total_ghs = 0;
foreach ($items as $item) {
    $grand_total_ghs += $item['price'] * $item['quantity'];
}
include __DIR__ . '/layout/header.php';
?>
<div class="panel" style="max-width:500px; margin:50px auto; padding:20px; box-sizing:border-box;">
    <h2 style="font-family:Georgia,serif; color:#3e2723; text-align:center;"><?= __('checkout') ?></h2>

    <form id="checkoutForm">
        <div class="form-group">
            <label><?= __('contact_phone') ?>:</label>
            <input type="tel" name="phone" id="phone" inputmode="tel"
                   value="<?= htmlspecialchars($_SESSION['customer_phone'] ?? '') ?>" required
                   style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px; box-sizing:border-box;">
        </div>

        <div class="form-group">
            <label><?= __('country') ?>:</label>
            <select name="shipping_country" id="shipping_country" onchange="updateTotal()"
                    style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px; box-sizing:border-box;">
                <!-- Keep the value="Ghana" in English so the backend works! -->
                <option value="Ghana"><?= __('ghana_option') ?></option>
                <option value="Burkina Faso">Burkina Faso (<?= __('intl_option') ?>)</option>
                <option value="Niger">Niger (<?= __('intl_option') ?>)</option>
                <option value="Chad">Tchad (<?= __('intl_option') ?>)</option>
            </select>
        </div>

        <div class="form-group" style="background:#f9f6f0; padding:15px; border-radius:6px;">
            <label style="margin-bottom:10px;"><?= __('delivery_method') ?>:</label>
            <label style="display:block; margin-bottom:10px; font-weight:normal; cursor:pointer;">
                <input type="radio" name="delivery_method" value="Delivery" checked onchange="updateTotal()">
                <strong><?= __('home_delivery') ?></strong>
            </label>
            <label style="display:block; font-weight:normal; cursor:pointer;" id="pickupOption">
                <input type="radio" name="delivery_method" value="Pickup" onchange="updateTotal()">
                <strong><?= __('pickup') ?></strong>
            </label>
        </div>

        <div class="form-group" id="addressGroup">
            <label><?= __('address') ?>:</label>
            <textarea name="delivery_address" id="addressField" required
                      style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px; height:80px; box-sizing:border-box;"></textarea>
        </div>

        <!-- Order summary breakdown: -->
        <div style="background: #fff; border: 1px solid #eee; padding: 15px; border-radius: 6px; margin-top: 20px; margin-bottom: 20px;">
            <h3 style="margin-top: 0; font-family: Georgia, serif; color: #3e2723; border-bottom: 1px solid #eee; padding-bottom: 10px; font-size: 18px;">
                <?= __('order_summary') ?>
            </h3>
            
            <?php foreach ($items as $item): ?>
                <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 14px;">
                    <span><?= htmlspecialchars($item['product_name']) ?> (x<?= $item['quantity'] ?>)</span>
                    <span>GHS <?= number_format($item['price'] * $item['quantity'], 2) ?></span>
                </div>
            <?php endforeach; ?>
            
            <div style="display: flex; justify-content: space-between; margin-top: 15px; padding-top: 10px; border-top: 1px dashed #ccc; font-weight: bold;">
                <span><?= __('subtotal') ?>:</span>
                <span>GHS <?= number_format($grand_total_ghs, 2) ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-top: 5px; color: #666;">
                <span><?= __('delivery_fee') ?>:</span>
                <span id="displayShippingFee">GHS 0.00</span>
            </div>
        </div>

        <hr style="margin:20px 0;">
        <p style="text-align:center; color:#666; margin-bottom:5px;"><?= __('total') ?>:</p>
        <h2 id="displayTotal" style="text-align:center; color:#d4af37; font-size:36px; margin-top:0;"></h2>

        <button type="button" id="payBtn" onclick="payWithPaystack()" class="btn btn-gold"
                style="padding:15px; font-size:18px; width:100%; margin-top:20px;">
            <i class="fa fa-lock"></i> <?= __('pay_now') ?>
        </button>
    </form>
</div>

<script src="https://js.paystack.co/v1/inline.js"></script>
<script>
  var PAYSTACK_KEY = 'pk_test_6621a0259e0ff7700a2266bc737608dbac750395'; 
  var baseTotal    = <?= json_encode((float)$grand_total_ghs) ?>;
  var currentTotal = baseTotal;
  var DELIVERY_GH  = 30.00;
  var DELIVERY_INTL = 250.00;

  function updateTotal() {
    var country = document.getElementById('shipping_country').value;
    var methodEl = document.querySelector('input[name="delivery_method"]:checked');
    var method  = methodEl ? methodEl.value : 'Delivery';
    var addressGroup  = document.getElementById('addressGroup');
    var addressField  = document.getElementById('addressField');
    var pickupOption  = document.getElementById('pickupOption');
    var fee = 0;

    if (country === 'Ghana') {
      pickupOption.style.display = 'block';
      if (method === 'Pickup') {
        fee = 0;
        addressGroup.style.display = 'none';
        addressField.required = false;
      } else {
        fee = DELIVERY_GH;
        addressGroup.style.display = 'block';
        addressField.required = true;
      }
    } else {
      pickupOption.style.display = 'none';
      document.querySelector('input[name="delivery_method"][value="Delivery"]').checked = true;
      fee = DELIVERY_INTL;
      addressGroup.style.display = 'block';
      addressField.required = true;
    }
    currentTotal = baseTotal + fee;
    document.getElementById('displayTotal').innerHTML = "GHS " + currentTotal.toFixed(2);
    document.getElementById('displayShippingFee').innerHTML = "GHS " + fee.toFixed(2);
  }
  updateTotal();

  function payWithPaystack() {
    var form = document.getElementById('checkoutForm');
    if (!form.checkValidity()) { form.reportValidity(); return; }
    var email = <?= json_encode($_SESSION['customer_email'] ?? '') ?>;
    if (!email) { alert('Your account has no email on file. Please update your profile.'); return; }

    // Paystack restriction:
    var country = document.getElementById('shipping_country').value;
    var allowedChannels = ['card']; 
    if (country === 'Ghana') {
        allowedChannels = ['card', 'mobile_money'];
    }
    var btn = document.getElementById('payBtn');
    btn.disabled = true;

    var handler = PaystackPop.setup({
      key: PAYSTACK_KEY,
      email: email,
      amount: Math.round(currentTotal * 100),   
      currency: 'GHS',
      channels: allowedChannels, 
      metadata: { custom_fields: [{
        display_name: 'Customer ID', variable_name: 'customer_id',
        value: <?= json_encode((int)$_SESSION['customer_id']) ?>
      }]},
      callback: function (response) {
        var ref = document.createElement('input');
        ref.type = 'hidden'; ref.name = 'reference'; ref.value = response.reference;
        form.appendChild(ref);
        form.action = '../actions/process_payment_action.php';
        form.method = 'POST';
        form.submit();   
      },
      onClose: function () {
        btn.disabled = false;
        alert('Payment cancelled.');
      }
    });
    handler.openIframe();
  }
</script>
<?php include __DIR__ . '/layout/footer.php'; ?>