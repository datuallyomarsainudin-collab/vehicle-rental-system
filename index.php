<?php
// Vehicle Rental Information System - Datu Allyomar G. Sainudin
require_once 'config.php';

$records = $pdo->query('SELECT * FROM rentals ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vehicle Rental Information System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; }
        th, td { border: 1px solid #444; padding: 6px 10px; text-align: left; }
        .error { color: #b00020; }
        footer { margin-top: 30px; font-size: 0.85em; color: #555; }
    </style>
</head>
<body>
    <h1>Vehicle Rental Information System</h1>
    <p><a href="create.php">Add New</a></p>

    <?php if (count($records) === 0): ?>
        <p>No records found.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Customer Name</th>
                <th>Vehicle Plate Number</th>
                <th>Rental Start Date</th>
                <th>Return Date</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($records as $record): ?>
            <tr>
                <td><?= htmlspecialchars($record['id'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($record['customer_name'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($record['vehicle_plate'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($record['rental_start'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($record['return_date'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <a href="view.php?id=<?= (int)$record['id'] ?>">View</a> |
                    <a href="edit.php?id=<?= (int)$record['id'] ?>">Edit</a> |
                    <a href="delete.php?id=<?= (int)$record['id'] ?>">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <footer>Prepared by Datu Allyomar G. Sainudin</footer>
</body>
</html>
