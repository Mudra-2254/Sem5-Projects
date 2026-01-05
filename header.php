<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include header.php safely
$headerPath = __DIR__ . '/header.php';
if (file_exists($headerPath)) {
    include_once($headerPath);
} else {
    // If header.php is missing, show a friendly error
    die('Error: header.php not found. Please check the file path.');
}
?>
