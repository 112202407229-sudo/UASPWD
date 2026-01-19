<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "koneksi.php";

// Default nilai aman
$pemasukan = 0;
$pengeluaran = 0;

// Query pemasukan
$q1 = mysqli_query($koneksi,
    "SELECT SUM(nominal) AS total FROM transaksi WHERE jenis='pemasukan'"
);
if ($q1) {
    $pemasukan = mysqli_fetch_assoc($q1)['total'] ?? 0;
}

// Query pengeluaran
$q2 = mysqli_query($koneksi,
    "SELECT SUM(nominal) AS total FROM transaksi WHERE jenis='pengeluaran'"
);
if ($q2) {
    $pengeluaran = mysqli_fetch_assoc($q2)['total'] ?? 0;
}

$saldo = $pemasukan - $pengeluaran;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelontong Store Manajemen Stok</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(135deg, #43cea2, #185a9d);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .wrapper {
            background: #ffffff;
            padding: 40px;
            width: 900px;
            border-radius: 18px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            text-align: center;
            animation: fadeIn 0.8s ease-in-out;
        }

        h1 {
            margin-bottom: 10px;
            color: #185a9d;
        }

        p.subtitle {
            margin-bottom: 40px;
            color: #555;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            padding: 25px;
            border-radius: 14px;
            color: white;
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card.pemasukan {
            background: linear-gradient(135deg, #56ab2f, #a8e063);
        }

        .card.pengeluaran {
            background: linear-gradient(135deg, #cb2d3e, #ef473a);
        }

        .card.saldo {
            background: linear-gradient(135deg, #396afc, #2948ff);
        }

        .card h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 500;
        }

        .card h2 {
            margin-top: 10px;
            font-size: 26px;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #185a9d;
            color: white;
            text-decoration: none;
            border-radius: 30px;
            transition: 0.3s;
            font-weight: 500;
        }

        .btn:hover {
            background: #0f3c6e;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .wrapper {
                width: 90%;
            }
            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="wrapper">
    <h1>Kelontong Store</h1>
    <h1>Money Management</h1>
    <p class="subtitle">Dashboard pencatatan pemasukan dan pengeluaran</p>

    <div class="cards">
        <div class="card pemasukan">
            <h3>Total Pemasukan</h3>
            <h2>Rp <?= number_format($pemasukan) ?></h2>
        </div>

        <div class="card pengeluaran">
            <h3>Total Pengeluaran</h3>
            <h2>Rp <?= number_format($pengeluaran) ?></h2>
        </div>

        <div class="card saldo">
            <h3>Saldo</h3>
            <h2>Rp <?= number_format($saldo) ?></h2>
        </div>
    </div>

    <a href="transaksi.php" class="btn">Kelola Transaksi</a>
</div>

</body>
</html>
