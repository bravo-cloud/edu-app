
// ===================================
// تهيئة أيقونات Lucide
// ===================================
document.addEventListener('DOMContentLoaded', function() {
    // تهيئة جميع أيقونات Lucide في الصفحة
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
});

// ===================================
// إعادة تهيئة الأيقونات عند فتح/إغلاق Offcanvas
// ===================================
const navbarOffcanvas = document.getElementById('navbarOffcanvas');

if (navbarOffcanvas) {
    navbarOffcanvas.addEventListener('shown.bs.offcanvas', function () {
        // إعادة تهيئة الأيقونات داخل Offcanvas
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
    
    navbarOffcanvas.addEventListener('hidden.bs.offcanvas', function () {
        // يمكن إضافة أي إجراءات إضافية عند إغلاق القائمة
        console.log('Offcanvas closed');
    });
}

// ===================================
// تأثير Navbar عند التمرير (Scroll Effect)
// ===================================
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    
    if (navbar && !navbar.closest('.login-page')) {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
            navbar.style.boxShadow = '0 4px 6px -1px rgba(0, 0, 0, 0.1)';
        } else {
            navbar.classList.remove('scrolled');
            navbar.style.boxShadow = 'none';
        }
    }
});

// ===================================
// تأثيرات الحركة عند التمرير (Scroll Animations)
// ===================================
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -100px 0px'
};

const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// مراقبة بطاقات الدورات
document.addEventListener('DOMContentLoaded', function() {
    const courseCards = document.querySelectorAll('.course-card');
    
    courseCards.forEach((card, index) => {
        // تأثير بدائي للظهور
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        card.style.transitionDelay = `${index * 0.1}s`;
        
        observer.observe(card);
    });
});

// ===================================
// تفاعل بطاقات الدورات (Course Cards Interaction)
// ===================================
document.addEventListener('DOMContentLoaded', function() {
    const courseCards = document.querySelectorAll('.course-card');
    
    courseCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            // تأثير إضافي عند hover
            this.style.transition = 'all 0.3s ease';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transition = 'all 0.3s ease';
        });
    });
});

// ===================================
// Smooth Scroll للروابط الداخلية
// ===================================
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        
        // تجاهل الروابط الفارغة أو التي تحتوي على #
        if (href === '#' || href === '') {
            e.preventDefault();
            return;
        }
        
        const target = document.querySelector(href);
        
        if (target) {
            e.preventDefault();
            
            const navbarHeight = document.querySelector('.navbar').offsetHeight;
            const targetPosition = target.offsetTop - navbarHeight - 20;
            
            window.scrollTo({
                top: targetPosition,
                behavior: 'smooth'
            });
        }
    });
});

// ===================================
// إغلاق Offcanvas عند النقر على رابط
// ===================================
document.addEventListener('DOMContentLoaded', function() {
    const offcanvasLinks = document.querySelectorAll('#navbarOffcanvas .nav-link');
    const offcanvasElement = document.getElementById('navbarOffcanvas');
    
    if (offcanvasElement) {
        const offcanvas = bootstrap.Offcanvas.getInstance(offcanvasElement) || 
                         new bootstrap.Offcanvas(offcanvasElement);
        
        offcanvasLinks.forEach(link => {
            link.addEventListener('click', function() {
                offcanvas.hide();
            });
        });
    }
});

// ===================================
// تفاعل نموذج تسجيل الدخول
// ===================================
document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.querySelector('.login-form');
    
    if (loginForm) {
        const submitButton = loginForm.querySelector('button[type="submit"]');
        
        if (submitButton) {
            submitButton.addEventListener('click', function(e) {
                e.preventDefault();
                
                const emailInput = loginForm.querySelector('input[type="email"]');
                const passwordInput = loginForm.querySelector('input[type="password"]');
                
                // التحقق البسيط من الحقول
                if (!emailInput.value || !passwordInput.value) {
                    alert('يرجى ملء جميع الحقول');
                    return;
                }
                
                // محاكاة عملية تسجيل الدخول
                submitButton.innerHTML = '<span class="spinner-border spinner-border-sm ms-2"></span> جاري تسجيل الدخول...';
                submitButton.disabled = true;
                
                setTimeout(function() {
                    alert('تم تسجيل الدخول بنجاح!');
                    submitButton.innerHTML = '<i data-lucide="log-in" class="icon-sm"></i> تسجيل الدخول';
                    submitButton.disabled = false;
                    
                    // إعادة تهيئة الأيقونات
                    if (typeof lucide !== 'undefined') {
                        lucide.createIcons();
                    }
                }, 2000);
            });
        }
    }
});

