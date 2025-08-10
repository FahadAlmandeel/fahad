<?php
require 'config.php';
session_start();
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header("Location: index.php");
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $image_url = filter_var($_POST['image_url'], FILTER_SANITIZE_URL);
    try {
        $stmt = $pdo->prepare("INSERT INTO countries (name, image_url) VALUES (?, ?)");
        $stmt->execute([$name, $image_url]);
        header("Location: dashboard.php");
    } catch (PDOException $e) {
        echo "Error adding country: " . $e->getMessage();
    }
}
?>