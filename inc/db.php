<?php
// Neon PostgreSQL connection via PDO
$dsn = "pgsql:host=ep-withered-mouse-aei863bo-pooler.c-2.us-east-2.aws.neon.tech;port=5432;dbname=event_pass;sslmode=require";
$user = "neondb_owner";
$password = "npg_2Nlfzp9nRiVH";

try {
    $conn = new PDO($dsn, $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->exec("SET NAMES 'utf8'");
} catch(PDOException $e){
    die("Connection failed: " . $e->getMessage());
}
?>