// ===================================
// تفاعل مربع البحث في صفحة الدورات
// ===================================
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('.search-box input');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchValue = this.value.toLowerCase();
            const courseCards = document.querySelectorAll('.course-card');
            
            courseCards.forEach(card => {
                const title = card.querySelector('.course-title').textContent.toLowerCase();
                const description = card.querySelector('.course-description').textContent.toLowerCase();
                
                if (title.includes(searchValue) || description.includes(searchValue)) {
                    card.style.display = 'block';
                    // إضافة تأثير الظهور
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 50);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 300);
                }
            });
        });
    }
});

// ===================================
// إضافة تأثير Ripple على الأزرار (اختياري)
// ===================================
document.addEventListener('DOMContentLoaded', function() {
    const buttons = document.querySelectorAll('.btn');
    
    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.classList.add('ripple-effect');
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });
});

// CSS للـ Ripple Effect (يمكن إضافته إلى style.css)
const style = document.createElement('style');
style.textContent = `
    .btn {
        position: relative;
        overflow: hidden;
    }
    
    .ripple-effect {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.6);
        transform: scale(0);
        animation: ripple-animation 0.6s ease-out;
        pointer-events: none;
    }
    
    @keyframes ripple-animation {
        to {
            transform: scale(4);
            opacity:RetryAContinue0;
}
}
`;
document.head.appendChild(style);
// ===================================
// زر العودة إلى الأعلى (Scroll to Top)
// ===================================
document.addEventListener('DOMContentLoaded', function() {
// إنشاء زر العودة إلى الأعلى
const scrollToTopBtn = document.createElement('button');
scrollToTopBtn.className = 'scroll-to-top';
scrollToTopBtn.setAttribute('aria-label', 'العودة إلى الأعلى');
scrollToTopBtn.innerHTML = '<i data-lucide="arrow-up"></i>';
document.body.appendChild(scrollToTopBtn);
// تهيئة أيقونة الزر
if (typeof lucide !== 'undefined') {
    lucide.createIcons();
}

// إظهار/إخفاء الزر عند التمرير
window.addEventListener('scroll', function() {
    if (window.pageYOffset > 300) {
        scrollToTopBtn.classList.add('show');
    } else {
        scrollToTopBtn.classList.remove('show');
    }
});

// وظيفة العودة إلى الأعلى
scrollToTopBtn.addEventListener('click', function() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});
});
// ===================================
// تأثير Parallax للـ Hero Section
// ===================================
window.addEventListener('scroll', function() {
const heroSection = document.querySelector('.hero-section');
if (heroSection) {
    const scrolled = window.pageYOffset;
    const heroContent = heroSection.querySelector('.hero-content');
    
    if (heroContent && scrolled < heroSection.offsetHeight) {
        heroContent.style.transform = `translateY(${scrolled * 0.5}px)`;
        heroContent.style.opacity = 1 - (scrolled / 500);
    }
}
});
// ===================================
// Lazy Loading للصور (إذا تم إضافة صور لاحقاً)
// ===================================
document.addEventListener('DOMContentLoaded', function() {
const lazyImages = document.querySelectorAll('img[data-src]');
const imageObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const img = entry.target;
            img.src = img.dataset.src;
            img.removeAttribute('data-src');
            imageObserver.unobserve(img);
        }
    });
});

