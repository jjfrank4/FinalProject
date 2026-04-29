<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

require_once 'classes/Db_conn.php';
require_once 'classes/PdoMethods.php';
require_once 'classes/Validation.php';
require_once 'classes/StickyForm.php';

$page = isset($_GET['page']) ? $_GET['page'] : '';

// Pages only admins can access
$adminPages = ['addAdmin', 'deleteAdmins'];

// Pages that require at least staff login
$staffPages = ['welcome', 'addContact', 'deleteContacts', 'logout'];

$allProtected = array_merge($staffPages, $adminPages);

// If no page or invalid page, redirect to login
if ($page === '' || (!in_array($page, $allProtected) && $page !== 'login')) {
    header('Location: index.php?page=login');
    exit();
}

// If not logged in and trying to access a protected page, redirect to login
if (in_array($page, $allProtected) && !isset($_SESSION['user_id'])) {
    header('Location: index.php?page=login');
    exit();
}

// If staff tries to access admin only page, redirect to login
if (in_array($page, $adminPages) && $_SESSION['status'] !== 'admin') {
    header('Location: index.php?page=login');
    exit();
}

// If already logged in and tries to go to login, redirect to welcome
if ($page === 'login' && isset($_SESSION['user_id'])) {
    header('Location: index.php?page=welcome');
    exit();
}

require_once 'controllers/router.php';