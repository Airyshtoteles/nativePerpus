<?php
$host = "localhost";
$db = "dbperpus";
$user = "root";
$pass = "";

try {
    $c = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    // ERROR MODE
    $c->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>