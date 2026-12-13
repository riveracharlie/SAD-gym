<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../backend/config/db.php';
require_role('admin', '../');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin/staffs.php');
    exit;
}

$id      = (int) ($_POST['staff_id'] ?? 0);
$restore = ($_POST['action'] ?? '') === 'restore';

try {
    $pdo = getDbConnection();

    if (!$restore) {
        $count = (int) $pdo->query("SELECT COUNT(*) FROM staff WHERE account_status = 'Active'")->fetchColumn();
        if ($count <= 1) {
            header('Location: ../admin/staffs.php?msg=last');
            exit;
        }
    }

    $stmt = $pdo->prepare('UPDATE staff SET account_status = :s WHERE staff_id = :id');
    $stmt->execute([':s' => $restore ? 'Active' : 'Inactive', ':id' => $id]);

    header('Location: ../admin/staffs.php?msg=' . ($restore ? 'restored' : 'archived'));
} catch (PDOException $e) {
    echo 'Could not update the staff account: ' . htmlspecialchars($e->getMessage());
}