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
            $result = $pdo->otherBinded("DELETE FROM contacts WHERE id = :id", $bindings);
        }
        if ($result === 'noerror') {
            $message = 'Contact(s) deleted';
        } else {
            $message = 'Could not delete the contacts';
        }
    }
}

$records = $pdo->selectNotBinded("SELECT * FROM contacts ORDER BY lname, fname");

require_once 'views/deleteContacts.php';