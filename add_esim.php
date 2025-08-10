<?php
require 'config.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $esim_number = filter_var($_POST['esim_number'], FILTER_SANITIZE_STRING);
    try {
        $stmt = $pdo->prepare("INSERT INTO esims (user_id, esim_number) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user_id'], $esim_number]);
        header("Location: user_plans.php");
    } catch (PDOException $e) {
        echo "Error adding eSIM: " . $e->getMessage();
    }
}
?>