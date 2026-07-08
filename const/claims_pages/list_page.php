<?php
require_once __DIR__ . '/../claims.php';

$claims_filter_statuses = $claims_filter_statuses ?? [];
$claims_title = $claims_title ?? 'Claims';
$claims_route_prefix = claim_role_prefix($level);
$claims_nav_pages = $claims_nav_pages ?? ['claims' => 'All'];
$claims_params = [];
$claims_where = [];

if ((int) $level === 2) {
    $claims_where[] = 'c.member_id = ?';
    $claims_params[] = $account_id;
}

if (!empty($claims_filter_statuses)) {
    $placeholders = implode(',', array_fill(0, count($claims_filter_statuses), '?'));
    $claims_where[] = 'c.status IN (' . $placeholders . ')';
    foreach ($claims_filter_statuses as $status_filter) {
        $claims_params[] = $status_filter;
    }
}

$claims_sql = "SELECT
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
LEFT JOIN tbl_users assignee ON c.assigned_to = assignee.id";

if (!empty($claims_where)) {
    $claims_sql .= ' WHERE ' . implode(' AND ', $claims_where);
}

$claims_sql .= ' ORDER BY c.id DESC';
$claims_rows = [];

try {
    $conn = new PDO('mysql:host=' . DBHost . ';dbname=' . DBName . ';charset=' . DBCharset . ';collation=' . DBCollation . ';prefix=' . DBPrefix . '', DBUser, DBPass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $conn->prepare($claims_sql);
    $stmt->execute($claims_params);
    $claims_rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?php echo WBName; ?> - <?php echo htmlspecialchars($claims_title); ?></title>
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
<h3 class="block-title"><?php echo htmlspecialchars($claims_title); ?></h3>
<div class="d-flex flex-wrap gap-1">
<?php foreach ($claims_nav_pages as $page_key => $page_label) { ?>
<a class="btn btn-sm btn-alt-secondary" href="<?php echo $claims_route_prefix; ?>?page=<?php echo htmlspecialchars($page_key); ?>"><?php echo htmlspecialchars($page_label); ?></a>
<?php } ?>
<?php if ((int) $level === 2) { ?>
<a class="btn btn-sm btn-primary" href="user?page=submit_claim">Submit Claim</a>
<?php } ?>
</div>
</div>
<div class="block-content block-content-full">
<table class="table table-bordered table-vcenter js-dataTable-buttons">
<thead>
<tr>
<th>Claim Ref</th>
<th>Customer</th>
<th>Policy</th>
<th>Claim Type</th>
<th>Amount</th>
<th>Incident Date</th>
<th>Assigned To</th>
<th>Status</th>
<th>Settlement</th>
<th></th>
</tr>
</thead>
<tbody>
<?php foreach ($claims_rows as $claim_row) { ?>
<tr>
<td><?php echo htmlspecialchars(claim_reference($claim_row)); ?></td>
<td><?php echo htmlspecialchars(trim(($claim_row['member_first_name'] ?? '') . ' ' . ($claim_row['member_last_name'] ?? '')) ?: 'N/A'); ?></td>
<td><?php echo htmlspecialchars($claim_row['policy_name'] ?? 'N/A'); ?></td>
<td><?php echo htmlspecialchars($claim_row['claim_type']); ?></td>
<td align="right"><?php echo money($claim_row['amount_claimed']); ?></td>
<td><?php echo htmlspecialchars($claim_row['incident_date']); ?></td>
<td><?php echo htmlspecialchars(trim(($claim_row['assignee_first_name'] ?? '') . ' ' . ($claim_row['assignee_last_name'] ?? '')) ?: 'Unassigned'); ?></td>
<td align="center"><?php echo claim_status_badge($claim_row['status']); ?></td>
<td><?php echo htmlspecialchars(claim_settlement_label($claim_row['settlement_status'])); ?></td>
<td class="text-center">
<a class="btn btn-sm btn-alt-primary" href="<?php echo $claims_route_prefix; ?>?page=claim-detail&id=<?php echo urlencode((string) $claim_row['id']); ?>">View</a>
</td>
</tr>
<?php } ?>
</tbody>
</table>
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
<script src="assets/js/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="assets/js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js"></script>
<script src="assets/js/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="assets/js/plugins/datatables-responsive-bs5/js/responsive.bootstrap5.min.js"></script>
<script src="assets/js/plugins/datatables-buttons/dataTables.buttons.min.js"></script>
<script src="assets/js/plugins/datatables-buttons-bs5/js/buttons.bootstrap5.min.js"></script>
<script src="assets/js/plugins/datatables-buttons-jszip/jszip.min.js"></script>
<script src="assets/js/plugins/datatables-buttons-pdfmake/pdfmake.min.js"></script>
<script src="assets/js/plugins/datatables-buttons-pdfmake/vfs_fonts.js"></script>
<script src="assets/js/plugins/datatables-buttons/buttons.print.min.js"></script>
<script src="assets/js/plugins/datatables-buttons/buttons.html5.min.js"></script>
<script src="assets/js/pages/be_tables_datatables.min.js"></script>
</body>
</html>
