<?php
$servername = "localhost";
$username = "root";
$password = "";
$db_connect = "electronics_catalog";

$dsn = "mysql:servername=$servername;dbname=electronics_catalog";

try{
    $conn = new PDO($dsn,$username,$password);
}catch(PDOException $e){
    "Database not connected successfully" .$e->getMessage();
}
?>