<?php
/**
 * Module access control – loads tbl_modules and provides helpers.
 */

require_once __DIR__ . '/seed.php';

$MODULES = [];
$PAGE_MODULE_MAP = [
    'dashboard' => 'dashboard',
    'categories' => 'categories',
    'sub-categories' => 'sub_categories',
    'ticket_categories' => 'ticket_categories',
    'policy' => 'policies',
    'staff' => 'staff',
    'users' => 'users',
    'applications' => 'applications',
    'pending_applications' => 'applications',
    'approved_applications' => 'applications',
    'denied_applications' => 'applications',
    'tickets' => 'tickets',
    'pending_tickets' => 'tickets',
    'active_tickets' => 'tickets',
    'closed_tickets' => 'tickets',
    'ticket-detail' => 'tickets',
    'report_tools' => 'reports',
    'general_report' => 'reports',
    'apply' => 'policies',
    'history' => 'applications',
    'generate' => 'tickets',
    'history2' => 'tickets',
    'message_center' => 'tickets',
    'claims' => 'claims',
    'submit_claim' => 'claims',
    'pending_claims' => 'claims',
    'assigned_claims' => 'claims',
    'approved_claims' => 'claims',
    'rejected_claims' => 'claims',
    'settled_claims' => 'claims',
    'claim-detail' => 'claims',
    'claim-messages' => 'claims',
];

function load_modules()
{
    global $MODULES;

    if (!empty($MODULES)) {
        return $MODULES;
    }

    try {
        $conn = new PDO(
            'mysql:host=' . DBHost . ';dbname=' . DBName . ';charset=' . DBCharset,
            DBUser,
            DBPass
        );
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        ensure_modules_table($conn);
        ensure_catalog_seed($conn);
        ensure_claims_module($conn);

        $stmt = $conn->prepare('SELECT * FROM tbl_modules ORDER BY sort_order ASC');
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rows as $row) {
            $MODULES[$row['module_key']] = $row;
        }
    } catch (PDOException $e) {
        $MODULES = default_modules_fallback();
    }

    if (empty($MODULES)) {
        $MODULES = default_modules_fallback();
    }

    return $MODULES;
}

function ensure_modules_table($conn)
{
    $conn->exec("CREATE TABLE IF NOT EXISTS `tbl_modules` (
      `id` int(10) NOT NULL AUTO_INCREMENT,
      `module_key` varchar(50) NOT NULL,
      `module_name` varchar(100) NOT NULL,
      `icon` varchar(50) DEFAULT 'fa-cube',
      `sort_order` int(3) NOT NULL DEFAULT 0,
      `status` tinyint(1) NOT NULL DEFAULT 1,
      `admin_access` tinyint(1) NOT NULL DEFAULT 1,
      `staff_access` tinyint(1) NOT NULL DEFAULT 0,
      `user_access` tinyint(1) NOT NULL DEFAULT 0,
      PRIMARY KEY (`id`),
      UNIQUE KEY `module_key` (`module_key`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $count = (int) $conn->query('SELECT COUNT(*) FROM tbl_modules')->fetchColumn();
    if ($count === 0) {
        $sql = file_get_contents(__DIR__ . '/../db/install_modules.sql');
        if ($sql) {
            foreach (array_filter(array_map('trim', explode(';', $sql))) as $statement) {
                if (stripos($statement, 'CREATE TABLE') !== false || stripos($statement, 'INSERT INTO') !== false || stripos($statement, 'UPDATE `tbl_organization`') !== false) {
                    try {
                        $conn->exec($statement);
                    } catch (PDOException $e) {
                        // ignore duplicate seed errors
                    }
                }
            }
        }
    }
}

function default_modules_fallback()
{
    return [
        'dashboard' => ['module_key' => 'dashboard', 'status' => 1, 'admin_access' => 1, 'staff_access' => 1, 'user_access' => 1],
        'categories' => ['module_key' => 'categories', 'status' => 1, 'admin_access' => 1, 'staff_access' => 1, 'user_access' => 0],
        'sub_categories' => ['module_key' => 'sub_categories', 'status' => 1, 'admin_access' => 1, 'staff_access' => 1, 'user_access' => 0],
        'ticket_categories' => ['module_key' => 'ticket_categories', 'status' => 1, 'admin_access' => 1, 'staff_access' => 1, 'user_access' => 0],
        'policies' => ['module_key' => 'policies', 'status' => 1, 'admin_access' => 1, 'staff_access' => 1, 'user_access' => 1],
        'staff' => ['module_key' => 'staff', 'status' => 1, 'admin_access' => 1, 'staff_access' => 0, 'user_access' => 0],
        'users' => ['module_key' => 'users', 'status' => 1, 'admin_access' => 1, 'staff_access' => 1, 'user_access' => 0],
        'applications' => ['module_key' => 'applications', 'status' => 1, 'admin_access' => 1, 'staff_access' => 1, 'user_access' => 1],
        'tickets' => ['module_key' => 'tickets', 'status' => 1, 'admin_access' => 1, 'staff_access' => 1, 'user_access' => 1],
        'reports' => ['module_key' => 'reports', 'status' => 1, 'admin_access' => 1, 'staff_access' => 0, 'user_access' => 0],
        'claims' => ['module_key' => 'claims', 'status' => 1, 'admin_access' => 1, 'staff_access' => 1, 'user_access' => 1],
    ];
}

function ensure_claims_module($conn)
{
    try {
        $stmt = $conn->prepare("INSERT INTO tbl_modules (module_key, module_name, icon, sort_order, status, admin_access, staff_access, user_access) VALUES ('claims', 'Claims', 'fa-file-invoice', 11, 1, 1, 1, 1) ON DUPLICATE KEY UPDATE module_name = VALUES(module_name), icon = VALUES(icon), sort_order = VALUES(sort_order), status = VALUES(status), admin_access = VALUES(admin_access), staff_access = VALUES(staff_access), user_access = VALUES(user_access)");
        $stmt->execute();
    } catch (PDOException $e) {
        // ignore module bootstrap failures
    }
}

function module_allowed($module_key, $level)
{
    $modules = load_modules();

    if (!isset($modules[$module_key])) {
        return true;
    }

    $mod = $modules[$module_key];

    if ((int) $mod['status'] !== 1) {
        return false;
    }

    switch ((int) $level) {
        case 0:
            return (int) $mod['admin_access'] === 1;
        case 1:
            return (int) $mod['staff_access'] === 1;
        case 2:
            return (int) $mod['user_access'] === 1;
        default:
            return false;
    }
}

function page_allowed($page, $level)
{
    if (in_array($page, ['profile', 'notifications', 'dashboard'], true)) {
        return true;
    }

    if ((int) $level === 0 && $page === 'settings') {
        return true;
    }

    global $PAGE_MODULE_MAP;

    if (!isset($PAGE_MODULE_MAP[$page])) {
        return true;
    }

    return module_allowed($PAGE_MODULE_MAP[$page], $level);
}

load_modules();