lazyImages.forEach(img => imageObserver.observe(img));
});
// ===================================
// تحديث السنة في Footer تلقائياً
// ===================================
document.addEventListener('DOMContentLoaded', function() {
const footerYear = document.querySelector('.footer-bottom p');
if (footerYear) {
    const currentYear = new Date().getFullYear();
    footerYear.innerHTML = `&copy; ${currentYear} منصة التعلم. جميع الحقوق محفوظة.`;
}
});
// ===================================
// تفاعل الفلاتر في صفحة الدورات
// ===================================
document.addEventListener('DOMContentLoaded', function() {
const categoryFilter = document.querySelector('.filters-section select:nth-of-type(1)');
const levelFilter = document.querySelector('.filters-section select:nth-of-type(2)');
const sortFilter = document.querySelector('.filters-section select:nth-of-type(3)');
if (categoryFilter && levelFilter && sortFilter) {
    // تفاعل فلتر الفئات
    categoryFilter.addEventListener('change', function() {
        filterCourses();
    });
    
    // تفاعل فلتر المستوى
    levelFilter.addEventListener('change', function() {
        filterCourses();
    });
    
    // تفاعل فلتر الترتيب
    sortFilter.addEventListener('change', function() {
        sortCourses(this.value);
    });
}

function filterCourses() {
    const selectedCategory = categoryFilter.value;
    const selectedLevel = levelFilter.value;
    const courseCards = document.querySelectorAll('.course-card');
    
    courseCards.forEach(card => {
        let showCard = true;
        
        // فلترة حسب الفئة
        if (selectedCategory !== 'جميع الفئات') {
            const category = card.querySelector('.course-category').textContent.trim();
            if (!category.includes(selectedCategory)) {
                showCard = false;
            }
        }
        
        // عرض أو إخفاء البطاقة
        if (showCard) {
            card.style.display = 'block';
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 50);
        } else {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            setTimeout(() => {
                card.style.display = 'none';
            }, 300);
        }
    });
}

function sortCourses(sortType) {
    const coursesContainer = document.querySelector('.lessons-section .row');
    
    if (!coursesContainer) return;
    
    const courseCards = Array.from(coursesContainer.querySelectorAll('.col-lg-4'));
    
    courseCards.sort((a, b) => {
        if (sortType === 'الأعلى تقييماً') {
            const ratingA = parseFloat(a.querySelector('.course-rating').textContent);
            const ratingB = parseFloat(b.querySelector('.course-rating').textContent);
            return ratingB - ratingA;
        }
        // يمكن إضافة ترتيبات أخرى هنا
        return 0;
    });
    
    // إعادة ترتيب البطاقات
    courseCards.forEach(card => coursesContainer.appendChild(card));
}
});
// ===================================
// تأثير Typing للعنوان الرئيسي (اختياري)
// ===================================
document.addEventListener('DOMContentLoaded', function() {
const heroTitle = document.querySelector('.hero-title');
if (heroTitle && heroTitle.querySelector('.gradient-text')) {
    const gradientText = heroTitle.querySelector('.gradient-text');
    const originalText = gradientText.textContent;
    
    // يمكن إضافة تأثير Typing هنا إذا أردت
    // لكن سنبقيه بسيطاً لتجنب التعقيد
}
});
// ===================================
// حماية من النسخ (اختياري - حسب الحاجة)
// ===================================
// يمكن تفعيل هذا إذا كنت تريد حماية المحتوى
/*
document.addEventListener('DOMContentLoaded', function() {
// منع النقر بالزر الأيمن
document.addEventListener('contextmenu', function(e) {
e.preventDefault();
});
// منع تحديد النص
document.addEventListener('selectstart', function(e) {
    e.preventDefault();
});

// منع نسخ النص
document.addEventListener('copy', function(e) {
    e.preventDefault();
});
});
*/
// ===================================
// نهاية ملف main.js
// ===================================














// الآن سأضيف التحديثات النهائية لملف **JS/main.js**:

