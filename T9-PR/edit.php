<?php
require_once "Motor.php";
$m = new Motor();
$data = mysqli_fetch_assoc($m->getById($_GET['id']));

if(isset($_POST['update'])) {
    $m->update($_GET['id'], $_POST['nama'], $_POST['jenis'], $_POST['harga']);
    header("Location:index.php");
}
?>

<form method="post">
<h3>Edit Motor</h3>
<input type="text" name="nama" value="<?= $data['nama_motor'] ?>">
<input type="text" name="jenis" value="<?= $data['jenis'] ?>">
<input type="number" name="harga" value="<?= $data['harga'] ?>">
<button name="update">Update</button>
</form>
