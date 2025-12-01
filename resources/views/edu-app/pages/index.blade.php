
@include('edu-app.layout.navbar')
    <!-- Offcanvas للهاتف -->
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
                    <a class="nav-link active" href="index.html">الرئيسية</a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link" href="lessons.html">الدورات</a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link" href="#">من نحن</a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link" href="#">اتصل بنا</a>
                </li>
            </ul>
            <div class="d-flex flex-column gap-2">
                <a href="login.html" class="btn btn-outline-primary">تسجيل الدخول</a>
                <a href="#" class="btn btn-primary">ابدأ الآن</a>
            </div>
        </div>
    </div>

    <!-- قسم البطل Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="hero-content">
                        <span class="hero-badge">
                            <i data-lucide="sparkles" class="icon-sm"></i>
                            منصة التعلم الأولى في الوطن العربي
                        </span>
                        <h1 class="hero-title">
                            اكتشف مستقبلك مع
                            <span class="gradient-text">أفضل الدورات</span>
                        </h1>
                        <p class="hero-description">
                            تعلم المهارات الجديدة وطور نفسك من خلال دوراتنا المتنوعة. انضم إلى آلاف المتعلمين الذين حققوا أهدافهم معنا.
                        </p>
                        <div class="hero-buttons">
                            <a href="lessons.html" class="btn btn-primary btn-lg">
                                <i data-lucide="rocket" class="icon-sm"></i>
                                استكشف الدورات
                            </a>
                            <a href="#features" class="btn btn-outline-secondary btn-lg">
                                <i data-lucide="play-circle" class="icon-sm"></i>
                                شاهد الفيديو
                            </a>
                        </div>

                        <!-- إحصائيات سريعة -->
                        <div class="hero-stats">
                            <div class="stat-item">
                                <i data-lucide="users" class="icon-md"></i>
                                <div>
                                    <h3>50,000+</h3>
                                    <p>طالب نشط</p>
                                </div>
                            </div>
                            <div class="stat-item">
                                <i data-lucide="book-open" class="icon-md"></i>
                                <div>
                                    <h3>200+</h3>
                                    <p>دورة تدريبية</p>
                                </div>
                            </div>
                            <div class="stat-item">
                                <i data-lucide="award" class="icon-md"></i>
                                <div>
                                    <h3>95%</h3>
                                    <p>نسبة الرضا</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image">
                        <div class="floating-card card-1">
                            <i data-lucide="code" class="icon-lg"></i>
                            <span>البرمجة</span>
                        </div>
                        <div class="floating-card card-2">
                            <i data-lucide="palette" class="icon-lg"></i>
                            <span>التصميم</span>
                        </div>
                        <div class="floating-card card-3">
                            <i data-lucide="trending-up" class="icon-lg"></i>
                            <span>التسويق</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- قسم الدورات المميزة -->


    @include('edu-app.layout.courses') 

    <!-- Footer -->


@include('edu-app.layout.footer')
