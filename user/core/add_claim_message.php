<?php
session_start();
require_once('../../db/config.php');
require_once('../../const/check_session.php');
require_once('../../const/organization.php');
require_once('../../const/claims_actions.php');

if ($res != 1 || $level != 2 || !isset($_POST['submit'])) {
    header('location:../../');
    exit;
}

$claim_id = $_POST['claim_id'];
$message = trim($_POST['message']);

if ($message === '') {
    claims_redirect('user', 'claim-messages', $claim_id);
}

try {
    $conn = claims_db();
    $claim = claims_fetch($conn, $claim_id);
    if (!claims_assert_access($claim, $level, $account_id)) {
        claims_redirect('user', 'claims');
    }

    $stmt = $conn->prepare("INSERT INTO tbl_claim_messages (claim_id, sender_id, message, visibility, created_at) VALUES (?,?,?,?,?)");
    $stmt->execute([$claim_id, $account_id, $message, 'customer', date('Y-m-d H:i:s')]);

    if (!empty($claim['assigned_to'])) {
        claim_notification($conn, $claim['assigned_to'], 'A new message was added to claim ' . claim_reference($claim) . '.', $claim_id);
    } else {
        claims_notify_roles($conn, [0], 'A new message was added to unassigned claim ' . claim_reference($claim) . '.', $claim_id);
    }

    claims_redirect('user', 'claim-messages', $claim_id);
} catch (PDOException $e) {
    echo 'Connection failed: ' . $e->getMessage();
}
