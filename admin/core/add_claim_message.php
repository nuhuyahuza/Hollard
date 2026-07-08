<?php
session_start();
require_once('../../db/config.php');
require_once('../../const/check_session.php');
require_once('../../const/organization.php');
require_once('../../const/claims_actions.php');

if ($res != 1 || $level != 0 || !isset($_POST['submit'])) {
    header('location:../../');
    exit;
}

$claim_id = $_POST['claim_id'];
$message = trim($_POST['message']);
$visibility = $_POST['visibility'] === 'internal' ? 'internal' : 'customer';

if ($message === '') {
    claims_redirect('admin', 'claim-messages', $claim_id);
}

try {
    $conn = claims_db();
    $claim = claims_fetch($conn, $claim_id);
    if (!claims_assert_access($claim, $level, $account_id)) {
        claims_redirect('admin', 'claims');
    }

    $stmt = $conn->prepare("INSERT INTO tbl_claim_messages (claim_id, sender_id, message, visibility, created_at) VALUES (?,?,?,?,?)");
    $stmt->execute([$claim_id, $account_id, $message, $visibility, date('Y-m-d H:i:s')]);

    if ($visibility === 'customer') {
        claim_notification($conn, $claim['member_id'], 'A new message was added to your claim ' . claim_reference($claim) . '.', $claim_id);
    }

    claims_redirect('admin', 'claim-messages', $claim_id);
} catch (PDOException $e) {
    echo 'Connection failed: ' . $e->getMessage();
}
