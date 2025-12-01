<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة التعلم الإلكتروني - الصفحة الرئيسية</title>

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
<body>

    <!-- شريط التنقل الرئيسي -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.html">
                <i data-lucide="graduation-cap" class="brand-icon"></i>
                <span class="brand-text">منصة التعلم</span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#navbarOffcanvas">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.html">الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="lessons.html">الدورات</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('edu.inst') }}">المحاضرين</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link " href="subscriptions.html">الاشتراكات</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route("edu.contact") }}">اتصل بنا</a>
                    </li>
                </ul>
                <div class="d-flex gap-2">
                    @if (! Auth::guard("edu")->check())
                    <a href="{{ route('student.login.form') }}" class="btn btn-outline-primary">تسجيل الدخول</a>
                    @else
                    <a href="{{ route('student.logout') }}" class="btn btn-outline-danger">تسجيل الخروج</a>

                    @endif
                    <a href="#" class="btn btn-primary">ابدأ الآن</a>
                </div>
            </div>
        </div>
    </nav>
