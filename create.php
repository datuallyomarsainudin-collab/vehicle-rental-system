<?php
// Vehicle Rental Information System - Datu Allyomar G. Sainudin
require_once 'config.php';

// Returns true only for a real calendar date written as YYYY-MM-DD.
function isValidDate($value)
{
    $date = DateTime::createFromFormat('Y-m-d', $value);
    return $date !== false && $date->format('Y-m-d') === $value;
}

$errors = [];
$fields = ['customer_name', 'vehicle_plate', 'rental_start', 'return_date'];
$record = [
    'customer_name' => '',
    'vehicle_plate' => '',
    'rental_start' => '',
    'return_date' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($fields as $field) {
        $record[$field] = isset($_POST[$field]) && is_string($_POST[$field]) ? trim($_POST[$field]) : '';
    }

    // Required fields (trimmed, so spaces only are rejected).
    if ($record['customer_name'] === '') {
        $errors[] = 'Customer Name is required.';
    } elseif (mb_strlen($record['customer_name']) > 100) {
        $errors[] = 'Customer Name must be at most 100 characters.';
    }
    if ($record['vehicle_plate'] === '') {
        $errors[] = 'Vehicle Plate Number is required.';
    } elseif (mb_strlen($record['vehicle_plate']) > 20) {
        $errors[] = 'Vehicle Plate Number must be at most 20 characters.';
    }
    if ($record['rental_start'] === '') {
        $errors[] = 'Rental Start Date is required.';
    }
    if ($record['return_date'] === '') {
        $errors[] = 'Return Date is required.';
    }

    // Both dates must be real YYYY-MM-DD dates before they are compared.
    $startOk = $record['rental_start'] === '' || isValidDate($record['rental_start']);
    $returnOk = $record['return_date'] === '' || isValidDate($record['return_date']);

    if (!$startOk) {
        $errors[] = 'Rental Start Date must be a valid date in YYYY-MM-DD format.';
    }
    if (!$returnOk) {
        $errors[] = 'Return Date must be a valid date in YYYY-MM-DD format.';
    }

    // Return date must be later than the start date (YYYY-MM-DD strings compare correctly).
    if ($record['rental_start'] !== '' && $record['return_date'] !== '' && $startOk && $returnOk
        && $record['return_date'] <= $record['rental_start']) {
        $errors[] = 'Return Date must be later than the Rental Start Date.';
    }

    if (count($errors) === 0) {
        $stmt = $pdo->prepare('INSERT INTO rentals (customer_name, vehicle_plate, rental_start, return_date) VALUES (:customer_name, :vehicle_plate, :rental_start, :return_date)');
        $stmt->execute([
            ':customer_name' => $record['customer_name'],
            ':vehicle_plate' => $record['vehicle_plate'],
            ':rental_start' => $record['rental_start'],
            ':return_date' => $record['return_date']
        ]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Rental</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; }
        th, td { border: 1px solid #444; padding: 6px 10px; text-align: left; }
        .error { color: #b00020; }
        footer { margin-top: 30px; font-size: 0.85em; color: #555; }
    </style>
</head>
<body>
    <h1>Add Rental</h1>

    <?php if (count($errors) > 0): ?>
        <ul class="error">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" novalidate>
        <label for="customer_name">Customer Name</label><br>
        <input type="text" id="customer_name" name="customer_name" maxlength="100" value="<?= htmlspecialchars($record['customer_name'], ENT_QUOTES, 'UTF-8') ?>" required><br><br>
        <label for="vehicle_plate">Vehicle Plate Number</label><br>
        <input type="text" id="vehicle_plate" name="vehicle_plate" maxlength="20" value="<?= htmlspecialchars($record['vehicle_plate'], ENT_QUOTES, 'UTF-8') ?>" required><br><br>
        <label for="rental_start">Rental Start Date</label><br>
        <input type="date" id="rental_start" name="rental_start" value="<?= htmlspecialchars($record['rental_start'], ENT_QUOTES, 'UTF-8') ?>" required><br><br>
        <label for="return_date">Return Date</label><br>
        <input type="date" id="return_date" name="return_date" value="<?= htmlspecialchars($record['return_date'], ENT_QUOTES, 'UTF-8') ?>" required><br><br>
        <button type="submit">Save</button>
        <a href="index.php">Cancel</a>
    </form>

    <footer>Prepared by Datu Allyomar G. Sainudin</footer>
</body>
</html>
