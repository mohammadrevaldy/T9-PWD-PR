<?php
require_once "Motor.php";
$m = new Motor();
$data = $m->getAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Daftar Motor</title>
<link rel="stylesheet" href="style.css">
<script src="script.js"></script>
</head>
<body>

<h2>Daftar Motor</h2>
<div class="header">
    <div class="logo">RM</div>
    <div class="brand">
        <h1>REVALDY MOTOR</h1>
        <span>Bukan untuk pembeli miskin 
            nu teu boga duit tong datang
        </span>
    </div>
</div>

<div class="hero"></div>

<div class="container">

<a href="tambah.php" class="btn">+ Tambah Motor</a>

<table>
<tr>
    <th>ID</th>
    <th>Nama Motor</th>
    <th>Jenis</th>
    <th>Harga</th>
    <th>Aksi</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['nama_motor'] ?></td>
    <td><?= $row['jenis'] ?></td>
    <td>Rp <?= number_format($row['harga']) ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id'] ?>" class="edit">Ubah</a>
        <a href="hapus.php?id=<?= $row['id'] ?>" 
           class="hapus"
           onclick="return konfirmasi()">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>

</body>
</html>
