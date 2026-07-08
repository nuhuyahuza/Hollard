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
