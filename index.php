<?php
include('classes/User.php');

$user = new User("localhost", "root", "", "authoop58");

$data = $user->getAll();

if (!empty($data)) {
    echo "<h2>Data User:</h2>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Nickname</th><th>Username</th><th>Password</th></tr>";

    foreach ($data as $row) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['nickname']}</td>";
        echo "<td>{$row['username']}</td>";
        echo "<td>{$row['password']}</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "Data user tidak ditemukan.";
}
?>
