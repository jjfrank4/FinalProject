<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Admin(s)</title>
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

    <h1>Delete Admin(s)</h1>

    <?php if (!empty($message)): ?>
        <div class="text-success"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php?page=deleteAdmins">
        <button type="submit" class="btn btn-danger mb-3">Delete</button>

        <?php if (empty($records) || $records === 'error'): ?>
            <p>There are no records to display</p>
        <?php else: ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Password</th>
                    <th>Status</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($records as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['password']); ?></td>
                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                    <td><input type="checkbox" name="delete_ids[]" value="<?php echo $row['id']; ?>"></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </form>
</div>
</body>
</html>