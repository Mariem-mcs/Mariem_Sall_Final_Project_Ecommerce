<?php
require_once __DIR__ . '/../core/core.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
require_once __DIR__ . '/../PHPMailer/Exception.php';
require_once __DIR__ . '/../PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/SMTP.php';

if (!is_logged_in() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../index.php');
}
$order_id = (int)$_POST['order_id'];
$message = trim(strip_tags($_POST['message']));
$customer_name = $_SESSION['customer_name'];
$customer_email = $_SESSION['customer_email'];
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com'; 
    $mail->SMTPAuth   = true;
    $mail->Username   = 'mariemeciresall@gmail.com'; 
    $mail->Password   = 'lkkmczibtuzqejzg';    
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // Send to the Admin:
    $mail->setFrom('mariemeciresall@gmail.com', 'Dar Al\'Jamal Support');
    $mail->addAddress('mariemeciresall@gmail.com'); 
    
    // Set Reply-To as the customer so the admin can reply directly to them:
    $mail->addReplyTo($customer_email, $customer_name);

    $mail->isHTML(true);
    $mail->Subject = "Support Request for Order #$order_id";
    $mail->Body    = "
        <h2>New Support Request</h2>
        <p><strong>Customer:</strong> {$customer_name} ({$customer_email})</p>
        <p><strong>Order ID:</strong> #{$order_id}</p>
        <p><strong>Message:</strong></p>
        <p style='background: #f4f4f4; padding: 15px; border-left: 4px solid #d4af37;'>{$message}</p>
    ";
    $mail->send();
    $_SESSION['success'] = "Your message has been sent to support. We will contact you shortly.";
} catch (Exception $e) {
    $_SESSION['error'] = "Failed to send message. Please try again later.";
}

redirect('../views/my_orders.php');
?>