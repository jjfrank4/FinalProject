<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Contact(s)</title>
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

    <h1>Delete Contact(s)</h1>

    <?php if (!empty($message)): ?>
        <div class="text-success"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php?page=deleteContacts">
        <button type="submit" class="btn btn-danger mb-3">Delete</button>

        <?php if (empty($records) || $records === 'error'): ?>
            <p>There are no records to display</p>
        <?php else: ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Address</th>
                    <th>City</th>
                    <th>State</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>DOB</th>
                    <th>Contact</th>
                    <th>Age</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($records as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['fname']); ?></td>
                    <td><?php echo htmlspecialchars($row['lname']); ?></td>
                    <td><?php echo htmlspecialchars($row['address']); ?></td>
                    <td><?php echo htmlspecialchars($row['city']); ?></td>
                    <td><?php echo htmlspecialchars($row['state']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['dob']); ?></td>
                    <td><?php echo htmlspecialchars($row['contacts']); ?></td>
                    <td><?php echo htmlspecialchars($row['age']); ?></td>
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