<?php
require_once __DIR__ . '/claims.php';

function claims_db()
{
    $conn = new PDO('mysql:host=' . DBHost . ';dbname=' . DBName . ';charset=' . DBCharset . ';collation=' . DBCollation . ';prefix=' . DBPrefix . '', DBUser, DBPass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $conn;
}

function claims_redirect($role_prefix, $page, $id = null)
{
    $location = '../?page=' . $page;
    if ($id !== null) {
        $location .= '&id=' . urlencode((string) $id);
    }
    header('location:' . $location);
    exit;
}

function claims_notify_roles($conn, $levels, $message, $claim_id)
{
    if (empty($levels)) {
        return;
    }

    $placeholders = implode(',', array_fill(0, count($levels), '?'));
    $stmt = $conn->prepare("SELECT id FROM tbl_users WHERE level IN ($placeholders)");
    $stmt->execute($levels);
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $user_row) {
        claim_notification($conn, $user_row['id'], $message, $claim_id);
    }
}

function claims_fetch($conn, $claim_id)
{
    $stmt = $conn->prepare("SELECT * FROM tbl_claims WHERE id = ?");
    $stmt->execute([$claim_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function claims_assert_access($claim, $level, $account_id)
{
    if (!$claim) {
        return false;
    }

    if ((int) $level === 2) {
        return (int) $claim['member_id'] === (int) $account_id;
    }

    return in_array((int) $level, [0, 1], true);
}

function claims_handle_upload($conn, $claim_id, $uploader_id, $file_input)
{
    if (!isset($_FILES[$file_input]) || $_FILES[$file_input]['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Please choose a valid document to upload.');
    }

    $extension = strtolower(pathinfo($_FILES[$file_input]['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, claim_allowed_file_extensions(), true)) {
        throw new RuntimeException('Unsupported document type.');
    }

    if ((int) $_FILES[$file_input]['size'] > claim_upload_limits()) {
        throw new RuntimeException('Document size exceeds the 5MB limit.');
    }

    $storage_dir = ensure_claim_storage_dir();
    $stored_name = 'claim_' . $claim_id . '_' . time() . '_' . mt_rand(1000, 9999) . '.' . $extension;
    $absolute_path = $storage_dir . '/' . $stored_name;

    if (!move_uploaded_file($_FILES[$file_input]['tmp_name'], $absolute_path)) {
        throw new RuntimeException('Unable to store the uploaded document.');
    }

    $relative_path = claim_storage_relative_dir() . '/' . $stored_name;
    $stmt = $conn->prepare("INSERT INTO tbl_claim_documents (claim_id, uploaded_by, file_name, file_path, file_type, created_at) VALUES (?,?,?,?,?,?)");
    $stmt->execute([$claim_id, $uploader_id, $_FILES[$file_input]['name'], $relative_path, $_FILES[$file_input]['type'] ?: $extension, date('Y-m-d H:i:s')]);
}
