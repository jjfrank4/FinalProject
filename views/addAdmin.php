<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Admin</title>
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

    <h1>Add Admin</h1>

    <?php if (!empty($message)): ?>
        <div class="text-success"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php?page=addAdmin">
        <div class="row mb-3">
            <?php echo $sticky->renderInput($formConfig['name'], 'col-md-6'); ?>
            <?php echo $sticky->renderInput($formConfig['lname'], 'col-md-6'); ?>
        </div>

        <div class="row mb-3">
            <?php echo $sticky->renderInput($formConfig['email'], 'col-md-4'); ?>
            <?php echo $sticky->renderInput($formConfig['password'], 'col-md-4'); ?>
            <?php echo $sticky->renderSelect($formConfig['status'], 'col-md-4'); ?>
        </div>

        <button type="submit" class="btn btn-primary">Add Admin</button>
    </form>
</div>
</body>
</html>