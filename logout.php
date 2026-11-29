<?php
session_start();

// Saare session variables ko unregister/unset karna
$_SESSION = array();

// Session ko destroy karna
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();

// Redirect to login page (clean URL supported)
header("Location: login");
exit();
?>