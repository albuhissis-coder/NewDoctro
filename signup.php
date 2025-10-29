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
  <link rel="stylesheet" href="css/signup.css">

  <title>إنشاء حساب | eDoc</title>
</head>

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
    
<body>

<?php
session_start();
$_SESSION["user"]="";
$_SESSION["usertype"]="";
date_default_timezone_set('Asia/Kolkata');
$date = date('Y-m-d');
$_SESSION["date"]=$date;

if($_POST){
    $_SESSION["personal"]=array(
        'fname'=>$_POST['fname'],
        'lname'=>$_POST['lname'],
        'address'=>$_POST['address'],
        'nic'=>$_POST['nic'],
        'dob'=>$_POST['dob']
    );
    header("location: create-account.php");
}
?>

<!-- Background -->
<div class="signup-bg d-flex align-items-center justify-content-center vh-100">

  <!-- Sign Up Card -->
  <div class="card signup-card shadow-lg p-4 animate__animated animate__fadeIn">
    <div class="card-body">
      <h2 class="mb-3 fw-bold text-gradient"><i class="fa-solid fa-user-plus me-2"></i> ابدأ الآن</h2>
      <p class="text-muted">أضف بياناتك الشخصية للمتابعة</p>

      <form action="" method="POST" class="mt-3">

        <!-- Name -->
        <div class="row mb-3">
          <div class="col">
            <input type="text" name="fname" class="form-control input-text" placeholder="الاسم الأول" required>
          </div>
          <div class="col">
            <input type="text" name="lname" class="form-control input-text" placeholder="اسم العائلة" required>
          </div>
        </div>

        <!-- Address -->
        <div class="mb-3">
          <input type="text" name="address" class="form-control input-text" placeholder="العنوان" required>
        </div>

        <!-- NIC -->
        <div class="mb-3">
          <input type="text" name="nic" class="form-control input-text" placeholder="رقم الهوية" required>
        </div>

        <!-- Date of Birth -->
        <div class="mb-3">
          <input type="date" name="dob" class="form-control input-text" required>
        </div>

        <!-- Buttons -->
        <div class="d-flex justify-content-between">
          <button type="reset" class="btn btn-secondary w-45"><i class="fa-solid fa-rotate-left me-2"></i>إعادة تعيين</button>
          <button type="submit" class="btn btn-primary w-45"><i class="fa-solid fa-arrow-right-to-bracket me-2"></i>التالي</button>
        </div>

        <!-- Already have account -->
        <p class="mt-3 small text-center">هل لديك حساب بالفعل؟ 
          <a href="login.php" class="fw-bold text-decoration-none">تسجيل الدخول</a>
        </p>

      </form>
    </div>
  </div>
</div>

</body>
</html>
