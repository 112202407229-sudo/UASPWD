<?php
include "koneksi.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id='$id'"));

if (isset($_POST['update'])) {
    mysqli_query($koneksi, "
        UPDATE transaksi SET
        tanggal='$_POST[tanggal]',
        jenis='$_POST[jenis]',
        nominal='$_POST[nominal]',
        keterangan='$_POST[keterangan]'
        WHERE id='$id'
    ");
    header("Location: transaksi.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Transaksi</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h2>Edit Transaksi</h2>

<form method="post">
    <label>Tanggal</label>
    <input type="date" name="tanggal" value="<?= $data['tanggal'] ?>">

    <label>Jenis</label>
    <select name="jenis">
        <option value="pemasukan" <?= $data['jenis']=='pemasukan'?'selected':'' ?>>Pemasukan</option>
        <option value="pengeluaran" <?= $data['jenis']=='pengeluaran'?'selected':'' ?>>Pengeluaran</option>
    </select>

    <label>Nominal</label>
    <input type="number" name="nominal" value="<?= $data['nominal'] ?>">

    <label>Keterangan</label>
    <textarea name="keterangan"><?= $data['keterangan'] ?></textarea>

    <button type="submit" name="update" class="btn">Update</button>
</form>

</body>
</html>
