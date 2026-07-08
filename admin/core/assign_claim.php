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
$staff = $_POST['staff'];

try {
    $conn = claims_db();
    $claim = claims_fetch($conn, $claim_id);
    if (!$claim) {
        claims_redirect('admin', 'claims');
    }

    $stmt = $conn->prepare("UPDATE tbl_claims SET assigned_to = ?, status = '1', updated_at = ? WHERE id = ?");
    $stmt->execute([$staff, date('Y-m-d H:i:s'), $claim_id]);
    claim_status_history($conn, $claim_id, $claim['status'], 1, $account_id, 'Claim assigned');
    claim_notification($conn, $claim['member_id'], 'Your claim ' . claim_reference($claim) . ' has been assigned for review.', $claim_id);
    claim_notification($conn, $staff, 'A claim ' . claim_reference($claim) . ' was assigned to you.', $claim_id);

    $_SESSION['reply'] = array(array('success', 'Claim assigned successfully.'));
    claims_redirect('admin', 'claim-detail', $claim_id);
} catch (PDOException $e) {
    echo 'Connection failed: ' . $e->getMessage();
}
