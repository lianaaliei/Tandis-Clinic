<?php
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['admin'] = $user['admin'];

        if ($user['admin']) { 
            header("Location: admin.php");
            exit();
        } else {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM visits WHERE user_id = ?");
            $stmt->execute([$user['id']]);
            $visit_count = $stmt->fetchColumn();

            $discount_level = ($visit_count % 5) + 1;

            $stmt = $pdo->prepare("INSERT INTO visits (user_id, discount_level) VALUES (?, ?)");
            $stmt->execute([$user['id'], $discount_level]);

            header("Location: profile.php");
            exit();
        }
    } else {
        $error = "نام کاربری یا رمز عبور اشتباه است";
    }
}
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
    <?php if (isset($error)) echo "<p>$error</p>"; ?>
	<h3 style="position:absolute; left:625px; top:260px;">ورود به حساب کاربری</h3>
    <form style="display:flex; flex-direction:column; position:absolute; left:550px; top:300px;" method="post">
        <input style="width:400px; height: 50px; margin:5px; border:none; border-radius: 50px; text-align:center; background-color: #9AC7FF;" type="text" name="username" placeholder="نام کاربری" required>
        <input style="width:400px; height: 50px; margin:5px; border:none; border-radius: 50px; text-align:center; background-color: #9AC7FF;" type="password" name="password" placeholder="رمز عبور" required>
        <button style="width:400px; height: 50px; margin:5px; border:none; border-radius: 50px; background-color: #9AC7FF;" type="submit">ورود</button>
    </form>
    <p style="position:absolute; left:665px; top:480px;">حساب ندارید؟ <a href="register.php">ثبت‌نام کنید</a></p>
</body>
</html>