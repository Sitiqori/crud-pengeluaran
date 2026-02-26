<?php
require 'connection.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM pengeluaran WHERE id=?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];
    $kategori = $_POST['kategori'];
    $jumlah = $_POST['jumlah'];

    $sql = "UPDATE pengeluaran SET tanggal=?, keterangan=?, kategori=?, jumlah=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$tanggal, $keterangan, $kategori, $jumlah, $id]);

    header("Location: index.php");
    exit;
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
    <h1>Edit Pengeluaran</h1>

    <form method="POST">
        Tanggal
        <input type="date" name="tanggal" value="<?= $data['tanggal']; ?>">

        Keterangan
        <input type="text" name="keterangan" value="<?= $data['keterangan']; ?>">

        Kategori
        <input type="text" name="kategori" value="<?= $data['kategori']; ?>">

        Jumlah
        <input type="number" name="jumlah" value="<?= $data['jumlah']; ?>">

        <button type="submit">Update</button>
    </form>
</div>