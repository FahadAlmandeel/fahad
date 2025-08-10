<?php
require 'config.php';
session_start();
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header("Location: index.php");
    exit;
}
if (isset($_GET['id'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM countries WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        header("Location: dashboard.php");
    } catch (PDOException $e) {
        echo "Error deleting country: " . $e->getMessage();
    }
}
?>