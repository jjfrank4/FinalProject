<?php
switch ($page) {
    case 'login':
        require_once 'controllers/loginController.php';
        break;
    case 'welcome':
        require_once 'controllers/welcomeController.php';
        break;
    case 'addContact':
        require_once 'controllers/addContactController.php';
        break;
    case 'deleteContacts':
        require_once 'controllers/deleteContactsController.php';
        break;
    case 'addAdmin':
        require_once 'controllers/addAdminController.php';
        break;
    case 'deleteAdmins':
        require_once 'controllers/deleteAdminsController.php';
        break;
    case 'logout':
        require_once 'controllers/logout.php';
        break;
    default:
        header('Location: index.php?page=login');
        exit();
}