<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/cartController.php';

// Require PHPMailer classes:
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
require_once __DIR__ . '/../PHPMailer/Exception.php';
require_once __DIR__ . '/../PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/SMTP.php';

if (!isset($_POST['reference']) || !is_logged_in()) {
    die("Error: Missing reference or not logged in. Checkout failed.");
}

// 1. Getting all POST data safely:
$reference = $_POST['reference'];
$delivery_address = isset($_POST['delivery_address']) ? trim(strip_tags($_POST['delivery_address'])) : '';
$phone = trim(strip_tags($_POST['phone']));
$delivery_method = trim(strip_tags($_POST['delivery_method']));
$shipping_country = trim(strip_tags($_POST['shipping_country'])); // Moved to the top!

// 2. Calculating the Delivery Fee based on Country & Method:
$delivery_fee = 0.00;
if ($shipping_country !== 'Ghana') {
    $delivery_fee = 250.00; // International Shipping Fee
    $delivery_method = 'Delivery'; // Force delivery for international
    $delivery_address = "International: " . $shipping_country . " - " . $delivery_address; // Tag it for the admin
} else {
    if ($delivery_method === 'Delivery') {
        $delivery_fee = 30.00; // Local Ghana Delivery
    } else {
        $delivery_fee = 0.00; // Campus Pickup
        $delivery_address = "Ashesi Campus Pickup"; // Clear address for pickup
    }
}

$secret_key = 'sk_test_a709e5bb5f005aa80feb7d746edbd6d7c734fce3'; 

// 3. Verifying with Paystack:
$url = 'https://api.paystack.co/transaction/verify/' . $reference;
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $secret_key]);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);

// 4. Processing Orders:
if ($result && $result['status'] == true && $result['data']['status'] == 'success') {
    $amount_paid = $result['data']['amount'] / 100;
    $customer_id = $_SESSION['customer_id'];
    
    $controller = new cartController();
    
    // Passing all the 8 parameters to the controller:
    $order_id = $controller->processPayment(
        $customer_id, 
        $reference, 
        $amount_paid, 
        $delivery_address, 
        $phone, 
        $delivery_method,
        $delivery_fee,
        $shipping_country
    );
    
    if ($order_id) {
        // 5. For sending real Email Receipt:
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com'; 
            $mail->SMTPAuth   = true;
            $mail->Username   = 'mariemeciresall@gmail.com'; 
            $mail->Password   = 'lkkmczibtuzqejzg';    
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            $mail->setFrom('mariemeciresall@gmail.com', 'Dar Al\'Jamal');
            $customer_email = $_SESSION['customer_email'] ?? 'no-reply@daraljamal.com';
            $mail->addAddress($customer_email); 
            
            $mail->isHTML(true);
            $mail->Subject = 'Receipt for your Dar Al\'Jamal Order';
            $mail->Body    = "
                <div style='font-family: Arial; max-width: 600px; margin: auto; padding: 20px; border: 1px solid #eee;'>
                    <h2 style='color: #3e2723; font-family: Georgia;'>Thank you for your order!</h2>
                    <p>Hi <strong>{$_SESSION['customer_name']}</strong>,</p>
                    <p>We have successfully received your payment of <strong>GHS " . number_format($amount_paid, 2) . "</strong>.</p>
                    <p><strong>Order Reference:</strong> {$reference}</p>
                    <p><strong>Shipping Country:</strong> {$shipping_country}</p>
                    <p><strong>Delivery Method:</strong> {$delivery_method}</p>
                    " . ($delivery_method == 'Delivery' ? "<p><strong>Delivery Address:</strong> {$delivery_address}</p>" : "") . "
                    <p>Your beautiful Mauritanian outfits are being prepared.</p>
                    <br>
                    <p style='color: #666;'>Best regards,<br>The Dar Al'Jamal Team</p>
                </div>
            ";

            $mail->send();
        } catch (Exception $e) {
        }

        redirect('../views/payment_success.php');
        
    } else {
        die("<h2 style='color:red'>Payment succeeded, but processPayment() returned false. Check your cartClass.php database insert.</h2>");
    }
} else {
    die("<h2 style='color:red'>Paystack Verification Failed. API Response: " . json_encode($result) . "</h2>");
}
?>