// ### تحديث JS/main.js (إضافة الوظائف الجديدة)
// ===================================
// وظائف إضافية لصفحة الاشتراكات
// ===================================
document.addEventListener('DOMContentLoaded', function() {
    const pricingToggle = document.getElementById('pricingToggle');
    
    if (pricingToggle) {
        pricingToggle.addEventListener('change', function() {
            const monthlyPrices = document.querySelectorAll('.monthly-price, .monthly-period');
            const yearlyPrices = document.querySelectorAll('.yearly-price, .yearly-period');
            
            if (this.checked) {
                // عرض الأسعار السنوية
                monthlyPrices.forEach(el => el.style.display = 'none');
                yearlyPrices.forEach(el => el.style.display = 'block');
            } else {
                // عرض الأسعار الشهرية
                monthlyPrices.forEach(el => el.style.display = 'block');
                yearlyPrices.forEach(el => el.style.display = 'none');
            }
        });
    }
});

// ===================================
// وظائف صفحة اتصل بنا
// ===================================
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.querySelector('.contact-form');
    
    if (contactForm) {
        const submitButton = contactForm.querySelector('button[type="submit"]');
        
        if (submitButton) {
            submitButton.addEventListener('click', function(e) {
                e.preventDefault();
                
                // التحقق من الحقول المطلوبة
                const requiredFields = contactForm.querySelectorAll('[required]');
                let isValid = true;
                
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.style.borderColor = '#ef4444';
                    } else {
                        field.style.borderColor = '';
                    }
                });
                
                if (!isValid) {
                    alert('يرجى ملء جميع الحقول المطلوبة');
                    return;
                }
                
                // محاكاة إرسال النموذج
                submitButton.innerHTML = '<span class="spinner-border spinner-border-sm ms-2"></span> جاري الإرسال...';
                submitButton.disabled = true;
                
                setTimeout(function() {
                    alert('تم إرسال رسالتك بنجاح! سنتواصل معك قريباً.');
                    contactForm.reset();
                    submitButton.innerHTML = '<i data-lucide="send" class="icon-sm"></i> إرسال الرسالة';
                    submitButton.disabled = false;
                    
                    // إعادة تهيئة الأيقونات
                    if (typeof lucide !== 'undefined') {
                        lucide.createIcons();
                    }
                }, 2000);
            });
        }
    }
});

// ===================================
// وظائف صفحة الدفع
// ===================================
document.addEventListener('DOMContentLoaded', function() {
    // تنسيق رقم البطاقة تلقائياً
    const cardNumberInput = document.querySelector('input[placeholder*="1234 5678"]');
    
    if (cardNumberInput) {
        cardNumberInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, '');
            let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
            e.target.value = formattedValue;
        });
    }
    
    // تنسيق تاريخ الانتهاء
    const expiryInput = document.querySelector('input[placeholder="MM/YY"]');
    
    if (expiryInput) {
        expiryInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.slice(0, 2) + '/' + value.slice(2, 4);
            }
            e.target.value = value;
        });
    }
    
    // تطبيق كود الخصم
    const couponButton = document.querySelector('.coupon-section button');
    
    if (couponButton) {
        couponButton.addEventListener('click', function() {
            const couponInput = document.querySelector('.coupon-section input');
            const couponCode = couponInput.value.trim().toUpperCase();
            
            if (!couponCode) {
                alert('يرجى إدخال كود الخصم');
                return;
            }
            
            // محاكاة التحقق من الكود
            if (couponCode === 'SAVE20') {
                alert('تم تطبيق الخصم بنجاح! خصم 20%');
                // يمكن تحديث الأسعار هنا
            } else {
                alert('كود الخصم غير صالح');
            }
        });
    }
});

