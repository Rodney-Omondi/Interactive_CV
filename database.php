<?php

$host = "aws-1-eu-central-1.pooler.supabase.com";
$port = "5432";
$dbname = "postgres";
$username = "postgres.brxfxezrzkwdxvjfltcy";
$password = "Rodneyfx_14!2030";

try {
    $conn = new PDO(
        "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

?>