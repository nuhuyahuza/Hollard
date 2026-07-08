<?php
require_once __DIR__ . '/seed.php';

function claim_status_map()
{
    return [
        0 => ['label' => 'Submitted', 'badge' => 'warning'],
        1 => ['label' => 'Assigned', 'badge' => 'info'],
        2 => ['label' => 'Investigating', 'badge' => 'primary'],
        3 => ['label' => 'Approved', 'badge' => 'success'],
        4 => ['label' => 'Rejected', 'badge' => 'danger'],
        5 => ['label' => 'Settled', 'badge' => 'success'],
        6 => ['label' => 'Closed', 'badge' => 'secondary'],
    ];
}

function claim_status_badge($status)
{
    $map = claim_status_map();
    $status = (int) $status;

    if (!isset($map[$status])) {
        return '<span class="badge bg-dark">Unknown</span>';
    }

    return '<span class="badge bg-' . $map[$status]['badge'] . '">' . htmlspecialchars($map[$status]['label']) . '</span>';
}

function claim_status_label($status)
{
    $map = claim_status_map();
    $status = (int) $status;
    return isset($map[$status]) ? $map[$status]['label'] : 'Unknown';
}

function claim_settlement_label($status)
{
    switch ((int) $status) {
        case 1:
            return 'Pending Settlement';
        case 2:
            return 'Settled';
        default:
            return 'Not Started';
    }
}

function claim_reference($claim)
{
    if (is_array($claim) && isset($claim['claim_number']) && $claim['claim_number'] !== '') {
        return $claim['claim_number'];
    }

    if (is_array($claim) && isset($claim['id'])) {
        return 'CLM-' . str_pad((string) $claim['id'], 5, '0', STR_PAD_LEFT);
    }

    return 'CLM-00000';
}

function claim_notification($conn, $user, $message, $claim_id = null)
{
    $stmt = $conn->prepare("INSERT INTO tbl_notifications (user, notification, claim) VALUES (?,?,?)");
    $stmt->execute([$user, $message, $claim_id]);
}

function claim_storage_relative_dir()
{
    return 'assets/uploads/claims';
}

function claim_storage_absolute_dir()
{
    return dirname(__DIR__) . '/' . claim_storage_relative_dir();
}

function ensure_claim_storage_dir()
{
    $dir = claim_storage_absolute_dir();
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }

    return $dir;
}

function claim_allowed_file_extensions()
{
    return ['pdf', 'png', 'jpg', 'jpeg', 'doc', 'docx'];
}

function claim_upload_limits()
{
    return 5 * 1024 * 1024;
}

function claim_role_prefix($level)
{
    switch ((int) $level) {
        case 0:
            return 'admin';
        case 1:
            return 'staff';
        default:
            return 'user';
    }
}

function claim_dashboard_page($level)
{
    return claim_role_prefix($level) . '?page=claims';
}

function claim_messages_page($level, $claim_id)
{
    return claim_role_prefix($level) . '?page=claim-messages&id=' . urlencode((string) $claim_id);
}

function claim_detail_page($level, $claim_id)
{
    return claim_role_prefix($level) . '?page=claim-detail&id=' . urlencode((string) $claim_id);
}

function can_manage_claims($level)
{
    return in_array((int) $level, [0, 1], true);
}

function claim_status_history($conn, $claim_id, $old_status, $new_status, $changed_by, $remark = null)
{
    $stmt = $conn->prepare("INSERT INTO tbl_claim_status_history (claim_id, old_status, new_status, changed_by, remark, changed_at) VALUES (?,?,?,?,?,?)");
    $stmt->execute([$claim_id, $old_status, $new_status, $changed_by, $remark, date('Y-m-d H:i:s')]);
}

function claim_mark_notifications_read($conn, $claim_id, $user_id)
{
    $stmt = $conn->prepare("UPDATE tbl_notifications SET status = '1' WHERE claim = ? AND user = ?");
    $stmt->execute([$claim_id, $user_id]);
}
