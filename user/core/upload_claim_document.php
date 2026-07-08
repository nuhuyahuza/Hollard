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

try {
    $conn = claims_db();
    $claim = claims_fetch($conn, $claim_id);
    if (!claims_assert_access($claim, $level, $account_id)) {
        claims_redirect('user', 'claims');
    }

    claims_handle_upload($conn, $claim_id, $account_id, 'document');
    if (!empty($claim['assigned_to'])) {
        claim_notification($conn, $claim['assigned_to'], 'A new document was added to claim ' . claim_reference($claim) . '.', $claim_id);
    }
    $_SESSION['reply'] = array(array('success', 'Document uploaded successfully.'));
    claims_redirect('user', 'claim-detail', $claim_id);
} catch (RuntimeException $e) {
    $_SESSION['reply'] = array(array('danger', $e->getMessage()));
    claims_redirect('user', 'claim-detail', $claim_id);
} catch (PDOException $e) {
    echo 'Connection failed: ' . $e->getMessage();
}
