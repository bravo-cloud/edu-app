@include('edu-app.layout.navbar')

 <div class="offcanvas offcanvas-end" tabindex="-1" id="navbarOffcanvas">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title fw-bold">
                <i data-lucide="graduation-cap" class="brand-icon"></i>
                منصة التعلم
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <ul class="navbar-nav mb-4">
                <li class="nav-item mb-2">
                    <a class="nav-link" href="index.html">الرئيسية</a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link" href="lessons.html">الدورات</a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link active" href="instructor.html">المحاضرين</a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link" href="contact.html">اتصل بنا</a>
                </li>
            </ul>
            <div class="d-flex flex-column gap-2">
                <a href="login.html" class="btn btn-outline-primary">تسجيل الدخول</a>
                <a href="signup.html" class="btn btn-primary">ابدأ الآن</a>
            </div>
        </div>
    </div>

    <!-- قسم العنوان -->
    <section class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="page-title">تعرف على المحاضرين المميزين</h1>
                    <p class="page-description">
                        نخبة من المحاضرين الخبراء في مجالاتهم، مستعدون لمساعدتك في رحلة التعلم
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- قسم المحاضرين -->
    <section class="instructors-section">
        <div class="container">
            <div class="row g-4">


                <!-- بطاقة المحاضر 1 -->


                @foreach ($inst as $inst )
                <div class="col-lg-3 col-md-6">
                    <div class="instructor-card">
                        <div class="instructor-image">

                              <img class="w-50 rounded-circle"  src="{{ asset('storage/images/teachers/'.$inst->img) }}" alt="">

                            <span class="instructor-badge">خبير</span>
                        </div>
                        <div class="instructor-content">
                            <h3 class="instructor-name">{{ $inst->name }}</h3>
                            <p class="instructor-title">
                                {{ $inst['sub']['name']}}
                            </p>
                            <p class="instructor-bio">
                                {{ $inst->bio }}
                            </p>
                            <div class="instructor-stats">
                                <div class="stat">
                                    <i data-lucide="users" class="icon-xs"></i>
                                    <span>5,240 طالب</span>
                                </div>
                                <div class="stat">
                                    <i data-lucide="book-open" class="icon-xs"></i>
                                    <span>12 دورة</span>
                                </div>
                                <div class="stat">
                                    <i data-lucide="star" class="icon-xs"></i>
                                    <span>4.9</span>
                                </div>
                            </div>
                            <a href="instructor-details.html" class="btn btn-outline-primary w-100">
                                عرض الملف الشخصي
                                <i data-lucide="arrow-left" class="icon-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach


            </div>
        </div>
    </section>

    <!-- قسم كن محاضراً -->
    <section class="become-instructor-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="become-instructor-content">
                        <h2 class="section-title">انضم إلى فريق المحاضرين</h2>
                        <p class="section-description">
                            شارك معرفتك وخبرتك مع آلاف الطلاب حول العالم. كن جزءاً من مجتمعنا التعليمي المتميز وساعد الآخرين على تحقيق أهدافهم.
                        </p>
                        <ul class="benefits-list">
                            <li>
                                <i data-lucide="check-circle" class="icon-sm"></i>
                                <span>دخل إضافي من مشاركة معرفتك</span>
                            </li>
                            <li>
                                <i data-lucide="check-circle" class="icon-sm"></i>
                                <span>وصول لآلاف الطلاب المهتمين</span>
                            </li>
                            <li>
                                <i data-lucide="check-circle" class="icon-sm"></i>
                                <span>أدوات ودعم فني متكامل</span>
                            </li>
                            <li>
                                <i data-lucide="check-circle" class="icon-sm"></i>
                                <span>مرونة كاملة في إدارة دوراتك</span>
                            </li>
                        </ul>
                        <a href="contact.html" class="btn btn-primary btn-lg">
                            <i data-lucide="send" class="icon-sm"></i>
                            تقدم بطلبك الآن
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="become-instructor-image">
                        <div class="stats-card card-1">
                            <i data-lucide="users" class="icon-lg"></i>
                            <div>
                                <h3>50,000+</h3>
                                <p>طالب نشط</p>
                            </div>
                        </div>
                        <div class="stats-card card-2">
                            <i data-lucide="award" class="icon-lg"></i>
                            <div>
                                <h3>200+</h3>
                                <p>دورة منشورة</p>
                            </div>
                        </div>
                        <div class="stats-card card-3">
                            <i data-lucide="star" class="icon-lg"></i>
                            <div>
                                <h3>4.8/5</h3>
                                <p>متوسط التقييم</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    @include('edu-app.layout.footer')
