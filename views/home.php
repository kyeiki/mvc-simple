<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MVC Simple - User Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
        }
        .btn {
            display: inline-block;
            padding: 8px 16px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin: 5px;
        }
        .btn-success {
            background-color: #28a745;
        }
        .btn-danger {
            background-color: #dc3545;
        }
        .btn-warning {
            background-color: #ffc107;
            color: #212529;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .actions {
            display: flex;
            gap: 5px;
        }
        .message {
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Sistem Manajemen Pengguna (MVC Simple)</h1>
        
        <a href="/mvc-simple/home/create" class="btn btn-success">+ Tambah Pengguna Baru</a>
        
        <h2>Daftar Pengguna</h2>
        
        <?php if (empty($users)): ?>
            <p>Belum ada data pengguna.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Tanggal Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['id']); ?></td>
                            <td><?php echo htmlspecialchars($user['name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo date('d-m-Y H:i', strtotime($user['created_at'])); ?></td>
                            <td class="actions">
                                <a href="/mvc-simple/home/user/<?php echo $user['id']; ?>" class="btn">Lihat</a>
                                <a href="/mvc-simple/home/edit/<?php echo $user['id']; ?>" class="btn btn-warning">Edit</a>
                                <a href="/mvc-simple/home/delete/<?php echo $user['id']; ?>" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        
        <div style="margin-top: 30px; padding: 15px; background-color: #e9ecef; border-radius: 4px;">
            <h3>Tentang MVC Pattern</h3>
            <p><strong>Model-View-Controller (MVC)</strong> adalah pola arsitektur yang memisahkan aplikasi menjadi tiga komponen utama:</p>
            <ul>
                <li><strong>Model:</strong> Mengelola data dan logika bisnis (dalam contoh: UserModel.php)</li>
                <li><strong>View:</strong> Menampilkan data kepada pengguna (dalam contoh: file di folder views/)</li>
                <li><strong>Controller:</strong> Mengatur alur aplikasi dan menghubungkan Model dengan View (dalam contoh: HomeController.php)</li>
            </ul>
        </div>
    </div>
</body>
</html>