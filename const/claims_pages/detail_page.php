<?php
require_once __DIR__ . '/../claims.php';

if (!isset($_GET['id'])) {
    header('location:' . claim_dashboard_page($level));
    exit;
}

$claim_id = $_GET['id'];
$claim_row = null;
$claim_documents = [];
$staff_rows = [];

try {
    $conn = new PDO('mysql:host=' . DBHost . ';dbname=' . DBName . ';charset=' . DBCharset . ';collation=' . DBCollation . ';prefix=' . DBPrefix . '', DBUser, DBPass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $claim_sql = "SELECT
        c.*,
        member.first_name AS member_first_name,
        member.last_name AS member_last_name,
        member.phone AS member_phone,
        policy.name AS policy_name,
        assignee.first_name AS assignee_first_name,
        assignee.last_name AS assignee_last_name
    FROM tbl_claims c
    LEFT JOIN tbl_users member ON c.member_id = member.id
    LEFT JOIN tbl_insuarance_policy policy ON c.policy_id = policy.id
    LEFT JOIN tbl_users assignee ON c.assigned_to = assignee.id
    WHERE c.id = ?";

    $claim_params = [$claim_id];
    if ((int) $level === 2) {
        $claim_sql .= " AND c.member_id = ?";
        $claim_params[] = $account_id;
    }

    $stmt = $conn->prepare($claim_sql);
    $stmt->execute($claim_params);
    $claim_row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$claim_row) {
        header('location:' . claim_dashboard_page($level));
        exit;
    }

    $stmt = $conn->prepare("SELECT d.*, uploader.first_name, uploader.last_name FROM tbl_claim_documents d LEFT JOIN tbl_users uploader ON d.uploaded_by = uploader.id WHERE d.claim_id = ? ORDER BY d.id DESC");
    $stmt->execute([$claim_id]);
    $claim_documents = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ((int) $level === 0) {
        $stmt = $conn->prepare("SELECT id, first_name, last_name FROM tbl_users WHERE level = '1' ORDER BY first_name");
        $stmt->execute();
        $staff_rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

$claims_route_prefix = claim_role_prefix($level);
$can_upload = ((int) $level === 2 && !in_array((int) $claim_row['status'], [5, 6], true)) || can_manage_claims($level);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?php echo WBName; ?> - Claim Details</title>
<meta name="description" content="Ghana Insurance Management System">
<meta name="author" content="Bwire Mashauri">
<base href="../">
<link rel="shortcut icon" href="assets/media/favicons/favicon.ico">
<link rel="stylesheet" id="css-main" href="assets/css/dashmix.min-5.4.css">
<link rel="stylesheet" href="assets/js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="assets/js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css">
<link rel="stylesheet" href="assets/js/plugins/datatables-responsive-bs5/css/responsive.bootstrap5.min.css">
<link type="text/css" rel="stylesheet" href="assets/loader/waitMe.css">
<?php if (Theme !== "") { print '<link rel="stylesheet" id="css-theme" href="assets/css/themes/' . Theme . '">'; } ?>
</head>
<body>
<?php if ((int) $level === 2) { ?>
<div id="page-container" class="<?php echo Header; ?> <?php echo PageHeader; ?> <?php echo Header; ?> <?php echo MainContent; ?>">
<?php } else { ?>
<div id="page-container" class="sidebar-o <?php echo Header; ?> enable-page-overlay side-scroll <?php echo Sidebar; ?> <?php echo PageHeader; ?> <?php echo Sidebar_Min; ?> <?php echo Sidebar_Pos; ?> <?php echo Header; ?> <?php echo MainContent; ?>">
<?php } ?>
<?php require $claims_nav_include; ?>
<?php if ((int) $level !== 2) { ?>
<main id="main-container">
<?php } ?>
<div class="content">
<?php require dirname(__DIR__) . '/check-reply.php'; ?>
<div class="block block-rounded">
<div class="block-header block-header-default">
<h3 class="block-title">Claim <?php echo htmlspecialchars(claim_reference($claim_row)); ?></h3>
<div class="d-flex gap-1">
<a class="btn btn-sm btn-alt-secondary" href="<?php echo $claims_route_prefix; ?>?page=claims">Back to Claims</a>
<a class="btn btn-sm btn-alt-primary" href="<?php echo $claims_route_prefix; ?>?page=claim-messages&id=<?php echo urlencode((string) $claim_row['id']); ?>">Message Center</a>
</div>
</div>
<div class="block-content">
<div class="row">
<div class="col-lg-7">
<table class="table table-striped table-borderless table-vcenter fs-sm">
<tbody>
<tr><td>Customer</td><td><?php echo htmlspecialchars(trim(($claim_row['member_first_name'] ?? '') . ' ' . ($claim_row['member_last_name'] ?? ''))); ?></td></tr>
<tr><td>Contact</td><td><?php echo htmlspecialchars($claim_row['member_phone'] ?? ''); ?></td></tr>
<tr><td>Policy</td><td><?php echo htmlspecialchars($claim_row['policy_name'] ?? ''); ?></td></tr>
<tr><td>Claim Type</td><td><?php echo htmlspecialchars($claim_row['claim_type']); ?></td></tr>
<tr><td>Amount Claimed</td><td><?php echo money($claim_row['amount_claimed']); ?></td></tr>
<tr><td>Incident Date</td><td><?php echo htmlspecialchars($claim_row['incident_date']); ?></td></tr>
<tr><td>Status</td><td><?php echo claim_status_badge($claim_row['status']); ?></td></tr>
<tr><td>Assigned To</td><td><?php echo htmlspecialchars(trim(($claim_row['assignee_first_name'] ?? '') . ' ' . ($claim_row['assignee_last_name'] ?? '')) ?: 'Unassigned'); ?></td></tr>
<tr><td>Decision Reason</td><td><?php echo nl2br(htmlspecialchars($claim_row['decision_reason'] ?: 'N/A')); ?></td></tr>
<tr><td>Settlement Status</td><td><?php echo htmlspecialchars(claim_settlement_label($claim_row['settlement_status'])); ?></td></tr>
<tr><td>Settlement Amount</td><td><?php echo $claim_row['settlement_amount'] !== null ? money($claim_row['settlement_amount']) : 'N/A'; ?></td></tr>
<tr><td>Settled At</td><td><?php echo htmlspecialchars($claim_row['settled_at'] ?: 'N/A'); ?></td></tr>
<tr><td>Description</td><td><?php echo nl2br(htmlspecialchars($claim_row['description'])); ?></td></tr>
</tbody>
</table>
</div>
<div class="col-lg-5">
<div class="block block-rounded bg-body-light">
<div class="block-header block-header-default">
<h3 class="block-title">Documents</h3>
</div>
<div class="block-content">
<?php if (empty($claim_documents)) { ?>
<p class="text-muted mb-2">No documents uploaded yet.</p>
<?php } ?>
<?php foreach ($claim_documents as $document) { ?>
<div class="border rounded p-2 mb-2">
<div class="fw-semibold"><?php echo htmlspecialchars($document['file_name']); ?></div>
<div class="fs-sm text-muted mb-2">Uploaded by <?php echo htmlspecialchars(trim(($document['first_name'] ?? '') . ' ' . ($document['last_name'] ?? '')) ?: 'Unknown'); ?></div>
<a class="btn btn-sm btn-alt-secondary" href="<?php echo $claims_route_prefix; ?>/core/download_claim_document?id=<?php echo urlencode((string) $document['id']); ?>">Download</a>
</div>
<?php } ?>

<?php if ($can_upload) { ?>
<form class="mt-3" action="<?php echo $claims_route_prefix; ?>/core/upload_claim_document" method="POST" enctype="multipart/form-data">
<input type="hidden" name="claim_id" value="<?php echo htmlspecialchars($claim_row['id']); ?>">
<input type="hidden" name="submit" value="1">
<div class="mb-3">
<label class="form-label">Upload Document</label>
<input name="document" required type="file" class="form-control form-control-alt" accept=".pdf,.png,.jpg,.jpeg,.doc,.docx">
</div>
<button type="submit" class="btn btn-primary btn-sm">Upload</button>
</form>
<?php } ?>
</div>
</div>
<?php if (can_manage_claims($level)) { ?>
<div class="block block-rounded">
<div class="block-header block-header-default">
<h3 class="block-title">Management Actions</h3>
</div>
<div class="block-content">
<?php if ((int) $level === 0) { ?>
<form class="mb-4" action="admin/core/assign_claim" method="POST">
<input type="hidden" name="submit" value="1">
<input type="hidden" name="claim_id" value="<?php echo htmlspecialchars($claim_row['id']); ?>">
<div class="mb-2">
<label class="form-label">Assign Staff</label>
<select name="staff" required class="form-control form-control-alt">
<option selected disabled value="">Choose</option>
<?php foreach ($staff_rows as $staff_row) { ?>
<option value="<?php echo htmlspecialchars($staff_row['id']); ?>"><?php echo htmlspecialchars($staff_row['first_name'] . ' ' . $staff_row['last_name']); ?></option>
<?php } ?>
</select>
</div>
<button type="submit" class="btn btn-sm btn-alt-primary">Assign</button>
</form>
<?php } ?>

<form class="mb-4" action="<?php echo $claims_route_prefix; ?>/core/update_claim_status" method="POST">
<input type="hidden" name="submit" value="1">
<input type="hidden" name="claim_id" value="<?php echo htmlspecialchars($claim_row['id']); ?>">
<div class="mb-2">
<label class="form-label">Update Status</label>
<select name="status" required class="form-control form-control-alt">
<option value="1">Assigned</option>
<option value="2">Investigating</option>
<option value="6">Closed</option>
</select>
</div>
<div class="mb-2">
<textarea name="remark" rows="3" class="form-control form-control-alt" placeholder="Optional status remark"></textarea>
</div>
<button type="submit" class="btn btn-sm btn-alt-info">Save Status</button>
</form>

<form class="mb-4" action="<?php echo $claims_route_prefix; ?>/core/claim_decision" method="POST">
<input type="hidden" name="submit" value="1">
<input type="hidden" name="claim_id" value="<?php echo htmlspecialchars($claim_row['id']); ?>">
<div class="mb-2">
<label class="form-label">Decision</label>
<select name="decision" required class="form-control form-control-alt">
<option value="3">Approve</option>
<option value="4">Reject</option>
</select>
</div>
<div class="mb-2">
<textarea name="reason" rows="3" required class="form-control form-control-alt" placeholder="Provide the approval or rejection reason"></textarea>
</div>
<button type="submit" class="btn btn-sm btn-alt-success">Save Decision</button>
</form>

<form action="<?php echo $claims_route_prefix; ?>/core/settle_claim" method="POST">
<input type="hidden" name="submit" value="1">
<input type="hidden" name="claim_id" value="<?php echo htmlspecialchars($claim_row['id']); ?>">
<div class="mb-2">
<label class="form-label">Settlement Amount</label>
<input name="settlement_amount" type="number" min="0" step="0.01" required class="form-control form-control-alt" placeholder="0.00">
</div>
<div class="mb-2">
<textarea name="remark" rows="3" class="form-control form-control-alt" placeholder="Settlement remark"></textarea>
</div>
<button type="submit" class="btn btn-sm btn-alt-warning">Record Settlement</button>
</form>
</div>
</div>
<?php } ?>
</div>
</div>
</div>
</div>
<?php require $claims_footer_include; ?>
</main>
</div>
<script src="assets/js/lib/jquery.min.js"></script>
<script src="assets/js/dashmix.app.min-5.4.js"></script>
<script src="assets/loader/waitMe.js"></script>
<script src="assets/js/forms.js"></script>
</body>
</html>
