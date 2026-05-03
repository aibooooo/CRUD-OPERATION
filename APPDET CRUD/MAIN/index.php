<?php
require 'config.php';

$stmt = $pdo->query('SELECT * FROM clients ORDER BY id ASC');
$clients = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List of Clients</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f0f0; padding: 30px; }
        h1 { margin-bottom: 15px; font-size: 28px; color: #222; }
        .btn-new {
            display: inline-block;
            padding: 8px 18px;
            background: #2563eb;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .btn-new:hover { background: #1d4ed8; }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(0,0,0,0.1);
        }
        th, td { padding: 12px 15px; text-align: left; font-size: 14px; border-bottom: 1px solid #e5e7eb; }
        th { font-weight: bold; color: #222; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f9fafb; }
        .btn-edit, .btn-delete {
            padding: 5px 14px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            text-decoration: none;
            display: inline-block;
        }
        .btn-edit   { background: #2563eb; color: #fff; margin-right: 4px; }
        .btn-edit:hover { background: #1d4ed8; }
        .btn-delete { background: #dc2626; color: #fff; }
        .btn-delete:hover { background: #b91c1c; }
        .alert-success {
            background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7;
            padding: 10px 15px; border-radius: 4px; margin-bottom: 15px; font-size: 14px;
        }
    </style>
</head>
<body>
    <h1>List of Clients</h1>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert-success">
            <?php
            $msg = ['created' => 'Client created successfully.',
                    'updated' => 'Client updated successfully.',
                    'deleted' => 'Client deleted successfully.'];
            echo htmlspecialchars($msg[$_GET['success']] ?? 'Operation successful.');
            ?>
        </div>
    <?php endif; ?>

    <a href="form.php" class="btn-new">New Client</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($clients)): ?>
                <tr><td colspan="7" style="text-align:center;color:#888;">No clients found.</td></tr>
            <?php else: ?>
                <?php foreach ($clients as $client): ?>
                    <tr>
                        <td><?= htmlspecialchars($client['id']) ?></td>
                        <td><?= htmlspecialchars($client['name']) ?></td>
                        <td><?= htmlspecialchars($client['email']) ?></td>
                        <td><?= htmlspecialchars($client['phone']) ?></td>
                        <td><?= htmlspecialchars($client['address']) ?></td>
                        <td><?= htmlspecialchars($client['created_at']) ?></td>
                        <td>
                            <a href="form.php?id=<?= $client['id'] ?>" class="btn-edit">Edit</a>
                            <a href="delete.php?id=<?= $client['id'] ?>"
                               class="btn-delete"
                               onclick="return confirm('Delete this client?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
