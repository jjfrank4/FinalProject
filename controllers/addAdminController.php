<?php
$message = '';
$sticky = new StickyForm();
$formConfig = [
    'masterStatus' => ['error' => false],
    'name' => [
        'type' => 'text',
        'label' => 'First Name',
        'id' => 'name',
        'name' => 'name',
        'value' => '',
        'required' => true,
        'regex' => 'name',
        'errorMsg' => 'Name must contain only letters, hyphens, apostrophes, and spaces.',
    ],
    'lname' => [
        'type' => 'text',
        'label' => 'Last Name',
        'id' => 'lname',
        'name' => 'lname',
        'value' => '',
        'required' => true,
        'regex' => 'name',
        'errorMsg' => 'Last name must contain only letters, hyphens, apostrophes, and spaces.',
    ],
    'email' => [
        'type' => 'text',
        'label' => 'Email',
        'id' => 'email',
        'name' => 'email',
        'value' => '',
        'required' => true,
        'regex' => 'email',
        'errorMsg' => 'Please enter a valid email address.',
    ],
    'password' => [
        'type' => 'text',
        'label' => 'Password',
        'id' => 'password',
        'name' => 'password',
        'value' => '',
        'required' => true,
        'regex' => 'password',
        'errorMsg' => 'Password cannot be blank.',
    ],
    'status' => [
        'type' => 'select',
        'label' => 'Status',
        'id' => 'status',
        'name' => 'status',
        'selected' => '',
        'required' => true,
        'errorMsg' => 'Please select a status.',
        'options' => [
            '0' => 'Please Select a Status',
            'admin' => 'Admin',
            'staff' => 'Staff',
        ],
    ],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sticky = new StickyForm();
    $formConfig = $sticky->validateForm($_POST, $formConfig);

    if (!$formConfig['masterStatus']['error']) {
        $pdo = new PdoMethods();

        $name     = trim($_POST['name']);
        $lname    = trim($_POST['lname']);
        $fullname = $name . ' ' . $lname;
        $email    = trim($_POST['email']);
        $password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);
        $status   = trim($_POST['status']);

        $bindings = [
            [':email', $email, 'str']
        ];
        $existing = $pdo->selectBinded("SELECT * FROM admins WHERE email = :email", $bindings);

        if ($existing !== 'error' && count($existing) > 0) {
            $message = 'That email already exists. Please use a different email.';
        } else {
            $bindings = [
                [':name',     $fullname, 'str'],
                [':email',    $email,    'str'],
                [':password', $password, 'str'],
                [':status',   $status,   'str'],
            ];

            $sql = "INSERT INTO admins (name, email, password, status) 
                    VALUES (:name, :email, :password, :status)";

            $result = $pdo->otherBinded($sql, $bindings);

            if ($result === 'noerror') {
                $message = 'Admin Information Added';
                foreach ($formConfig as $key => &$element) {
                    if ($key === 'masterStatus') continue;
                    if (isset($element['value'])) $element['value'] = '';
                    if (isset($element['selected'])) $element['selected'] = '';
                }
            } else {
                $message = 'There was an error adding the record';
            }
        }
    }
}

require_once 'views/addAdmin.php';