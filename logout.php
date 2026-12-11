<?php
require_once __DIR__ . '/core/core.php';

// Destroying all the session data:
session_unset();
session_destroy();

// Redirecting to home
redirect('index.php');
?>