// ===================================
// وظائف صفحة تفاصيل الدورة
// ===================================
document.addEventListener('DOMContentLoaded', function() {
    // زر إضافة للمفضلة
    const wishlistButton = document.querySelector('.btn-outline-primary[href="#"]:has([data-lucide="heart"])');
    
    if (wishlistButton) {
        wishlistButton.addEventListener('click', function(e) {
            e.preventDefault();
            
            const icon = this.querySelector('[data-lucide]');
            
            if (this.classList.contains('added-to-wishlist')) {
                this.classList.remove('added-to-wishlist');
                this.innerHTML = '<i data-lucide="heart" class="icon-sm"></i> أضف للمفضلة';
            } else {
                this.classList.add('added-to-wishlist');
                this.innerHTML = '<i data-lucide="heart" class="icon-sm"></i> تمت الإضافة';
                this.style.background = 'var(--secondary-color)';
                this.style.color = 'var(--white)';
                this.style.borderColor = 'var(--secondary-color)';
            }
            
            // إعادة تهيئة الأيقونات
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    }
    
    // أزرار المشاركة
    const shareButtons = document.querySelectorAll('.share-btn');
    
    shareButtons.forEach(button => {
        button.addEventListener('click', function() {
            const pageUrl = window.location.href;
            const pageTitle = document.title;
            
            // محاكاة المشاركة
            alert('تم نسخ رابط الدورة!');
            
            // يمكن استخدام Web Share API هنا
            if (navigator.share) {
                navigator.share({
                    title: pageTitle,
                    url: pageUrl
                }).catch(err => console.log('Error sharing:', err));
            }
        });
    });
    
    // معاينة الفيديو
    const previewPlaceholder = document.querySelector('.course-preview-placeholder');
    
    if (previewPlaceholder) {
        previewPlaceholder.addEventListener('click', function() {
            alert('سيتم فتح معاينة الفيديو هنا');
            // يمكن فتح modal مع الفيديو
        });
    }
});

// ===================================
// Sticky Sidebar للصفحات
// ===================================
document.addEventListener('DOMContentLoaded', function() {
    const stickySidebars = document.querySelectorAll('.sticky-sidebar');
    
    stickySidebars.forEach(sidebar => {
        const handleScroll = () => {
            const sidebarTop = sidebar.offsetTop;
            const scrollTop = window.pageYOffset;
            
            if (scrollTop > sidebarTop - 100) {
                sidebar.style.position = 'sticky';
                sidebar.style.top = '100px';
            }
        };
        
        window.addEventListener('scroll', handleScroll);
    });
});

// ===================================
// Accordion للمنهج الدراسي
// ===================================
document.addEventListener('DOMContentLoaded', function() {
    const accordionButtons = document.querySelectorAll('.course-curriculum .accordion-button');
    
    accordionButtons.forEach(button => {
        button.addEventListener('click', function() {
            // يمكن إضافة تأثيرات إضافية هنا
            const icon = this.querySelector('[data-lucide="folder"]');
            
            if (icon) {
                if (this.classList.contains('collapsed')) {
                    icon.style.transform = 'rotate(0deg)';
                } else {
                    icon.style.transform = 'rotate(15deg)';
                }
            }
        });
    });
});

// ===================================
// زر معاينة الدرس
// ===================================
document.addEventListener('DOMContentLoaded', function() {
    const previewButtons = document.querySelectorAll('.btn-preview');
    
    previewButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            alert('سيتم فتح معاينة الدرس');
            // يمكن فتح modal مع محتوى الدرس
        });
    });
});

// ===================================
// Count Up Animation للإحصائيات
// ===================================
function animateCounter(element, target, duration = 2000) {
    let start = 0;
    const increment = target / (duration / 16);
    
    const timer = setInterval(() => {
        start += increment;
        if (start >= target) {
            element.textContent = target.toLocaleString('ar-EG');
            clearInterval(timer);
        } else {
            element.textContent = Math.floor(start).toLocaleString('ar-EG');
        }
    }, 16);
}

// تفعيل العدادات عند الظهور
document.addEventListener('DOMContentLoaded', function() {
    const statsObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const statNumber = entry.target.querySelector('h3, h4');
                if (statNumber && !entry.target.classList.contains('animated')) {
                    const targetValue = parseInt(statNumber.textContent.replace(/[^0-9]/g, ''));
                    animateCounter(statNumber, targetValue);
                    entry.target.classList.add('animated');
                }
            }
        });
    });
    
    document.querySelectorAll('.stat-item, .stats-card, .profile-stat').forEach(stat => {
        statsObserver.observe(stat);
    });
});

