<?php
require_once __DIR__ . '/../../includes/config.php';
requireLogin();

$id = $_GET['id'] ?? null;
if ($id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM customers WHERE id = ?");
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        // Handle constraint failures implicitly
    }
}
header("Location: index.php");
exit();
?>
