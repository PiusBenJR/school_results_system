<?php
session_start();
$host = "localhost";
$db   = "school_results";
$user = "root";
$pass = "";
$charset = "utf8mb4";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=$charset", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function logged_in(){ return isset($_SESSION['user_id']); }
function require_login(){ if(!logged_in()){ header("Location: login.php"); exit; } }
function grade($m){
    if($m >= 75) return 'A';
    if($m >= 60) return 'B';
    if($m >= 45) return 'C';
    if($m >= 30) return 'D';
    return 'F';
}
function remark($m){
    if($m >= 75) return 'Excellent';
    if($m >= 60) return 'Very Good';
    if($m >= 45) return 'Good';
    if($m >= 30) return 'Pass';
    return 'Fail';
}
