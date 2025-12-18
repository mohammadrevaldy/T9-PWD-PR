<?php
require_once "Motor.php";
$m = new Motor();

if(isset($_POST['simpan'])) {
    $m->insert($_POST['nama'], $_POST['jenis'], $_POST['harga']);
    header("Location:index.php");
}
?>

<form method="post">
<h3>Tambah Motor</h3>
<input type="text" name="nama" placeholder="Nama Motor" required>
<input type="text" name="jenis" placeholder="Jenis" required>
<input type="number" name="harga" placeholder="Harga" required>
<button name="simpan">Simpan</button>
</form>
