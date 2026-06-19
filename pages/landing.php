<?php
session_start();
require_once('db/config.php');
require_once('const/organization.php');
require_once('const/currency.php');
require_once('const/check_session.php');
if ($res == 1) {
    switch ($level) {
        case '0':
            header('location:admin?page=dashboard');
            break;
        case '1':
            header('location:staff?page=dashboard');
            break;
        default:
            header('location:user?page=dashboard');
    }
    exit;
}

$sample_premium = money(150);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?php echo htmlspecialchars(WBName); ?> - Insurance You Can Trust</title>
<meta name="description" content="<?php echo htmlspecialchars(WBName); ?> - Comprehensive insurance solutions for Ghanaians. Motor, life, health, property and travel cover.">
<link rel="shortcut icon" href="assets/media/favicons/favicon.ico">
<link rel="stylesheet" id="css-main" href="assets/css/dashmix.min-5.4.css">
<?php if (Theme !== '') { print '<link rel="stylesheet" id="css-theme" href="assets/css/themes/' . Theme . '">'; } ?>
<link rel="stylesheet" href="assets/css/custom.css">
</head>
<body class="hollard-landing">
<nav class="hollard-nav-public">
<div class="container">
<div class="d-flex justify-content-between align-items-center">
<a class="navbar-brand d-flex align-items-center gap-2" href="./">
<img src="assets/media/logo/<?php echo WBLogo; ?>" alt="<?php echo htmlspecialchars(WBName); ?>" style="height:40px;object-fit:contain;">
<span><?php echo htmlspecialchars(WBName); ?></span>
</a>
<div class="d-flex gap-2">
<a href="?page=login" class="btn btn-sm hollard-cta-outline">Sign In</a>
<a href="?page=onboard" class="btn btn-sm hollard-cta-primary">Get Covered</a>
</div>
</div>
</div>
</nav>

<section class="hollard-hero">
<div class="container position-relative">
<div class="row align-items-center">
<div class="col-lg-7">
<h1 class="mb-4">Protect What Matters Most with <?php echo htmlspecialchars(WBName); ?></h1>
<p class="lead mb-4">Ghana's trusted insurance partner. From motor and life cover to health and property protection — we keep you, your family, and your assets secure across the nation.</p>
<div class="d-flex flex-wrap gap-3">
<a href="?page=onboard" class="btn btn-lg hollard-cta-primary">Start Your Policy</a>
<a href="?page=login" class="btn btn-lg hollard-cta-outline">Client Portal</a>
</div>
<p class="mt-4 mb-0 opacity-75 fs-sm"><i class="fa fa-shield-alt me-1"></i> Licensed by the National Insurance Commission (NIC), Ghana</p>
</div>
<div class="col-lg-5 d-none d-lg-block text-center mt-5 mt-lg-0">
<div class="p-4 rounded" style="background:rgba(255,255,255,0.08);backdrop-filter:blur(8px);">
<i class="fa fa-umbrella fa-5x mb-3" style="color:var(--hollard-gold);"></i>
<p class="fs-5 mb-1">Cover from as low as</p>
<p class="display-6 fw-bold mb-0" style="color:var(--hollard-gold-light);"><?php echo $sample_premium; ?>/month</p>
<p class="fs-sm opacity-75 mt-2">*Sample premium. Actual rates vary by product.</p>
</div>
</div>
</div>
</div>
</section>

