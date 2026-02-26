<?php
require 'connection.php';

$stmt = $pdo->query("SELECT * FROM pengeluaran ORDER BY id DESC");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = $pdo->query("SELECT SUM(jumlah) as total FROM pengeluaran")->fetch();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Pengeluaran Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <h1>Pengeluaran Mahasiswa</h1>

        <p>Total Pengeluaran:
            <b>Rp <?= number_format($total['total'] ?? 0); ?></b>
        </p>

        <a href="tambah.php" class="btn btn-tambah">+ Tambah Data</a>

        <table>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th>Kategori</th>
                <th>Jumlah</th>
                <th>Aksi</th>
            </tr>

            <?php $no = 1;
            foreach ($data as $row): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $row['tanggal']; ?></td>
                    <td><?= $row['keterangan']; ?></td>
                    <td><?= $row['kategori']; ?></td>
                    <td>Rp <?= number_format($row['jumlah']); ?></td>
                    <td>
                        <a class="btn btn-edit" href="edit.php?id=<?= $row['id']; ?>">Edit</a>
                        <a class="btn btn-hapus" href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('Hapus data?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>

        </table>
    </div>

</body>

</html>