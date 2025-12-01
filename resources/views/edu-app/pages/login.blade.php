<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - منصة التعلم الإلكتروني</title>

    <!-- Bootstrap 5 RTL CSS -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet"> -->
    <link rel="stylesheet" href="{{ asset('edu') }}/bootstrap-5.3.8-dist/css/bootstrap.min.css">

    <!-- Google Fonts - Cairo -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('edu') }}/CSS/style.css">
</head>
<body class="login-page">

    <!-- شريط التنقل المبسط -->
    <nav class="navbar navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.html">
                <i data-lucide="graduation-cap" class="brand-icon"></i>
                <span class="brand-text">منصة التعلم</span>
            </a>
            <a href="index.html" class="btn btn-sm btn-outline-primary">
                <i data-lucide="arrow-right" class="icon-xs"></i>
                العودة للرئيسية
            </a>
        </div>
    </nav>

    <!-- صفحة تسجيل الدخول -->

    <form class="row g-3" action="{{ route('student.login.check') }}"  method="post">

        @csrf
  <div class="col-md-12">
    <label for="validationDefaultUsername" class="form-label">Email</label>
    <div class="input-group">
      <input type="text" name="email" class="form-control" id="validationDefaultUsername"  aria-describedby="inputGroupPrepend2" >
    </div>



      <div class="col-md-12">
    <label for="validationDefault01" class="form-label"> Password</label>
    <input type="text" name="password" class="form-control" id="validationDefault01"  >
  </div>











  <div class="col-12 mt-3">
    <button class="btn btn-dark" type="submit">Add User</button>
  </div>
</form>




<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Lucide Icons -->
<script src="https://unpkg.com/lucide@latest"></script>

<!-- Custom JS -->
<script src="{{ asset('edu') }}/JS/main.js"></script>
</body>
</html>

