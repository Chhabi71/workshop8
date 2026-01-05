<?php
$host = 'localhost';
$db = 'np03cs4a240358';
$user = 'np03cs4a240358';
$pass = 'vox4lZ1bVa';
try {
$pdo = new PDO(
"mysql:host=$host;dbname=$db;charset=utf8",
$user,
$pass,
[
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]
);
} catch (PDOException $e) {
die("Database connection failed");
}