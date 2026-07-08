<?php
session_start();
require_once('../../db/config.php');
require_once('../../const/check_session.php');
require_once('../../const/organization.php');

if ($res == 1 && $level == 0) {
if (isset($_POST['id'])) {
$tit = $_POST['tit'];
$id = $_POST['id'];
$author = $_POST['auth'];
$src = $_POST['src'];
$active_date = date('Y-m-d');
$reason = trim($_POST['reason']);

if ($reason === '') {
$_SESSION['reply'] = array (array("danger",'Rejection reason is required'));
header("location:../?page=$src");
exit;
}

$not = 'Your application for '.$tit.' policy has been denied. Reason: '.$reason;

try {
$conn = new PDO('mysql:host='.DBHost.';dbname='.DBName.';charset='.DBCharset.';collation='.DBCollation.';prefix='.DBPrefix.'', DBUser, DBPass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $conn->prepare("UPDATE tbl_policy_applications SET status = '2', rejection_reason = ?, rejected_by = ?, rejected_at = ? WHERE id = ?");
$stmt->execute([$reason, $account_id, $active_date, $id]);

$stmt = $conn->prepare("INSERT INTO tbl_notifications (user, notification) VALUES (?,?)");
$stmt->execute([$author, $not]);

$_SESSION['reply'] = array (array("success",'Policy holder denied successfully'));
header("location:../?page=$src");
exit;

}catch(PDOException $e)
{
echo "Connection failed: " . $e->getMessage();
}

}else{
header("location:../../");
exit;
}
}else{
header("location:../../");
exit;
}
?>
