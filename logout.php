<?php
session_start();

// Destroy all session data
$_SESSION = [];
session_destroy();

// Remove the cookie by setting expiry in the past
if (isset($_COOKIE['user_name'])) {
    setcookie('user_name', '', time() - 3600, '/');
}

// Redirect back to form
header('Location: form.php');
exit();