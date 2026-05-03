<?php
require 'config.php';

$client = ['name' => '', 'email' => '', 'phone' => '', 'address' => ''];
$isEdit = false;
$errors = [];

if (isset($_GET['id'])) {
    $isEdit = true;
    $stmt = $pdo->prepare('SELECT * FROM clients WHERE id = ?');
    $stmt->execute([(int) $_GET['id']]);
    $client = $stmt->fetch();
    if (!$client) {
        header('Location: index.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $phone   = trim($_POST['phone']   ?? '');
    $address = trim($_POST['address'] ?? '');
    $id      = (int) ($_POST['id']    ?? 0);

    // Validation
    if ($name === '')    $errors[] = 'Name is required.';
    if ($email === '')   $errors[] = 'Email is required.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';
    if ($phone === '')   $errors[] = 'Phone is required.';
    if ($address === '') $errors[] = 'Address is required.';

    if (empty($errors)) {
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE clients SET name=?, email=?, phone=?, address=? WHERE id=?');
            $stmt->execute([$name, $email, $phone, $address, $id]);
            header('Location: index.php?success=updated');
        } else {
            $stmt = $pdo->prepare('INSERT INTO clients (name, email, phone, address) VALUES (?, ?, ?, ?)');
            $stmt->execute([$name, $email, $phone, $address]);
            header('Location: index.php?success=created');
        }
        exit;
    }

    $client = compact('name', 'email', 'phone', 'address');
    $client['id'] = $id;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $isEdit ? 'Edit Client' : 'New Client' ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f0f0; padding: 30px; }
        h1 { margin-bottom: 20px; font-size: 24px; color: #222; }
        .card {
            background: #fff;
            border-radius: 6px;
            padding: 28px;
            max-width: 520px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.1);
        }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 14px; font-weight: bold; margin-bottom: 5px; color: #333; }
        input[type=text], input[type=email] {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            font-size: 14px;
        }
        input:focus { outline: none; border-color: #2563eb; box-shadow: 0 0 0 2px rgba(37,99,235,.15); }
        .btn-save {
            padding: 9px 22px;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
            margin-right: 8px;
        }
        .btn-save:hover { background: #1d4ed8; }
        .btn-cancel {
            padding: 9px 22px;
            background: #6b7280;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-cancel:hover { background: #4b5563; }
        .errors {
            background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5;
            padding: 10px 15px; border-radius: 4px; margin-bottom: 16px; font-size: 14px;
        }
        .errors ul { padding-left: 18px; }
    </style>
</head>
<body>
    <h1><?= $isEdit ? 'Edit Client' : 'New Client' ?></h1>
    <div class="card">
        <?php if (!empty($errors)): ?>
            <div class="errors">
                <ul>
                    <?php foreach ($errors as $e): ?>
                        <li><?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="form.php">
            <input type="hidden" name="id" value="<?= htmlspecialchars($client['id'] ?? '') ?>">

            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name"
                       value="<?= htmlspecialchars($client['name']) ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars($client['email']) ?>" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="text" id="phone" name="phone"
                       value="<?= htmlspecialchars($client['phone']) ?>" required>
            </div>
            <div class="form-group">
                <label for="address">Address</label>
                <input type="text" id="address" name="address"
                       value="<?= htmlspecialchars($client['address']) ?>" required>
            </div>

            <button type="submit" class="btn-save">
                <?= $isEdit ? 'Update Client' : 'Save Client' ?>
            </button>
            <a href="index.php" class="btn-cancel">Cancel</a>
        </form>
    </div>
</body>
</html>
