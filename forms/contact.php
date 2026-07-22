<?php
  // اتصال به دیتابیس MySQL
  $db_host = 'localhost'; // آدرس سرور دیتابیس
  $db_username = 'root'; // نام کاربری دیتابیس
  $db_password = ''; // رمز عبور دیتابیس
  $db_name = 'clinic_db'; // نام دیتابیس شما

  // اتصال به دیتابیس
  $conn = mysqli_connect($db_host, $db_username, $db_password, $db_name);

  if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
  }

  // گرفتن اطلاعات از فرم
  $name = $_POST['name'];
  $email = $_POST['email'];
  $subject = $_POST['subject'];
  $message = $_POST['message'];

  // ذخیره اطلاعات در دیتابیس
  $sql = "INSERT INTO contact_messages (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')";

  if (mysqli_query($conn, $sql)) {
    echo "Message sent successfully!";
  } else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
  }

  // بستن اتصال دیتابیس
  mysqli_close($conn);
?>
