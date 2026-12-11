<?php
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/customerController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../views/register.php');
}
// 1. Sanitizing the inputs:
$name = trim(strip_tags($_POST['name']));
$email = trim(strip_tags($_POST['email']));
$password = $_POST['password'];
$phone = trim(strip_tags($_POST['phone']));
$city = trim(strip_tags($_POST['city']));
$errors = [];

// Name: Only letters and spaces allowed, minimum 3 characters
if (!preg_match("/^[a-zA-Z\s]{3,100}$/", $name)) {
    $errors[] = "Name must contain only letters and spaces (min 3 characters).";
}

// Email: Must be a valid email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

// Phone: Only numbers, plus signs, and hyphens allowed. 7 to 15 digits.
if (!preg_match("/^(?=.*[1-9])[0-9+\-\s]{7,15}$/", $phone)) {
    $errors[] = "Please enter a valid phone number (7 to 15 digits, cannot be all zeros).";
}

// Password: Minimum 8 characters, at least 1 letter, 1 number
if (!preg_match("/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d@$!%*#?&]{8,}$/", $password)) {
    $errors[] = "Password must be at least 8 characters long and include at least one letter and one number.";
}

// City: Only letters and spaces
if (!preg_match("/^[a-zA-Z\s]{2,50}$/", $city)) {
    $errors[] = "City must contain only letters and spaces.";
}

// This is for if there are any validation errors, it will stop and send customers back:
if (!empty($errors)) {
    $_SESSION['error'] = implode("<br>", $errors);
    redirect('../views/register.php');
}

// 3. The process to Controller:
$controller = new customerController();
$result = $controller->processRegistration([
    'name' => $name,
    'email' => $email,
    'password' => $password,
    'phone' => $phone,
    'city' => $city
]);

if ($result['success']) {
    $_SESSION['success'] = $result['message'];
    redirect('../views/login.php');
} else {
    $_SESSION['error'] = $result['message'];
    redirect('../views/register.php');
}
?>