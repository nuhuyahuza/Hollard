<?php
session_start();
require_once('../../db/config.php');
require_once('../../const/check_session.php');
require_once('../../const/organization.php');
require_once('../../const/claims_actions.php');

if ($res != 1 || $level != 2 || !isset($_GET['id'])) {
    header('location:../../');
    exit;
}

try {
    $conn = claims_db();
    $stmt = $conn->prepare("SELECT d.*, c.member_id FROM tbl_claim_documents d LEFT JOIN tbl_claims c ON d.claim_id = c.id WHERE d.id = ?");
    $stmt->execute([$_GET['id']]);
    $document = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$document || (int) $document['member_id'] !== (int) $account_id) {
        claims_redirect('user', 'claims');
    }

    $path = dirname(__DIR__, 2) . '/' . $document['file_path'];
    if (!file_exists($path)) {
        claims_redirect('user', 'claim-detail', $document['claim_id']);
    }

    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . basename($document['file_name']) . '"');
    header('Content-Length: ' . filesize($path));
    readfile($path);
    exit;
} catch (PDOException $e) {
    echo 'Connection failed: ' . $e->getMessage();
}