// ===================================
// تحسين تجربة النماذج
// ===================================
document.addEventListener('DOMContentLoaded', function() {
    const formInputs = document.querySelectorAll('input, textarea, select');
    
    formInputs.forEach(input => {
        // تأثير Focus
        input.addEventListener('focus', function() {
            this.style.transform = 'scale(1.02)';
            this.style.transition = 'transform 0.2s ease';
        });
        
        input.addEventListener('blur', function() {
            this.style.transform = 'scale(1)';
        });
        
        // Validation عند الكتابة
        if (input.hasAttribute('required')) {
            input.addEventListener('input', function() {
                if (this.value.trim()) {
                    this.style.borderColor = 'var(--secondary-color)';
                } else {
                    this.style.borderColor = '';
                }
            });
        }
    });
});

// ===================================
// تحسين تجربة Tabs
// ===================================
document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('[data-bs-toggle="tab"]');
    
    tabButtons.forEach(button => {
        button.addEventListener('shown.bs.tab', function() {
            // إعادة تهيئة الأيقونات في التبويب الجديد
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
            
            // تأثير Fade In للمحتوى
            const targetPane = document.querySelector(this.dataset.bsTarget);
            if (targetPane) {
                targetPane.style.animation = 'fadeInUp 0.5s ease';
            }
        });
    });
});

// CSS Animation للـ Fade In
const fadeInStyle = document.createElement('style');
fadeInStyle.textContent = `
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
`;
document.head.appendChild(fadeInStyle);

// ===================================
// تحسين أداء الصور (Lazy Loading)
// ===================================
if ('loading' in HTMLImageElement.prototype) {
    const images = document.querySelectorAll('img[loading="lazy"]');
    images.forEach(img => {
        img.src = img.dataset.src;
    });
} else {
    // Fallback للمتصفحات القديمة
    const script = document.createElement('script');
    script.src = 'https://cdnjs.cloudflare.com/ajax/libs/lazysizes/5.3.2/lazysizes.min.js';
    document.body.appendChild(script);
}

// ===================================
// Notification System (نظام الإشعارات)
// ===================================
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <i data-lucide="${type === 'success' ? 'check-circle' : 'alert-circle'}" class="icon-sm"></i>
        <span>${message}</span>
    `;
    
    document.body.appendChild(notification);
    
    // تهيئة الأيقونة
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
    
    // إظهار الإشعار
    setTimeout(() => {
        notification.classList.add('show');
    }, 100);
    
    // إخفاء الإشعار بعد 3 ثواني
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}

// CSS للإشعارات
const notificationStyle = document.createElement('style');
notificationStyle.textContent = `
    .notification {
        position: fixed;
        top: 100px;
        left: 50%;
        transform: translateX(50%) translateY(-150%);
        background: var(--white);
        padding: 1rem 1.5rem;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-xl);
        display: flex;
        align-items: center;
        gap: 0.75rem;
        z-index: 9999;
        transition: transform 0.3s ease;
    }
    
    .notification.show {
        transform: translateX(50%) translateY(0);
    }
    
    .notification-success {
        border-right: 4px solid var(--secondary-color);
    }
    
    .notification-success [data-lucide] {
        color: var(--secondary-color);
    }
    
    .notification-error {
        border-right: 4px solid #ef4444;
    }
    
    .notification-error [data-lucide] {
        color: #ef4444;
    }
`;
document.head.appendChild(notificationStyle);

// ===================================
// النهاية - جميع الوظائف جاهزة!
// ===================================
// console.log('%c ✅ جميع صفحات المنصة جاهزة!', 'color: #10b981; font-size: 16px; font-weight: bold;');
// console.log('%c 📚 الصفحات المتاحة:', 'color: #6366f1; font-size: 14px;');
// console.log('- index.html (الصفحة الرئيسية)');
// console.log('- lessons.html (الدورات)');
// console.log('- lesson-details.html (تفاصيل الدورة)');
// console.log('- instructor.html (المحاضرين)');
// console.log('- instructor-details.html (تفاصيل المحاضر)');
// console.log('- subscriptions.html (الاشتراكات)');
// console.log('- contact.html (اتصل بنا)');
// console.log('- login.html (تسجيل الدخول)');
// console.log('- signup.html (إنشاء حساب)');
// console.log('- checkout.html (الدفع)');

