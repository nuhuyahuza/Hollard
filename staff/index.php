<?php
session_start();
require_once('../db/config.php');
require_once('../const/organization.php');
require_once('../const/check_session.php');
require_once('../const/modules.php');
if ($res == 1 && $level == 1) {
require_once('../const/staff_dashboard.php');
if (isset($_GET['page'])) {
$page = preg_replace('/[^a-zA-Z0-9_\-]/', '', $_GET['page']);
if (!page_allowed($page, $level)) {
header('location:?page=dashboard');
exit;
}
if (!file_exists('pages/' . $page . '.php')) {
header('location:?page=dashboard');
exit;
}
require_once('pages/' . $page . '.php');
}else{
header("location:../");
}
}else{
header("location:../");
}
?>
