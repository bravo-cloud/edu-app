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
                    <a class="nav-link" href="instructor.html">المحاضرين</a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link active" href="contact.html">اتصل بنا</a>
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
                    <h1 class="page-title">تواصل معنا</h1>
                    <p class="page-description">
                        نحن هنا للإجابة على استفساراتك ومساعدتك في رحلتك التعليمية
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- قسم معلومات الاتصال -->
    <section class="contact-info-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <i data-lucide="mail" class="icon-lg"></i>
                        </div>
                        <h3>البريد الإلكتروني</h3>
                        <p>راسلنا في أي وقت</p>
                        <a href="mailto:info@elearning.com">info@elearning.com</a>
                        <a href="mailto:support@elearning.com">support@elearning.com</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <i data-lucide="phone" class="icon-lg"></i>
                        </div>
                        <h3>الهاتف</h3>
                        <p>متاحون من السبت للخميس</p>
                        <a href="tel:+966501234567">+966 50 123 4567</a>
                        <a href="tel:+966501234568">+966 50 123 4568</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <i data-lucide="map-pin" class="icon-lg"></i>
                        </div>
                        <h3>العنوان</h3>
                        <p>زوروا مقرنا الرئيسي</p>
                        <a href="#">الرياض، المملكة العربية السعودية</a>
                        <a href="#">طريق الملك فهد، مبنى 123</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- قسم نموذج الاتصال -->
    <section class="contact-form-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="contact-form-card">
                        <div class="text-center mb-5">
                            <h2 class="section-title ">أرسل لنا رسالة</h2>

                            <p class="section-description call">املأ النموذج وسنتواصل معك في أقرب وقت</p>
                        </div>


                        <div class="contact-form">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label">الاسم الكامل *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i data-lucide="user" class="icon-sm"></i>
                                        </span>
                                        <input type="text" class="form-control _name" placeholder="أدخل اسمك الكامل" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">البريد الإلكتروني *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i data-lucide="mail" class="icon-sm"></i>
                                        </span>
                                        <input type="email" class="form-control _email" placeholder="your@email.com" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">رقم الهاتف</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i data-lucide="phone" class="icon-sm"></i>
                                        </span>
                                        <input  type="tel" class="form-control _phone" placeholder="+966 50 123 4567">
                                    </div>
                                </div>


                                <div class="col-12">
                                    <label class="form-label">الرسالة *</label>
                                    <textarea class="form-control _ms" rows="6" placeholder="اكتب رسالتك هنا..." required></textarea>
                                </div>

                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                                        <label class="form-check-label" for="agreeTerms">
                                            أوافق على <a href="#">سياسة الخصوصية</a> و <a href="#">شروط الاستخدام</a>
                                        </label>
                                    </div>
                                </div>

                                <input type="hidden" class="_token" value="{{ csrf_token() }}">


                                <div class="col-12">
                                    <button  class="btn btn-primary w-100 btn-lg add_ms">
                                        <i data-lucide="send" class="icon-sm"></i>
                                        إرسال الرسالة
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- قسم الخريطة -->
    <section class="map-section">
        <div class="container-fluid p-0">
            <div class="map-placeholder">
                <i data-lucide="map" class="map-icon"></i>
                <p>خريطة الموقع</p>
            </div>
        </div>
    </section>




@include('edu-app.layout.footer')
