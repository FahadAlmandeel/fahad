<?php
require 'config.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $esim_id = (int)$_POST['esim_id'];
    $plan_id = (int)$_POST['plan_id'];
    try {
        $stmt = $pdo->prepare("INSERT INTO bundles (esim_id, plan_id) VALUES (?, ?)");
        $stmt->execute([$esim_id, $plan_id]);
        header("Location: user_plans.php");
    } catch (PDOException $e) {
        echo "Error adding bundle: " . $e->getMessage();
    }
}
?>