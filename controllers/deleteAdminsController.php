<?php
$message = '';
$pdo = new PdoMethods();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ids = isset($_POST['delete_ids']) ? $_POST['delete_ids'] : [];
    
    if (!empty($ids)) {
        foreach ($ids as $id) {
            $bindings = [
                [':id', $id, 'int']
            ];
            $result = $pdo->otherBinded("DELETE FROM admins WHERE id = :id", $bindings);
        }
        if ($result === 'noerror') {
            $message = 'Admin(s) deleted';
        } else {
            $message = 'Could not delete the admins';
        }
    }
}

$records = $pdo->selectNotBinded("SELECT * FROM admins ORDER BY name");

require_once 'views/deleteAdmins.php';