<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "ten_csdl_cua_ban";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>
