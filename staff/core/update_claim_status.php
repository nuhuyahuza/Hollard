<?php
session_start();
require_once('../../db/config.php');
require_once('../../const/check_session.php');
require_once('../../const/organization.php');
require_once('../../const/claims_actions.php');

if ($res != 1 || $level != 1 || !isset($_POST['submit'])) {
    header('location:../../');
    exit;
}

$claim_id = $_POST['claim_id'];
$status = (int) $_POST['status'];
$remark = trim($_POST['remark']);

if (!in_array($status, [1, 2, 6], true)) {
    claims_redirect('staff', 'claim-detail', $claim_id);
}

try {
    $conn = claims_db();
    $claim = claims_fetch($conn, $claim_id);
    if (!$claim) {
        claims_redirect('staff', 'claims');
    }

    $stmt = $conn->prepare("UPDATE tbl_claims SET status = ?, updated_at = ? WHERE id = ?");
    $stmt->execute([$status, date('Y-m-d H:i:s'), $claim_id]);
    claim_status_history($conn, $claim_id, $claim['status'], $status, $account_id, $remark);
    claim_notification($conn, $claim['member_id'], 'Your claim ' . claim_reference($claim) . ' is now ' . claim_status_label($status) . '.', $claim_id);
    $_SESSION['reply'] = array(array('success', 'Claim status updated successfully.'));
    claims_redirect('staff', 'claim-detail', $claim_id);
} catch (PDOException $e) {
    echo 'Connection failed: ' . $e->getMessage();
}
