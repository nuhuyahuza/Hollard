<?php
session_start();
require_once('db/config.php');
require_once('const/organization.php');
require_once('const/check_session.php');
if ($res == 1) {
switch ($level) {
case '0':
header("location:admin?page=dashboard");
break;

case '1':
header("location:staff?page=dashboard");
break;

default:
header("location:user?page=dashboard");
}
}
?>
<!doctype html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1.0">
	<title><?php echo WBName; ?> - Create Account</title>
	<meta name="description" content="Ghana Insurance Management System">
	<meta name="author" content="Bwire Mashauri">
	<link rel="shortcut icon" href="assets/media/favicons/favicon.ico">
	<link rel="stylesheet" id="css-main" href="assets/css/dashmix.min-5.4.css">
	<?php if (Theme !== "") { print '<link rel="stylesheet" id="css-theme" href="assets/css/themes/'.Theme.'">'; } ?>
	<link type="text/css" rel="stylesheet" href="assets/loader/waitMe.css">
	<link rel="stylesheet" href="assets/css/custom.css">
</head>

<body>
	<div id="page-container" class="hollard-auth-split">
		<main id="main-container">
			<div class="hollard-auth-mobile-brand d-lg-none">
				<img src="assets/media/logo/<?php echo WBLogo; ?>" alt="<?php echo htmlspecialchars(WBName); ?>">
				<p><?php echo htmlspecialchars(WBName); ?> &mdash; Ghana Insurance Management System</p>
			</div>
			<div class="row g-0">
				<div class="col-lg-5 d-none d-lg-flex hollard-auth-brand">
					<div class="brand-content">
						<img class="brand-logo" src="assets/media/logo/<?php echo WBLogo; ?>"
							alt="<?php echo htmlspecialchars(WBName); ?>">
						<h1>Create your client account</h1>
						<p class="brand-lead">Join <?php echo htmlspecialchars(WBName); ?> to apply for cover, track
							policies, and manage claims from one secure portal.</p>
						<ul class="hollard-auth-trust-list">
							<li>
								<span class="trust-icon"><i class="fa fa-shield-alt"></i></span>
								<span>Licensed by the National Insurance Commission (NIC), Ghana</span>
							</li>
							<li>
								<span class="trust-icon"><i class="fa fa-lock"></i></span>
								<span>Your data is protected with secure, encrypted access</span>
							</li>
							<li>
								<span class="trust-icon"><i class="fa fa-file-contract"></i></span>
								<span>Apply for motor, life, health, and property insurance online</span>
							</li>
						</ul>
					</div>
				</div>
				<div class="col-lg-7 hollard-auth-form-panel">
					<div class="hollard-auth-card">
						<h2 class="auth-card-title">Create Account</h2>
						<p class="auth-card-subtitle">Fill in your details below to get started.</p>
						<?php require_once('const/check-reply.php'); ?>
						<form id="app_frm" method="POST" autocomplete="off" action="core/new_account.php">

							<p class="hollard-form-section">Personal Details</p>
							<div class="row g-3 mb-1">
								<div class="col-md-6">
									<label class="form-label" for="fname">First Name</label>
									<div class="input-group">
										<input type="text" class="form-control" id="fname" required name="fname"
											placeholder="First name">
										<span class="input-group-text"><i class="fa fa-user"></i></span>
									</div>
								</div>
								<div class="col-md-6">
									<label class="form-label" for="lname">Last Name</label>
									<div class="input-group">
										<input type="text" class="form-control" id="lname" required name="lname"
											placeholder="Last name">
										<span class="input-group-text"><i class="fa fa-user"></i></span>
									</div>
								</div>
							</div>
							<div class="mb-3">
								<label class="form-label" for="gender">Gender</label>
								<div class="input-group">
									<select name="gender" id="gender" required class="form-select">
										<option selected disabled value="">Choose your gender</option>
										<option value="Male">Male</option>
										<option value="Female">Female</option>
									</select>
									<span class="input-group-text"><i class="fa fa-venus-mars"></i></span>
								</div>
							</div>

							<p class="hollard-form-section">Contact Information</p>
							<div class="mb-3">
								<label class="form-label" for="phone">Mobile Number</label>
								<div class="input-group">
									<input type="tel" class="form-control" id="phone" required name="phone"
										placeholder="e.g. 024 000 0000">
									<span class="input-group-text"><i class="fa fa-phone"></i></span>
								</div>
							</div>
							<div class="mb-3">
								<label class="form-label" for="city">City</label>
								<div class="input-group">
									<input type="text" class="form-control" id="city" required name="city"
										placeholder="Your city">
									<span class="input-group-text"><i class="fa fa-map-marker-alt"></i></span>
								</div>
							</div>
							<div class="mb-3">
								<label class="form-label" for="street">Street Address</label>
								<div class="input-group">
									<input type="text" class="form-control" id="street" required name="street"
										placeholder="Street or area">
									<span class="input-group-text"><i class="fa fa-road"></i></span>
								</div>
							</div>

							<p class="hollard-form-section">Account Security</p>
							<div class="mb-3">
								<label class="form-label" for="email">Email Address</label>
								<div class="input-group">
									<input type="email" class="form-control" id="email" required name="email"
										placeholder="you@example.com">
									<span class="input-group-text"><i class="fa fa-envelope"></i></span>
								</div>
							</div>
							<div class="mb-3">
								<label class="form-label" for="pass1">Password</label>
								<div class="input-group has-validation">
									<input id="pass1" type="password" class="form-control" required name="password"
										placeholder="Create a password" minlength="8" aria-describedby="passHint">
									<span class="input-group-text"><i class="fa fa-lock"></i></span>
									<div id="pass1Error" class="invalid-feedback">Password must be at least 8
										characters.</div>
								</div>
								<div id="passHint" class="form-text">Minimum 8 characters</div>
							</div>
							<div class="mb-4">
								<label class="form-label" for="pass2">Confirm Password</label>
								<div class="input-group has-validation">
									<input id="pass2" type="password" class="form-control" required
										placeholder="Repeat your password">
									<span class="input-group-text"><i class="fa fa-lock"></i></span>
									<div id="pass2Error" class="invalid-feedback">Passwords do not match.</div>
								</div>
							</div>

							<input type="hidden" name="submit" value="1">
							<button id="sub_btn" type="submit" class="btn btn-primary btn-create-account">
								<i class="fa fa-fw fa-user-plus opacity-75 me-1"></i> Create Account
							</button>

							<div class="hollard-auth-footer-links">
								<p class="mb-1">Already have an account? <a href="?page=login">Sign in</a></p>
								<p class="mb-0"><a href="./"><i class="fa fa-home opacity-50 me-1"></i> Back to Home</a>
								</p>
							</div>
						</form>
					</div>
				</div>
			</div>
		</main>
	</div>
	<script src="assets/js/dashmix.app.min-5.4.js"></script>
	<script src="assets/js/lib/jquery.min.js"></script>
	<script src="assets/loader/waitMe.js"></script>
	<script src="assets/js/forms.js"></script>
	<script src="assets/js/cstm.js"></script>
	<script>
	var signupSubBtnHtml = document.getElementById('sub_btn').innerHTML;

	function validateSignupForm() {
		var pass1 = document.getElementById('pass1');
		var pass2 = document.getElementById('pass2');
		var valid = true;

		pass1.classList.remove('is-invalid');
		pass2.classList.remove('is-invalid');

		if (!pass1.value || pass1.value.length < 8) {
			pass1.classList.add('is-invalid');
			valid = false;
		}

		if (!pass2.value || pass1.value !== pass2.value) {
			pass2.classList.add('is-invalid');
			valid = false;
		}

		return valid;
	}

	document.getElementById('app_frm').addEventListener('submit', function(e) {
		if (!validateSignupForm()) {
			e.preventDefault();
			e.stopImmediatePropagation();
			$('#app_frm').waitMe('hide');
			document.getElementById('sub_btn').innerHTML = signupSubBtnHtml;
			return false;
		}
	}, true);
	</script>
</body>

</html>