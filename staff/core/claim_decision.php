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
$decision = (int) $_POST['decision'];
$reason = trim($_POST['reason']);

if (!in_array($decision, [3, 4], true) || $reason === '') {
    $_SESSION['reply'] = array(array('danger', 'A decision reason is required.'));
    claims_redirect('staff', 'claim-detail', $claim_id);
}

try {
    $conn = claims_db();
    $claim = claims_fetch($conn, $claim_id);
    if (!$claim) {
        claims_redirect('staff', 'claims');
    }

    $settlement_status = $decision === 3 ? 1 : 0;
    $stmt = $conn->prepare("UPDATE tbl_claims SET status = ?, decision_reason = ?, settlement_status = ?, updated_at = ? WHERE id = ?");
    $stmt->execute([$decision, $reason, $settlement_status, date('Y-m-d H:i:s'), $claim_id]);
    claim_status_history($conn, $claim_id, $claim['status'], $decision, $account_id, $reason);
    claim_notification($conn, $claim['member_id'], 'Your claim ' . claim_reference($claim) . ' has been ' . strtolower(claim_status_label($decision)) . '.', $claim_id);
    $_SESSION['reply'] = array(array('success', 'Claim decision saved successfully.'));
    claims_redirect('staff', 'claim-detail', $claim_id);
} catch (PDOException $e) {
    echo 'Connection failed: ' . $e->getMessage();
}
