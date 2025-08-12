<?php
class DB {
    public $hostname;
    public $username;
    public $password;
    public $database;
    public $conn;

    public function __construct($hostname, $username, $password, $database)
    {
        $this->hostname = $hostname;
        $this->username = $username;
        $this->password = $password;
        $this->database = $database;

        $this->conn = $this->connect();
    }

    public function connect()
    {
        $conn = mysqli_connect($this->hostname, $this->username, $this->password, $this->database);
        if (!$conn) {
            die("Koneksi gagal: " . mysqli_connect_error());
        }
        return $conn;
    }
}
?>
