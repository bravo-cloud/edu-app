    <section class="courses-section" id="courses">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-badge">
                    <i data-lucide="bookmark" class="icon-sm"></i>
                    دوراتنا المميزة
                </span>
                <h2 class="section-title">اختر الدورة المناسبة لك</h2>
                <p class="section-description">
                    اكتشف مجموعة واسعة من الدورات التدريبية المصممة لتطوير مهاراتك
                </p>
            </div>

            <div class="row g-4">




                @foreach ($courses as $course )

                <div class="col-lg-4 col-md-6">
                    <div class="course-card">
                        <div class="course-image" >
                            <span class="course-badge badge-primary">الأكثر مبيعاً</span>
                            <div class="course-overlay">
                               <img src="{{ asset("storage/images/courses/$course->img") }}" alt="">

                            </div>
                        </div>
                        <div class="course-content">
                            <div class="course-meta">
                                <span class="course-category">
                                    <i data-lucide="layers" class="icon-xs"></i>
                                <a href="./lesson-details.html" class="btn btn-primary btn-sm"> البرمجة</a>


                                </span>
                                <span class="course-rating">
                                    <i data-lucide="star" class="icon-xs"></i>
                                    4.8
                                </span>
                            </div>
                            <h3 class="course-title">{{ $course->name }} </h3>
                            <p class="course-description">
                                {{ $course->desc }}
                            </p>
                            <div class="course-info">
                                <span>
                                    <i data-lucide="users" class="icon-xs"></i>
                                    2,540 طالب
                                </span>
                                <span>
                                    <i data-lucide="clock" class="icon-xs"></i>
                                    40 ساعة
                                </span>
                            </div>
                            <div class="course-footer">
                                <div class="course-price">
                                    <span class="price-current">
                                    {{ $course->price }}
                                  </span>

                                </div>
                                <a href="{{ route('payment.checkout' , $course->id) }}" class="btn btn-primary btn-sm">
                                    سجل الآن
                                    <i data-lucide="arrow-left" class="icon-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                @endforeach



            </div>

            <div class="text-center mt-5 ">
                {{ $courses->links() }}
            </div>
        </div>
    </section>
