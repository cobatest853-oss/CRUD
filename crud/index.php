<?php
include 'config.php';

$stmt = $conn->prepare("SELECT * FROM users");
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Users</title>

<!-- CSS langsung di dalam file -->
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f4f6f8;
        margin: 0;
        padding: 0;
    }

    .container {
        width: 90%;
        max-width: 900px;
        margin: 50px auto;
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }

    h1 {
        text-align: center;
        color: #333;
        font-weight: 600;
    }

    .btn-add {
        display: inline-block;
        background-color: #007bff;
        color: white;
        padding: 10px 18px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: 500;
        transition: 0.3s;
    }

    .btn-add:hover {
        background-color: #0056b3;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 25px;
    }

    table th, table td {
        border: 1px solid #ddd;
        padding: 12px;
        text-align: center;
    }

    table th {
        background-color: #007bff;
        color: white;
    }

    table tr:nth-child(even) {
        background-color: #f8f9fa;
    }

    .btn-edit, .btn-delete {
        text-decoration: none;
        color: white;
        padding: 6px 10px;
        border-radius: 4px;
        font-size: 14px;
        transition: 0.3s;
    }

    .btn-edit {
        background-color: #ffc107;
    }

    .btn-edit:hover {
        background-color: #e0a800;
    }

    .btn-delete {
        background-color: #dc3545;
    }

    .btn-delete:hover {
        background-color: #b02a37;
    }

    footer {
        text-align: center;
        margin-top: 40px;
        color: #777;
        font-size: 14px;
    }

</style>
</head>
<body>

<div class="container">
    <h1>📋 Daftar Pengguna</h1>
    <div style="text-align:right; margin-bottom: 15px;">
        <a href="create.php" class="btn-add">+ Tambah User Baru</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>

        <?php if (count($users) > 0): ?>
            <?php foreach($users as $user): ?>
            <tr>
                <td><?= htmlspecialchars($user['id']) ?></td>
                <td><?= htmlspecialchars($user['name']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td>
                    <a href="update.php?id=<?= $user['id'] ?>" class="btn-edit">✏️ Edit</a>
                    <a href="delete.php?id=<?= $user['id'] ?>" class="btn-delete" onclick="return confirm('Yakin hapus data ini?')">🗑️ Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4" style="color:#888;">Belum ada data pengguna.</td>
            </tr>
        <?php endif; ?>
    </table>

    <footer>
        <p>CRUD PHP + MySQL sederhana © <?= date('Y') ?></p>
    </footer>
</div>

</body>
</html>
