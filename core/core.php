<?php
session_start();

// 2. Idle Timeout Logic (30 minutes)
// 30 minutes in seconds
$timeout_duration = 1800; 
if (isset($_SESSION['LAST_ACTIVITY'])) {
    $elapsed_time = time() - $_SESSION['LAST_ACTIVITY'];
    if ($elapsed_time >= $timeout_duration) {
        session_unset();
        session_destroy();
        session_start(); // Restart to set error message
        $_SESSION['error'] = "Your session expired due to inactivity. Please log in again.";
    }
}
// 3. To update the last activity time:
$_SESSION['LAST_ACTIVITY'] = time(); 

date_default_timezone_set('Africa/Accra'); 

// 4. To load the Translation and Database:
require_once __DIR__ . '/lang.php';
require_once __DIR__ . '/Database.php';

// 5. To handle Language Switching:
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = ($_GET['lang'] === 'fr') ? 'fr' : 'en';
}

// Helper functions:
function redirect($url) {
    header("Location: $url");
    exit();
}
function is_logged_in() {
    return isset($_SESSION['customer_id']);
}
function is_admin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] == 1;
}
function require_admin() {
    if (!is_admin()) {
        $_SESSION['error'] = "Access denied. Please log in as an admin.";
        redirect('../../index.php'); 
    }
}

// The currency functions:
function get_live_fcfa_rate() {
    // To check if we already fetched the rate today (Cache for 24 hours to keep site fast):
    if (isset($_SESSION['fcfa_rate']) && isset($_SESSION['fcfa_time']) && (time() - $_SESSION['fcfa_time'] < 86400)) {
        return $_SESSION['fcfa_rate'];
    }
    
    // Free API endpoint for GHS base:
    $api_url = 'https://open.er-api.com/v6/latest/GHS';
    $ch = curl_init($api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    curl_close($ch);

    $data = json_decode($response, true);
    
    // XOF is the currency code for West African CFA Franc:
    if (isset($data['rates']['XOF'])) {
        $live_rate = $data['rates']['XOF'];
        $_SESSION['fcfa_rate'] = $live_rate;
        $_SESSION['fcfa_time'] = time();
        
        return $live_rate;
    }
    return 50.00; 
}

function format_price($price_ghs) {
    $rate = get_live_fcfa_rate();
    $fcfa = $price_ghs * $rate;
    // Returns the GHS price, a line break, and the small grey FCFA equivalent:
    return "GHS " . number_format($price_ghs, 2) . " <br><span style='font-size: 14px; color: #666; font-weight: normal;'>(~ FCFA " . number_format($fcfa, 0) . ")</span>";
}
?>