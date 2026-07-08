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

$policy_application_id = $_POST['policy_application_id'];
$claim_type = trim($_POST['claim_type']);
$incident_date = $_POST['incident_date'];
$description = trim($_POST['description']);
$amount_claimed = (float) $_POST['amount_claimed'];

if ($claim_type === '' || $description === '' || $amount_claimed < 0) {
    $_SESSION['reply'] = array(array('danger', 'Please complete all claim details.'));
    claims_redirect('user', 'submit_claim');
}

try {
    $conn = claims_db();
    $stmt = $conn->prepare("SELECT tbl_policy_applications.*, tbl_insuarance_policy.id AS policy_id FROM tbl_policy_applications LEFT JOIN tbl_insuarance_policy ON tbl_policy_applications.policy_id = tbl_insuarance_policy.id WHERE tbl_policy_applications.id = ? AND tbl_policy_applications.member_id = ? AND tbl_policy_applications.status = '1'");
    $stmt->execute([$policy_application_id, $account_id]);
    $policy_row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$policy_row) {
        $_SESSION['reply'] = array(array('danger', 'Select a valid active policy before submitting a claim.'));
        claims_redirect('user', 'submit_claim');
    }

    $created_at = date('Y-m-d H:i:s');
    $stmt = $conn->prepare("INSERT INTO tbl_claims (member_id, policy_application_id, policy_id, claim_type, incident_date, description, amount_claimed, status, settlement_status, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->execute([$account_id, $policy_application_id, $policy_row['policy_id'], $claim_type, $incident_date, $description, $amount_claimed, 0, 0, $created_at, $created_at]);
    $claim_id = $conn->lastInsertId();
    $claim_number = 'CLM-' . str_pad((string) $claim_id, 5, '0', STR_PAD_LEFT);

    $stmt = $conn->prepare("UPDATE tbl_claims SET claim_number = ? WHERE id = ?");
    $stmt->execute([$claim_number, $claim_id]);

    claims_handle_upload($conn, $claim_id, $account_id, 'evidence');
    claim_status_history($conn, $claim_id, null, 0, $account_id, 'Claim submitted');
    claims_notify_roles($conn, [0], 'A new claim (' . $claim_number . ') was submitted.', $claim_id);

    $_SESSION['reply'] = array(array('success', 'Your claim was submitted successfully.'));
    claims_redirect('user', 'claim-detail', $claim_id);
} catch (RuntimeException $e) {
    $_SESSION['reply'] = array(array('danger', $e->getMessage()));
    claims_redirect('user', 'submit_claim');
} catch (PDOException $e) {
    echo 'Connection failed: ' . $e->getMessage();
}
