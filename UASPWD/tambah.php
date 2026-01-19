<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    mysqli_query($koneksi, "
        INSERT INTO transaksi (tanggal, jenis, nominal, keterangan)
        VALUES (
            '$_POST[tanggal]',
            '$_POST[jenis]',
            '$_POST[nominal]',
            '$_POST[keterangan]'
        )
    ");
    header("Location: transaksi.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Transaksi</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h2>Tambah Transaksi</h2>

<form method="post">
    <label>Tanggal</label>
    <input type="date" name="tanggal" required>

    <label>Jenis</label>
    <select name="jenis">
        <option value="pemasukan">Pemasukan</option>
        <option value="pengeluaran">Pengeluaran</option>
    </select>

    <label>Nominal</label>
    <input type="number" name="nominal" required>

    <label>Keterangan</label>
    <textarea name="keterangan"></textarea>

    <button type="submit" name="simpan" class="btn">Simpan</button>
</form>

</body>
</html>
