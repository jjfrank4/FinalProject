<?php
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $pdo = new PdoMethods();

    $bindings = [
        [':email', $email, 'str']
    ];

    $result = $pdo->selectBinded("SELECT * FROM admins WHERE email = :email", $bindings);

    if ($result !== 'error' && count($result) > 0) {
        $user = $result[0];
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['status'] = $user['status'];
            header('Location: index.php?page=welcome');
            exit();
        }
    }
    $error = 'Invalid email or password.';
}

require_once 'views/login.php';