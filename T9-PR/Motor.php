<?php
require_once "Database.php";

class Motor extends Database {

    public function getAll() {
        return mysqli_query($this->conn, "SELECT * FROM motor");
    }

    public function insert($nama, $jenis, $harga) {
        return mysqli_query($this->conn,
            "INSERT INTO motor VALUES(NULL,'$nama','$jenis','$harga')");
    }

    public function getById($id) {
        return mysqli_query($this->conn,
            "SELECT * FROM motor WHERE id=$id");
    }

    public function update($id, $nama, $jenis, $harga) {
        return mysqli_query($this->conn,
            "UPDATE motor SET 
             nama_motor='$nama', jenis='$jenis', harga='$harga'
             WHERE id=$id");
    }

    public function delete($id) {
        return mysqli_query($this->conn,
            "DELETE FROM motor WHERE id=$id");
    }
}
