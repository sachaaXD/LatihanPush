<?php
include("DB.php");

class User extends DB
{
    public function getAll()
    {
        $result = $this->conn->query("SELECT * FROM users");

        if (!$result) {
            die("Query error: " . $this->conn->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getUserById($id)
    {
        $result = $this->conn->query("SELECT * FROM users WHERE id = $id");
        return $result->fetch_assoc();
    }
}
