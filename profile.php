<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// دریافت آخرین مراجعه
$stmt = $pdo->prepare("SELECT * FROM visits WHERE user_id = ? ORDER BY visit_date DESC LIMIT 1");
$stmt->execute([$user_id]);
$last_visit = $stmt->fetch();

$discount = $last_visit ? $last_visit['discount_level'] * 5 : 0; // 5% برای هر مراجعه
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Tandis</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <link href="assets/css/main.css" rel="stylesheet">
</head>

<body class="index-page">

  <header id="header" class="header sticky-top">

    <div class="topbar d-flex align-items-center">
      <div class="container d-flex justify-content-center justify-content-md-between">
        <div class="contact-info d-flex align-items-center">
          <i class="bi bi-envelope d-flex align-items-center"><a href="mailto:contact@example.com">tandis@gmail.com</a></i>
          <i class="bi bi-phone d-flex align-items-center ms-4"><span>+989123456789</span></i>
        </div>
        <div class="social-links d-none d-md-flex align-items-center">
          <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
          <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
          <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
        </div>
      </div>
    </div>

    <div class="branding d-flex align-items-center">

      <div class="container position-relative d-flex align-items-center justify-content-between">
        <a href="index.html" class="logo d-flex align-items-center me-auto">
          <h1 class="sitename">Tandis</h1>
        </a>

        <nav id="navmenu" class="navmenu" dir="rtl">
          <ul>
            <li><a href="index.html" class="active">خانه<br></a></li>
            <li><a href="aboutus.html">درباره ما</a></li>
            <li><a href="services.html">سرویس ها</a></li>
            <li><a href="departments.html">دپارتمان ها</a></li>
            <li><a href="doctors.html">پزشکان</a></li>
            <li><a href="contact.html">ارتباط با ما</a></li>
			<li><a href="register.php">ثبت نام در سایت "افراد بدون بیمه"</a></li>
			<li><a href="login.php">ورود به سایت "افراد بدون بیمه"</a></li>
          </ul>
          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        <a class="cta-btn d-none d-sm-block" href="appointment.html">رزرو وقت</a>

      </div>

    </div>

  </header>
<body>
    <h1 style="position:absolute; left:600px; top:260px;">خوش آمدید <?= htmlspecialchars($user['username']) ?></h1>
    
    <?php if ($last_visit): ?>
        <p style="position:absolute; left:680px; top:320px;"> تخفیف فعلی شما:%<?= $discount ?></p>
        <p style="position:absolute; left:600px; top:350px;">.مراجعه بعدی شما:%<?= ($discount < 25) ? ($discount + 5) : 5 ?> تخفیف خواهد داشت</p>
    <?php else: ?>
        <p>این اولین مراجعه شماست. پس از مراجعه، برای مراجعات بعدی تخفیف دریافت خواهید کرد.</p>
    <?php endif; ?>
    
    <a href="logout.php" style="position:absolute; left:735px; top:380px;">خروج</a>
</body>
</html>