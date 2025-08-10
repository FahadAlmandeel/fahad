<?php
require 'config.php';
session_start();
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header("Location: index.php");
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $country_id = $_POST['country_id'];
    $data_amount = filter_var($_POST['data_amount'], FILTER_SANITIZE_STRING);
    $duration_days = (int)$_POST['duration_days'];
    $price = (float)$_POST['price'];
    $calls = !empty($_POST['calls']) ? (int)$_POST['calls'] : NULL;
    try {
        $stmt = $pdo->prepare("INSERT INTO plans (country_id, data_amount, duration_days, price, calls) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$country_id, $data_amount, $duration_days, $price, $calls]);
        header("Location: dashboard.php");
    } catch (PDOException $e) {
        echo "Error adding plan: " . $e->getMessage();
    }
}
?>