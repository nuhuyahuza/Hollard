<?php
require_once __DIR__ . '/../claims.php';

$claim_policy_rows = [];

try {
    $conn = new PDO('mysql:host=' . DBHost . ';dbname=' . DBName . ';charset=' . DBCharset . ';collation=' . DBCollation . ';prefix=' . DBPrefix . '', DBUser, DBPass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $conn->prepare("SELECT tbl_policy_applications.id, tbl_insuarance_policy.id AS policy_id, tbl_insuarance_policy.name AS policy_name, tbl_policy_applications.sum_assured, tbl_policy_applications.premium
        FROM tbl_policy_applications
        LEFT JOIN tbl_insuarance_policy ON tbl_policy_applications.policy_id = tbl_insuarance_policy.id
        WHERE tbl_policy_applications.member_id = ? AND tbl_policy_applications.status = '1'
        ORDER BY tbl_policy_applications.id DESC");
    $stmt->execute([$account_id]);
    $claim_policy_rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?php echo WBName; ?> - Submit Claim</title>
<meta name="description" content="Ghana Insurance Management System">
<meta name="author" content="Bwire Mashauri">
<base href="../">
<link rel="shortcut icon" href="assets/media/favicons/favicon.ico">
<link rel="stylesheet" id="css-main" href="assets/css/dashmix.min-5.4.css">
<link type="text/css" rel="stylesheet" href="assets/loader/waitMe.css">
<?php if (Theme !== "") { print '<link rel="stylesheet" id="css-theme" href="assets/css/themes/' . Theme . '">'; } ?>
</head>
<body>
<div id="page-container" class="<?php echo Header; ?> <?php echo PageHeader; ?> <?php echo Header; ?> <?php echo MainContent; ?>">
<?php require $claims_nav_include; ?>
<div class="content">
<div class="block block-rounded col-xl-7" style="margin:auto;">
<?php require dirname(__DIR__) . '/check-reply.php'; ?>
</div>
<div class="block block-rounded col-xl-7" style="margin:auto;">
<div class="block-header block-header-default">
<h3 class="block-title">Submit Claim</h3>
</div>
<div class="block-content mb-4">
<form id="app_frm" action="user/core/new_claim" method="POST" enctype="multipart/form-data" autocomplete="off">
<div class="row mb-3">
<label class="col-sm-4 col-form-label">Active Policy</label>
<div class="col-sm-8">
<select name="policy_application_id" required class="form-control form-control-alt">
<option selected disabled value="">Choose</option>
<?php foreach ($claim_policy_rows as $policy_row) { ?>
<option value="<?php echo htmlspecialchars($policy_row['id']); ?>">
<?php echo htmlspecialchars($policy_row['policy_name']); ?> (<?php echo money($policy_row['sum_assured']); ?>)
</option>
<?php } ?>
</select>
</div>
</div>
<div class="row mb-3">
<label class="col-sm-4 col-form-label">Claim Type</label>
<div class="col-sm-8">
<input name="claim_type" required type="text" class="form-control form-control-alt" placeholder="e.g. Accident damage, medical reimbursement">
</div>
</div>
<div class="row mb-3">
<label class="col-sm-4 col-form-label">Incident Date</label>
<div class="col-sm-8">
<input name="incident_date" required type="date" max="<?php echo date('Y-m-d'); ?>" class="form-control form-control-alt">
</div>
</div>
<div class="row mb-3">
<label class="col-sm-4 col-form-label">Amount Claimed</label>
<div class="col-sm-8">
<input name="amount_claimed" required type="number" min="0" step="0.01" class="form-control form-control-alt" placeholder="0.00">
</div>
</div>
<div class="row mb-3">
<label class="col-sm-4 col-form-label">Description</label>
<div class="col-sm-8">
<textarea name="description" rows="6" required class="form-control form-control-alt" placeholder="Describe what happened and the support you need"></textarea>
</div>
</div>
<div class="row mb-3">
<label class="col-sm-4 col-form-label">Evidence Document</label>
<div class="col-sm-8">
<input name="evidence" required type="file" class="form-control form-control-alt" accept=".pdf,.png,.jpg,.jpeg,.doc,.docx">
<small class="text-muted">Accepted: PDF, PNG, JPG, DOC, DOCX. Max 5MB.</small>
</div>
</div>
<input type="hidden" name="submit" value="1">
<div class="row mb-4">
<label class="col-sm-4 col-form-label"></label>
<div class="col-sm-8">
<button id="sub_btn" type="submit" class="btn btn-primary">Submit Claim</button>
</div>
</div>
</form>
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
