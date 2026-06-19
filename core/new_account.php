<?php
session_start();
require_once('../db/config.php');
require_once('../const/uniques.php');

if (isset($_POST['submit'])) {
$id = get_rand_numbers(6);
$fname = trim($_POST['fname']);
$lname = trim($_POST['lname']);
$gender = $_POST['gender'];
$phone = trim($_POST['phone']);
$city = trim($_POST['city']);
$street = trim($_POST['street']);
$email = trim($_POST['email']);
$pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
$_SESSION['reply'] = array(array("danger", "Please enter a valid email address"));
header("location:../?page=onboard");
exit;
}

try {
$conn = new PDO('mysql:host='.DBHost.';dbname='.DBName.';charset='.DBCharset.';collation='.DBCollation.';prefix='.DBPrefix.'', DBUser, DBPass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $conn->prepare("SELECT * FROM tbl_users WHERE email = ?");
$stmt->execute([$email]);
$result = $stmt->fetchAll();

if (count($result) > 0) {
$_SESSION['reply'] = array(array("danger", "Email address is already in use"));
header("location:../?page=onboard");
exit;
}

$stmt = $conn->prepare("INSERT INTO tbl_users (id, first_name, last_name, gender, phone, city, street, email, login, level, status) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
$stmt->execute([$id, $fname, $lname, $gender, $phone, $city, $street, $email, $pass, '2', '1']);
$_SESSION['reply'] = array(array("success", "Account created successfully. You can now sign in."));
header("location:../?page=login");
exit;

}catch(PDOException $e)
{
$_SESSION['reply'] = array(array("danger", "Could not create account. Please try again."));
header("location:../?page=onboard");
exit;
}

}else{
header("location:../");
exit;
}
?>
