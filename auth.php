<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function check_admin_auth() {
    if (empty($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        $currentPage = basename($_SERVER['PHP_SELF']);
        $queryString = $_SERVER['QUERY_STRING'] ? '?' . $_SERVER['QUERY_STRING'] : '';
        header("Location: login.php?redirect=" . urlencode($currentPage . $queryString));
        exit;
    }
}
