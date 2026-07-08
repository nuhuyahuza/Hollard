<?php
require_once __DIR__ . '/../claims.php';

if (!isset($_GET['id'])) {
    header('location:' . claim_dashboard_page($level));
    exit;
}

$claim_id = $_GET['id'];
$claim_row = null;
$message_rows = [];

try {
    $conn = new PDO('mysql:host=' . DBHost . ';dbname=' . DBName . ';charset=' . DBCharset . ';collation=' . DBCollation . ';prefix=' . DBPrefix . '', DBUser, DBPass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $claim_sql = "SELECT c.*, member.first_name AS member_first_name, member.last_name AS member_last_name
        FROM tbl_claims c
        LEFT JOIN tbl_users member ON c.member_id = member.id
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

    $message_sql = "SELECT m.*, sender.first_name, sender.last_name
        FROM tbl_claim_messages m
        LEFT JOIN tbl_users sender ON m.sender_id = sender.id
        WHERE m.claim_id = ?";
    $message_params = [$claim_id];

    if ((int) $level === 2) {
        $message_sql .= " AND m.visibility = 'customer'";
    }

    $message_sql .= " ORDER BY m.id ASC";
    $stmt = $conn->prepare($message_sql);
    $stmt->execute($message_params);
    $message_rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    claim_mark_notifications_read($conn, $claim_id, $account_id);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

$claims_route_prefix = claim_role_prefix($level);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?php echo WBName; ?> - Claim Messages</title>
<meta name="description" content="Ghana Insurance Management System">
<meta name="author" content="Bwire Mashauri">
<base href="../">
<link rel="shortcut icon" href="assets/media/favicons/favicon.ico">
<link rel="stylesheet" id="css-main" href="assets/css/dashmix.min-5.4.css">
<link type="text/css" rel="stylesheet" href="assets/loader/waitMe.css">
<?php if (Theme !== "") { print '<link rel="stylesheet" id="css-theme" href="assets/css/themes/' . Theme . '">'; } ?>
</head>
<body>
<div id="page-container">
<main id="main-container">
<div class="block hero flex-column mb-0 bg-body-dark">
<div class="block-header w-100 bg-body-dark d-flex justify-content-between" style="min-height: 68px;">
<h3 class="block-title text-white">Claim <?php echo htmlspecialchars(claim_reference($claim_row)); ?> Messages</h3>
<a class="btn btn-sm btn-alt-secondary" href="<?php echo $claims_route_prefix; ?>?page=claim-detail&id=<?php echo urlencode((string) $claim_row['id']); ?>">Back</a>
</div>
<div class="block-content block-content-full text-break overflow-y-auto w-100 flex-grow-1 px-lg-8 px-xlg-10 bg-body" style="min-height: 420px;">
<?php foreach ($message_rows as $message_row) { ?>
<div class="mb-3 <?php echo (int) $message_row['sender_id'] === (int) $account_id ? 'text-end' : ''; ?>">
<div class="small text-muted mb-1">
<?php echo htmlspecialchars(trim(($message_row['first_name'] ?? '') . ' ' . ($message_row['last_name'] ?? '')) ?: 'Unknown'); ?>
<?php if (can_manage_claims($level)) { ?> | <?php echo htmlspecialchars(ucfirst($message_row['visibility'])); ?><?php } ?>
 | <?php echo htmlspecialchars($message_row['created_at']); ?>
</div>
<div class="d-inline-block rounded px-3 py-2 <?php echo (int) $message_row['sender_id'] === (int) $account_id ? 'bg-primary text-white' : 'bg-body-light'; ?>" style="max-width:75%;">
<?php echo nl2br(htmlspecialchars($message_row['message'])); ?>
</div>
</div>
<?php } ?>
</div>
<div class="block-content p-3 w-100 d-flex align-items-center bg-body-dark">
<form class="w-100" action="<?php echo $claims_route_prefix; ?>/core/add_claim_message" method="POST" autocomplete="off">
<div class="input-group">
<input type="hidden" name="submit" value="1">
<input type="hidden" name="claim_id" value="<?php echo htmlspecialchars($claim_row['id']); ?>">
<input type="text" name="message" required class="form-control form-control-alt border-0 bg-transparent" placeholder="Type a message..">
<?php if (can_manage_claims($level)) { ?>
<select name="visibility" class="form-control form-control-alt border-0 bg-transparent" style="max-width: 180px;">
<option value="customer">Customer Visible</option>
<option value="internal">Internal Only</option>
</select>
<?php } ?>
<button type="submit" class="btn btn-link text-white">
<i class="fab fa-telegram-plane opacity-50"></i>
<span class="d-none d-sm-inline ms-1">Send</span>
</button>
</div>
</form>
</div>
</div>
</main>
</div>
<script src="assets/js/dashmix.app.min-5.4.js"></script>
<script src="assets/js/lib/jquery.min.js"></script>
<script src="assets/loader/waitMe.js"></script>
<script src="assets/js/forms.js"></script>
</body>
</html>
