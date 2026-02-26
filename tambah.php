<?php
require 'connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];
    $kategori = $_POST['kategori'];
    $jumlah = $_POST['jumlah'];

    $sql = "INSERT INTO pengeluaran (tanggal, keterangan, kategori, jumlah) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$tanggal, $keterangan, $kategori, $jumlah]);

    header("Location: index.php");
    exit;
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
    <h1>Tambah Pengeluaran</h1>

    <form method="POST">
        Tanggal
        <input type="date" name="tanggal" required>

        Keterangan
        <input type="text" name="keterangan" required>

        Kategori
        <select name="kategori">
            <option>Makan</option>
            <option>Transport</option>
            <option>Belanja</option>
            <option>Pulsa / Internet</option>
            <option>Lainnya</option>
        </select>

        Jumlah
        <input type="number" name="jumlah" required>

        <button type="submit">Simpan</button>
        <a href="index.php" class="btn">Kembali</a>
    </form>
</div>