<?php
class Database {
    protected $conn;

    public function __construct() {
        $this->conn = mysqli_connect("localhost","root","","motor");
        if (!$this->conn) {
            die("Koneksi gagal");
        }
    }
}
