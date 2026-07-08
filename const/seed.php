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
