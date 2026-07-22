<?php
session_start();
require 'config.php';

if (!isset($_SESSION['admin']) || !$_SESSION['admin']) {
    header("Location: login.php");
    exit();
}

// دریافت لیست کاربران
$users = $pdo->query("SELECT * FROM users")->fetchAll();

// دریافت لیست مراجعات
$visits = $pdo->query("
    SELECT v.*, u.username 
    FROM visits v 
    JOIN users u ON v.user_id = u.id 
    ORDER BY v.visit_date DESC
")->fetchAll();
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
    <div style="max-width: 900px; margin: 30px auto;">

    <h1 style="text-align: center; margin-bottom: 30px;">پنل مدیریت</h1>
    
    <h2 style="text-align: center; margin-bottom: 20px;">کاربران</h2>
    <table dir="rtl" style="width: 100%; border-collapse: collapse; margin-bottom: 40px; border: 1px solid #ccc;">
        <tr>
            <th style="border: 1px solid #ccc; padding: 10px; background-color: #f8f8f8; text-align: center;">ID</th>
            <th style="border: 1px solid #ccc; padding: 10px; background-color: #f8f8f8; text-align: center;">نام کاربری</th>
            <th style="border: 1px solid #ccc; padding: 10px; background-color: #f8f8f8; text-align: center;">ایمیل</th>
            <th style="border: 1px solid #ccc; padding: 10px; background-color: #f8f8f8; text-align: center;">تلفن</th>
            <th style="border: 1px solid #ccc; padding: 10px; background-color: #f8f8f8; text-align: center;">بیمه دارد؟</th>
        </tr>
        <?php foreach ($users as $user): ?>
        <tr>
            <td style="border: 1px solid #ccc; padding: 10px; text-align: center;"><?= $user['id'] ?></td>
            <td style="border: 1px solid #ccc; padding: 10px; text-align: center;"><?= htmlspecialchars($user['username']) ?></td>
            <td style="border: 1px solid #ccc; padding: 10px; text-align: center;"><?= htmlspecialchars($user['email']) ?></td>
            <td style="border: 1px solid #ccc; padding: 10px; text-align: center;"><?= htmlspecialchars($user['phone']) ?></td>
            <td style="border: 1px solid #ccc; padding: 10px; text-align: center;"><?= $user['has_insurance'] ? 'بله' : 'خیر' ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    
    <h2 style="text-align: center; margin-bottom: 20px;">مراجعات</h2>
    <table dir="rtl" style="width: 100%; border-collapse: collapse; margin-bottom: 40px; border: 1px solid #ccc;">
        <tr>
            <th style="border: 1px solid #ccc; padding: 10px; background-color: #f8f8f8; text-align: center;">ID</th>
            <th style="border: 1px solid #ccc; padding: 10px; background-color: #f8f8f8; text-align: center;">کاربر</th>
            <th style="border: 1px solid #ccc; padding: 10px; background-color: #f8f8f8; text-align: center;">تاریخ مراجعه</th>
            <th style="border: 1px solid #ccc; padding: 10px; background-color: #f8f8f8; text-align: center;">سطح تخفیف</th>
        </tr>
        <?php foreach ($visits as $visit): ?>
        <tr>
            <td style="border: 1px solid #ccc; padding: 10px; text-align: center;"><?= $visit['id'] ?></td>
            <td style="border: 1px solid #ccc; padding: 10px; text-align: center;"><?= htmlspecialchars($visit['username']) ?></td>
            <td style="border: 1px solid #ccc; padding: 10px; text-align: center;"><?= $visit['visit_date'] ?></td>
            <td style="border: 1px solid #ccc; padding: 10px; text-align: center;"><?= $visit['discount_level'] * 5 ?>%</td>
        </tr>
        <?php endforeach; ?>
    </table>
    
    <a href="logout.php" style="display: block; width: 100%; text-align: center; margin-bottom: 30px;">خروج</a>
  </div>

</body>
</html>