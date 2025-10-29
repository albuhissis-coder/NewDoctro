<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- Animations -->
    <link rel="stylesheet" href="css/animations.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/logins.css">

    <title>تسجيل الدخول | eDoc</title>

    <style>
            body {
      font-family: "Poppins", sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      margin: 0;
      overflow-x: hidden;
      background: linear-gradient(-45deg, #4facfe, #00f2fe, #43e97b, #38f9d7);
      background-size: 400% 400%;
      animation: gradientBG 15s ease infinite;
      color: #fff;
    }

    @keyframes gradientBG {
      0% {background-position: 0% 50%;}
      50% {background-position: 100% 50%;}
      100% {background-position: 0% 50%;}
    }

    </style>
</head>
<body>

<?php
session_start();
$_SESSION["user"]="";
$_SESSION["usertype"]="";
date_default_timezone_set('Asia/Kolkata');
$date = date('Y-m-d');
$_SESSION["date"]=$date;

include("connection.php");

if($_POST){
    $email=$_POST['useremail'];
    $password=$_POST['userpassword'];
    $error='<label class="text-danger small"></label>';

    $result= $database->query("select * from webuser where email='$email'");
    if($result->num_rows==1){
        $utype=$result->fetch_assoc()['usertype'];
        if ($utype=='p'){
            $checker = $database->query("select * from patient where pemail='$email' and ppassword='$password'");
            if ($checker->num_rows==1){
                $_SESSION['user']=$email;
                $_SESSION['usertype']='p';
                header('location: patient/index.php');
            }else{$error='<label class="text-danger small">بيانات الدخول خاطئة</label>';}
        }elseif($utype=='a'){
            $checker = $database->query("select * from admin where aemail='$email' and apassword='$password'");
            if ($checker->num_rows==1){
                $_SESSION['user']=$email;
                $_SESSION['usertype']='a';
                header('location: admin/index.php');
            }else{$error='<label class="text-danger small">بيانات الدخول خاطئة</label>';}
        }elseif($utype=='d'){
            $checker = $database->query("select * from doctor where docemail='$email' and docpassword='$password'");
            if ($checker->num_rows==1){
                $_SESSION['user']=$email;
                $_SESSION['usertype']='d';
                header('location: doctor/index.php');
            }else{$error='<label class="text-danger small">بيانات الدخول خاطئة</label>';}
        }
    }else{
        $error='<label class="text-danger small">لا يوجد حساب مرتبط بهذا البريد الإلكتروني</label>';
    }
}else{
    $error='<label class="text-muted small">&nbsp;</label>';
}
?>

<!-- Background -->
<div class="login-bg d-flex align-items-center justify-content-center vh-100">

    <!-- Login Card -->
    <div class="card login-card shadow-lg p-4 animate__animated animate__fadeIn">
        <div class="card-body text-center">
            <h2 class="mb-3 fw-bold text-gradient"><i class="fa-solid fa-user-circle me-2"></i> مرحباً بعودتك</h2>
            <p class="text-muted">سجّل الدخول باستخدام بياناتك للمتابعة</p>

            <form action="" method="POST" class="mt-3">

                <!-- Email -->
                <div class="mb-3 text-start">
                    <label for="useremail" class="form-label">البريد الإلكتروني</label>
                    <input type="email" name="useremail" class="form-control" placeholder="أدخل بريدك الإلكتروني" required>
                </div>

                <!-- Password -->
                <div class="mb-3 text-start">
                    <label for="userpassword" class="form-label">كلمة المرور</label>
                    <input type="password" name="userpassword" class="form-control" placeholder="أدخل كلمة المرور" required>
                </div>

                <!-- Error Message -->
                <div class="mb-2">
                    <?php echo $error ?>
                </div>

                <!-- Login Button -->
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fa-solid fa-right-to-bracket me-2"></i> تسجيل الدخول
                </button>
            </form>

            <p class="mt-3 small">ليس لديك حساب؟ 
                <a href="signup.php" class="fw-bold text-decoration-none">إنشاء حساب</a>
            </p>
        </div>
    </div>
</div>

</body>
</html>
