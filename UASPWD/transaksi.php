<?php
include 'koneksi.php';

$query = mysqli_query($koneksi, "SELECT * FROM transaksi ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Transaksi</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            padding: 30px;
        }

        h2 {
            margin-bottom: 20px;
        }

        .btn {
            padding: 8px 16px;
            border-radius: 6px;
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            margin-right: 5px;
        }

        .btn-tambah {
            background: #3498db;
        }

        .btn-dashboard {
            background: #7f8c8d;
        }

        .btn-edit {
            background: #2980b9;
        }

        .btn-hapus {
            background: #e74c3c;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0,0,0,0.08);
            margin-top: 20px;
        }

        th {
            background: #2c3e50;
            color: #fff;
            padding: 12px;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        th, td {
            text-align: center;
            vertical-align: middle;
        }

        tr:hover {
            background: #f1f1f1;
        }
    </style>
</head>
<body>

<h2>Data Transaksi</h2>

<a href="tambah.php" class="btn btn-tambah">Tambah Transaksi</a>
<a href="index.php" class="btn btn-dashboard">Dashboard</a>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Jenis</th>
            <th>Nominal</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; ?>
        <?php while ($data = mysqli_fetch_assoc($query)) { ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $data['tanggal']; ?></td>
                <td><?= ucfirst($data['jenis']); ?></td>
                <td>Rp <?= number_format($data['nominal'], 0, ',', '.'); ?></td>
                <td><?= $data['keterangan']; ?></td>
                <td>
                    <a href="edit.php?id=<?= $data['id']; ?>" class="btn btn-edit">Edit</a>
                    <a href="hapus.php?id=<?= $data['id']; ?>"
                       class="btn btn-hapus"
                       onclick="return confirm('Yakin ingin menghapus data?')">
                       Hapus
                    </a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

</body>
</html>
