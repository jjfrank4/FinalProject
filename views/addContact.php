<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Contact</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <nav class="mb-4">
        <a href="index.php?page=addContact" class="me-3">Add Contact</a>
        <a href="index.php?page=deleteContacts" class="me-3">Delete Contact(s)</a>
        <?php if ($_SESSION['status'] === 'admin'): ?>
            <a href="index.php?page=addAdmin" class="me-3">Add Admin</a>
            <a href="index.php?page=deleteAdmins" class="me-3">Delete Admin(s)</a>
        <?php endif; ?>
        <a href="index.php?page=logout">Logout</a>
    </nav>

    <h1>Add Contact</h1>

    <?php if (!empty($message)): ?>
        <div class="text-success"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php?page=addContact">
        <div class="row mb-3">
            <?php echo $sticky->renderInput($formConfig['fname'], 'col-md-6'); ?>
            <?php echo $sticky->renderInput($formConfig['lname'], 'col-md-6'); ?>
        </div>

        <div class="row mb-3">
            <?php echo $sticky->renderInput($formConfig['address'], 'col-md-12'); ?>
        </div>

        <div class="row mb-3">
            <?php echo $sticky->renderInput($formConfig['city'], 'col-md-4'); ?>
            <?php echo $sticky->renderSelect($formConfig['state'], 'col-md-4'); ?>
            <div class="col-md-4">
                <label for="zip">Zip Code</label>
                <input type="text" class="form-control" id="zip" name="zip" value="<?php echo isset($_POST['zip']) ? htmlspecialchars($_POST['zip']) : ''; ?>">
            </div>
        </div>

        <div class="row mb-3">
            <?php echo $sticky->renderInput($formConfig['phone'], 'col-md-4'); ?>
            <?php echo $sticky->renderInput($formConfig['email'], 'col-md-4'); ?>
            <?php echo $sticky->renderInput($formConfig['dob'], 'col-md-4'); ?>
        </div>

        <div class="row mb-3">
            <?php echo $sticky->renderRadio($formConfig['age'], 'col-md-12', 'horizontal'); ?>
        </div>

        <div class="row mb-3">
            <?php echo $sticky->renderCheckboxGroup($formConfig['contacts'], 'col-md-12', 'horizontal'); ?>
        </div>

        <button type="submit" class="btn btn-primary">Add Contact</button>
    </form>
</div>
</body>
</html>