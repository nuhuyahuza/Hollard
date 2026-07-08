<?php
/**
 * Catalog seed bootstrap – insurance products and ticket categories.
 */

function ensure_catalog_seed($conn)
{
    try {
        $count = (int) $conn->query('SELECT COUNT(*) FROM tbl_insuarance_category')->fetchColumn();
        if ($count > 0) {
            return;
        }
    } catch (PDOException $e) {
        return;
    }

    $sql = file_get_contents(__DIR__ . '/../db/seed_catalog.sql');
    if (!$sql) {
        return;
    }

    foreach (array_filter(array_map('trim', explode(';', $sql))) as $statement) {
        if (stripos($statement, 'INSERT INTO') === false) {
            continue;
        }

        try {
            $conn->exec($statement);
        } catch (PDOException $e) {
            // ignore duplicate seed errors
        }
    }
}

function ensure_policy_application_columns($conn)
{
    $columns = [
        'rejection_reason' => "ALTER TABLE `tbl_policy_applications` ADD COLUMN `rejection_reason` TEXT NULL AFTER `status`",
        'rejected_by' => "ALTER TABLE `tbl_policy_applications` ADD COLUMN `rejected_by` varchar(200) NULL AFTER `rejection_reason`",
        'rejected_at' => "ALTER TABLE `tbl_policy_applications` ADD COLUMN `rejected_at` date NULL AFTER `rejected_by`",
    ];

    foreach ($columns as $column => $sql) {
        try {
            $stmt = $conn->prepare("SHOW COLUMNS FROM `tbl_policy_applications` LIKE ?");
            $stmt->execute([$column]);
            $exists = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$exists) {
                $conn->exec($sql);
            }
        } catch (PDOException $e) {
            // ignore bootstrap failures if the table is not ready yet
        }
    }
}

function ensure_claims_tables($conn)
{
    try {
        $conn->exec("CREATE TABLE IF NOT EXISTS `tbl_claims` (
          `id` int(10) NOT NULL AUTO_INCREMENT,
          `claim_number` varchar(50) DEFAULT NULL,
          `member_id` int(10) NOT NULL,
          `policy_application_id` int(10) DEFAULT NULL,
          `policy_id` int(10) DEFAULT NULL,
          `claim_type` varchar(120) NOT NULL,
          `incident_date` date NOT NULL,
          `description` text NOT NULL,
          `amount_claimed` decimal(12,2) NOT NULL DEFAULT 0.00,
          `assigned_to` int(10) DEFAULT NULL,
          `status` tinyint(1) NOT NULL DEFAULT 0,
          `decision_reason` text DEFAULT NULL,
          `settlement_amount` decimal(12,2) DEFAULT NULL,
          `settlement_status` tinyint(1) NOT NULL DEFAULT 0,
          `settled_at` datetime DEFAULT NULL,
          `created_at` datetime NOT NULL,
          `updated_at` datetime DEFAULT NULL,
          PRIMARY KEY (`id`),
          UNIQUE KEY `claim_number` (`claim_number`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $conn->exec("CREATE TABLE IF NOT EXISTS `tbl_claim_documents` (
          `id` int(10) NOT NULL AUTO_INCREMENT,
          `claim_id` int(10) NOT NULL,
          `uploaded_by` int(10) NOT NULL,
          `file_name` varchar(255) NOT NULL,
          `file_path` varchar(255) NOT NULL,
          `file_type` varchar(120) NOT NULL,
          `created_at` datetime NOT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $conn->exec("CREATE TABLE IF NOT EXISTS `tbl_claim_messages` (
          `id` int(10) NOT NULL AUTO_INCREMENT,
          `claim_id` int(10) NOT NULL,
          `sender_id` int(10) NOT NULL,
          `message` text NOT NULL,
          `visibility` varchar(20) NOT NULL DEFAULT 'customer',
          `created_at` datetime NOT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $conn->exec("CREATE TABLE IF NOT EXISTS `tbl_claim_status_history` (
          `id` int(10) NOT NULL AUTO_INCREMENT,
          `claim_id` int(10) NOT NULL,
          `old_status` tinyint(1) DEFAULT NULL,
          `new_status` tinyint(1) NOT NULL,
          `changed_by` int(10) NOT NULL,
          `remark` text DEFAULT NULL,
          `changed_at` datetime NOT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    } catch (PDOException $e) {
        return;
    }

    ensure_claims_notification_column($conn);
}

function ensure_claims_notification_column($conn)
{
    try {
        $stmt = $conn->prepare("SHOW COLUMNS FROM `tbl_notifications` LIKE ?");
        $stmt->execute(['claim']);
        $exists = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$exists) {
            $conn->exec("ALTER TABLE `tbl_notifications` ADD COLUMN `claim` int(10) DEFAULT NULL AFTER `status`");
        }
    } catch (PDOException $e) {
        // ignore bootstrap failures if notifications table is not ready yet
    }
}
