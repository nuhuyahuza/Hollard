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
$settlement_amount = (float) $_POST['settlement_amount'];
$remark = trim($_POST['remark']);

try {
    $conn = claims_db();
    $claim = claims_fetch($conn, $claim_id);
    if (!$claim) {
        claims_redirect('admin', 'claims');
    }

    $stmt = $conn->prepare("UPDATE tbl_claims SET settlement_amount = ?, settlement_status = '2', status = '5', settled_at = ?, updated_at = ? WHERE id = ?");
    $stmt->execute([$settlement_amount, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'), $claim_id]);
    claim_status_history($conn, $claim_id, $claim['status'], 5, $account_id, $remark);
    claim_notification($conn, $claim['member_id'], 'Settlement has been recorded for claim ' . claim_reference($claim) . '.', $claim_id);
    $_SESSION['reply'] = array(array('success', 'Claim settlement recorded successfully.'));
    claims_redirect('admin', 'claim-detail', $claim_id);
} catch (PDOException $e) {
    echo 'Connection failed: ' . $e->getMessage();
}
