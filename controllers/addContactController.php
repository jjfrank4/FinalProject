<?php
$message = '';
$sticky = new StickyForm();
$formConfig = [
    'masterStatus' => ['error' => false],
    'fname' => [
        'type' => 'text',
        'label' => 'First Name',
        'id' => 'fname',
        'name' => 'fname',
        'value' => '',
        'required' => true,
        'regex' => 'name',
        'errorMsg' => 'First name must contain only letters, hyphens, apostrophes, and spaces.',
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
    'address' => [
        'type' => 'text',
        'label' => 'Address',
        'id' => 'address',
        'name' => 'address',
        'value' => '',
        'required' => true,
        'regex' => 'address',
        'errorMsg' => 'Address must start with a number followed by letters and spaces.',
    ],
    'city' => [
        'type' => 'text',
        'label' => 'City',
        'id' => 'city',
        'name' => 'city',
        'value' => '',
        'required' => true,
        'regex' => 'city',
        'errorMsg' => 'City must contain only letters.',
    ],
    'state' => [
        'type' => 'select',
        'label' => 'State',
        'id' => 'state',
        'name' => 'state',
        'selected' => '',
        'required' => true,
        'errorMsg' => 'Please select a state.',
        'options' => [
            '0' => 'Please Select a State',
            'mi' => 'Michigan',
            'oh' => 'Ohio',
            'in' => 'Indiana',
            'il' => 'Illinois',
            'wi' => 'Wisconsin',
        ],
    ],
    'phone' => [
        'type' => 'text',
        'label' => 'Phone',
        'id' => 'phone',
        'name' => 'phone',
        'value' => '',
        'required' => true,
        'regex' => 'phone',
        'errorMsg' => 'Phone must be in format 999.999.9999.',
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
    'dob' => [
        'type' => 'text',
        'label' => 'Date of Birth',
        'id' => 'dob',
        'name' => 'dob',
        'value' => '',
        'required' => true,
        'regex' => 'dob',
        'errorMsg' => 'Date of birth must be in format mm/dd/yyyy.',
    ],
    'age' => [
        'type' => 'radio',
        'label' => 'Choose an Age Range',
        'id' => 'age',
        'name' => 'age',
        'required' => true,
        'errorMsg' => 'You must select an age range.',
        'options' => [
            ['value' => '0-17', 'label' => '0-17', 'checked' => false],
            ['value' => '18-30', 'label' => '18-30', 'checked' => false],
            ['value' => '30-50', 'label' => '30-50', 'checked' => false],
            ['value' => '50+', 'label' => '50+', 'checked' => false],
        ],
    ],
    'contacts' => [
        'type' => 'checkbox',
        'label' => 'Select One or More Options',
        'id' => 'contacts',
        'name' => 'contacts',
        'required' => false,
        'options' => [
            ['value' => 'newsletter', 'label' => 'newsletter', 'checked' => false],
            ['value' => 'email', 'label' => 'email', 'checked' => false],
            ['value' => 'text', 'label' => 'text', 'checked' => false],
        ],
    ],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sticky = new StickyForm();
    $formConfig = $sticky->validateForm($_POST, $formConfig);

    if (!$formConfig['masterStatus']['error']) {
        $pdo = new PdoMethods();

        $fname   = trim($_POST['fname']);
        $lname   = trim($_POST['lname']);
        $address = trim($_POST['address']);
        $city    = trim($_POST['city']);
        $state   = trim($_POST['state']);
        $phone   = trim($_POST['phone']);
        $email   = trim($_POST['email']);
        $dob     = trim($_POST['dob']);
        $age     = trim($_POST['age']);
        $contacts = isset($_POST['contacts']) ? implode(',', $_POST['contacts']) : '';

        $bindings = [
            [':fname',    $fname,    'str'],
            [':lname',    $lname,    'str'],
            [':address',  $address,  'str'],
            [':city',     $city,     'str'],
            [':state',    $state,    'str'],
            [':phone',    $phone,    'str'],
            [':email',    $email,    'str'],
            [':dob',      $dob,      'str'],
            [':age',      $age,      'str'],
            [':contacts', $contacts, 'str'],
        ];

        $sql = "INSERT INTO contacts (fname, lname, address, city, state, phone, email, dob, age, contacts) 
                VALUES (:fname, :lname, :address, :city, :state, :phone, :email, :dob, :age, :contacts)";

        $result = $pdo->otherBinded($sql, $bindings);

        if ($result === 'noerror') {
            $message = 'Contact Information Added';
            foreach ($formConfig as $key => &$element) {
                if ($key === 'masterStatus') continue;
                if (isset($element['value'])) $element['value'] = '';
                if (isset($element['selected'])) $element['selected'] = '';
                if (isset($element['options'])) {
                    foreach ($element['options'] as &$option) {
                        $option['checked'] = false;
                    }
                }
            }
        } else {
            $message = 'There was an error adding the record';
        }
    }
}

require_once 'views/addContact.php';