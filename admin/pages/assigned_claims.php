<?php
require_once('../const/admin_dashboard.php');
require_once('../../const/claims.php');
$claims_title = 'Assigned Claims';
$claims_filter_statuses = [1, 2];
$claims_nav_pages = ['claims' => 'All', 'pending_claims' => 'Pending', 'assigned_claims' => 'Assigned', 'approved_claims' => 'Approved', 'rejected_claims' => 'Rejected', 'settled_claims' => 'Settled'];
$claims_nav_include = __DIR__ . '/main_nav.php';
$claims_footer_include = dirname(__DIR__, 2) . '/const/footer.php';
require_once('../../const/claims_pages/list_page.php');
