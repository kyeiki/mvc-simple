<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengguna - MVC Simple</title>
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
        }
        .detail {
            margin: 20px 0;
        }
        .detail-row {
            display: flex;
            margin-bottom: 10px;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        .detail-label {
            font-weight: bold;
            width: 150px;
        }
        .detail-value {
            flex: 1;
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
        .btn-warning {
            background-color: #ffc107;
            color: #212529;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Detail Pengguna</h1>
        
        <div class="detail">
            <div class="detail-row">
                <div class="detail-label">ID:</div>
                <div class="detail-value"><?php echo htmlspecialchars($user['id']); ?></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Nama:</div>
                <div class="detail-value"><?php echo htmlspecialchars($user['name']); ?></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Email:</div>
                <div class="detail-value"><?php echo htmlspecialchars($user['email']); ?></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Tanggal Dibuat:</div>
                <div class="detail-value"><?php echo date('d-m-Y H:i:s', strtotime($user['created_at'])); ?></div>
            </div>
        </div>
        
        <a href="/mvc-simple/" class="btn">Kembali ke Daftar</a>
        <a href="/mvc-simple/home/edit/<?php echo $user['id']; ?>" class="btn btn-warning">Edit Pengguna</a>
    </div>
</body>
</html>