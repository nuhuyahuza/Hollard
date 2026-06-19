<?php
session_start();
require_once('../../db/config.php');
require_once('../../const/organization.php');
require_once('../../const/modules.php');

if (!isset($_POST['submit'])) {
    header('location:../?page=dashboard');
    exit;
}

try {
    $conn = new PDO(
        'mysql:host=' . DBHost . ';dbname=' . DBName . ';charset=' . DBCharset,
        DBUser,
        DBPass
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    ensure_modules_table($conn);

    $modules = load_modules();

    foreach ($modules as $mod) {
        $id = (int) $mod['id'];
        $status = isset($_POST['status'][$id]) ? 1 : 0;
        $admin = isset($_POST['admin_access'][$id]) ? 1 : 0;
        $staff = isset($_POST['staff_access'][$id]) ? 1 : 0;
        $user = isset($_POST['user_access'][$id]) ? 1 : 0;

        $stmt = $conn->prepare(
            'UPDATE tbl_modules SET status = ?, admin_access = ?, staff_access = ?, user_access = ? WHERE id = ?'
        );
        $stmt->execute([$status, $admin, $staff, $user, $id]);
    }

    $_SESSION['reply'] = [['success', 'Module settings updated successfully']];
} catch (PDOException $e) {
    $_SESSION['reply'] = [['warning', 'Failed to update modules: ' . $e->getMessage()]];
}

header('location:../?page=settings');
exit;