<section class="py-5">
<div class="container">
<h2 class="hollard-section-title text-center mb-2">Insurance Products for Every Need</h2>
<p class="text-center text-muted mb-5">Comprehensive cover tailored for Ghanaian individuals, families, and businesses</p>
<div class="row g-4">
<div class="col-md-6 col-lg-4">
<div class="hollard-feature-card">
<div class="icon-wrap"><i class="fa fa-car"></i></div>
<h5>Motor Insurance</h5>
<p class="text-muted mb-0">Third-party and comprehensive motor cover. Drive with confidence on Ghana's roads with NIC-compliant policies.</p>
</div>
</div>
<div class="col-md-6 col-lg-4">
<div class="hollard-feature-card">
<div class="icon-wrap"><i class="fa fa-heart"></i></div>
<h5>Life Assurance</h5>
<p class="text-muted mb-0">Secure your family's future with flexible life cover. Sum assured and premium plans built around your needs.</p>
</div>
</div>
<div class="col-md-6 col-lg-4">
<div class="hollard-feature-card">
<div class="icon-wrap"><i class="fa fa-hospital"></i></div>
<h5>Health Insurance</h5>
<p class="text-muted mb-0">Access quality healthcare across Ghana. Individual and family health plans with nationwide provider networks.</p>
</div>
</div>
<div class="col-md-6 col-lg-4">
<div class="hollard-feature-card">
<div class="icon-wrap"><i class="fa fa-home"></i></div>
<h5>Property Insurance</h5>
<p class="text-muted mb-0">Protect your home, business premises, and valuables against fire, theft, and natural perils.</p>
</div>
</div>
<div class="col-md-6 col-lg-4">
<div class="hollard-feature-card">
<div class="icon-wrap"><i class="fa fa-plane"></i></div>
<h5>Travel Insurance</h5>
<p class="text-muted mb-0">Travel locally or abroad with medical emergency and baggage cover. Schengen-compliant options available.</p>
</div>
</div>
<div class="col-md-6 col-lg-4">
<div class="hollard-feature-card">
<div class="icon-wrap"><i class="fa fa-briefcase"></i></div>
<h5>Business Insurance</h5>
<p class="text-muted mb-0">Liability, asset, and employee cover for SMEs and corporates operating in Ghana's growing economy.</p>
</div>
</div>
</div>
</div>
</section>

<section class="hollard-trust-bar">
<div class="container">
<div class="row text-center g-4">
<div class="col-md-3">
<div class="display-5 fw-bold text-primary">25+</div>
<p class="text-muted mb-0">Years of Service</p>
</div>
<div class="col-md-3">
<div class="display-5 fw-bold text-primary">50K+</div>
<p class="text-muted mb-0">Policyholders</p>
</div>
<div class="col-md-3">
<div class="display-5 fw-bold text-primary">24/7</div>
<p class="text-muted mb-0">Claims Support</p>
</div>
<div class="col-md-3">
<div class="display-5 fw-bold text-primary">NIC</div>
<p class="text-muted mb-0">Regulated &amp; Licensed</p>
</div>
</div>
</div>
</section>

<section class="py-5 bg-white">
<div class="container">
<div class="row align-items-center">
<div class="col-lg-6 mb-4 mb-lg-0">
<h2 class="hollard-section-title">Why Choose <?php echo htmlspecialchars(WBName); ?>?</h2>
<ul class="list-unstyled mt-4">
<li class="mb-3 d-flex"><i class="fa fa-check-circle text-success me-3 mt-1"></i><span><strong>Fast policy issuance</strong> — apply online and get cover activated quickly after approval.</span></li>
<li class="mb-3 d-flex"><i class="fa fa-check-circle text-success me-3 mt-1"></i><span><strong>Transparent pricing</strong> — clear premiums in <?php echo currency_label(); ?> with no hidden fees.</span></li>
<li class="mb-3 d-flex"><i class="fa fa-check-circle text-success me-3 mt-1"></i><span><strong>Dedicated support</strong> — raise tickets and track your policy applications in real time.</span></li>
<li class="mb-3 d-flex"><i class="fa fa-check-circle text-success me-3 mt-1"></i><span><strong>Ghana-first</strong> — products and processes aligned with NIC regulations and local needs.</span></li>
</ul>
</div>
<div class="col-lg-6">
<div class="block block-rounded p-4" style="background:var(--hollard-surface);">
<h4 class="mb-3">Ready to get started?</h4>
<p class="text-muted">Create your account in minutes and explore our insurance products. Our team is here to guide you every step of the way.</p>
<a href="?page=onboard" class="btn btn-primary btn-lg w-100 mb-2">Create Free Account</a>
<a href="?page=login" class="btn btn-alt-primary w-100">I already have an account</a>
</div>
</div>
</div>
</div>
</section>

<footer class="hollard-footer m-0 rounded-0">
<div class="container">
<div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
<div>
<strong><?php echo htmlspecialchars(WBName); ?></strong>
<?php if (WBPhone) { ?><span class="d-block d-md-inline ms-md-3"><i class="fa fa-phone me-1"></i><?php echo htmlspecialchars(WBPhone); ?></span><?php } ?>
<?php if (WBEmail) { ?><span class="d-block d-md-inline ms-md-3"><i class="fa fa-envelope me-1"></i><?php echo htmlspecialchars(WBEmail); ?></span><?php } ?>
</div>
<div class="text-center text-md-end opacity-75">
&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars(WBName); ?>. Licensed by NIC Ghana.
</div>
</div>
</div>
</footer>

<script src="assets/js/lib/jquery.min.js"></script>
<script src="assets/js/dashmix.app.min-5.4.js"></script>
</body>
</html>
