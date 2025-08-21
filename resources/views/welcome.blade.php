<!DOCTYPE html>
<html lang="ar" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قطرة امل</title>
    <link rel="icon" href="{{ asset('Public_pages/images/Group 4.png') }}" type="image/x-icon">

    <link href="{{asset('assets/css-rtl/welcome.css')}}" rel="stylesheet"
        crossorigin="anonymous">
    <link href="{{ asset('Public_pages/style.css') }}" rel="stylesheet">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary fixed-top shadow-sm" dir="rtl">
        <div class="container-fluid">
            <img src="{{ asset('Public_pages/images/Group 4.png') }}" alt="logo" style="width: 80px;">

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="قائمة">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- روابط التنقل -->
                <ul class="navbar-nav  mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="#">الرئيسية</a></li>
                    @if (Route::has('login'))
                        @auth
                            <li class="nav-item"><a class="nav-link" href="{{ url('/home') }}">تبرع الآن</a></li>
                        @else
                            <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">تبرع الآن</a></li>
                        @endauth

                    @endif
                    <li class="nav-item"><a class="nav-link" href="#">تواصل معنا</a></li>
                </ul>


                <!-- أزرار المصادقة -->
                <ul class="navbar-nav ms-auto me-2 mb-2 mb-lg-0">
                    @if (Route::has('login'))
                        @auth
                        @if (auth()->user()->role_as == 2 || auth()->user()->role_as == 1)
                            <li class="nav-item"> <a href="{{ url('/home') }}" class="nav-link">لوحة التحكم</a></li>

                        @else
                            <li class="nav-item"> <a href="{{ url('/home') }}" class="nav-link">الصفحة الشخصي</a></li>

                        @endif

                        @else
                            <li class="nav-item mb-1"><a class="btn btn-outline-danger me-2"
                                    href="{{ route('register') }}">إنشاء
                                    حساب</a></li>
                            <li class="nav-item"><a style="  background-color: #E74C3C; /* يمكنك تغيير اللون */"
                                    class="btn btn-danger" href="{{ route('login') }}">تسجيل الدخول</a></li>
                        @endauth
                    @endif
                </ul>
            </div>

        </div>
    </nav>
    <div class="hero">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-lg-12">
                    <div class="intro-excerpt" style="text-align: right; direction: rtl;">
                        <br>
                        <h1 style="color: black;">تبرعك اليوم حياة لغدٍ أفضل </h1>
                        <br>
                        <p>
                            @if (Route::has('login'))
                                @auth
                                    <a href="{{ url('/home') }}"
                                        style="width: 200px; height: 50px;text-align: center; border-radius: 30px;"
                                        class="btn btn-danger circle-letter">إبدأ التبرع الآن</a>
                                @else
                                    <a href="{{ route('login') }}"
                                        style="width: 200px; height: 50px;text-align: center; border-radius: 30px;"
                                        class="btn btn-danger circle-letter">إبدأ التبرع الآن</a>
                                @endauth
                            @endif

                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <section class="features section">

        <div class="container">

            <div class="row gy-4">

                <!-- العمود الأيسر مع الصورة -->
                <div class="col-lg-6 text-center" data-aos="fade-up">
                    <img style="margin-top: 90px;" src="{{ asset('Public_pages/images/Group 4.png') }}" alt=""
                        class="img-fluid">
                </div>

                <!-- العمود الأيمن مع النصوص -->
                <div class="col-lg-6">

                    <div class="features-item d-flex mt-5 ps-0 ps-lg-3" data-aos="fade-up" data-aos-delay="300">
                        <i class="bi bi-basket flex-shrink-0"></i>
                        <div>
                            <h4 class="a1">
                                <img src="{{ asset('Public_pages/images/Group 20 (2).png') }}" alt=""
                                    class="inline-icon">
                                من نحن
                            </h4>
                            <p>نحن منصة تهدف لتسهيل التبرع بالدم وإنقاذ الأرواح من خلال ربط المتبرعين بالدم بالمحتاجين
                                في الوقت المناسب.</p>
                        </div>
                    </div>

                    <div class="features-item d-flex mt-5 ps-0 ps-lg-3" data-aos="fade-up" data-aos-delay="400">
                        <i class="bi bi-broadcast flex-shrink-0"></i>
                        <div>
                            <h4 class="a1">
                                <img src="{{ asset('Public_pages/images/heart.png') }}" alt=""
                                    class="inline-icon">
                                رؤيتنا
                            </h4>
                            <p>نطمح لأن نكون أكبر منصة للتبرع بالدم في المنطقة، وتوفير الدم في الوقت والمكان المناسبين.
                            </p>
                        </div>
                    </div>

                    <div class="features-item d-flex mt-5 ps-0 ps-lg-3" data-aos="fade-up" data-aos-delay="500">
                        <i class="bi bi-camera-reels flex-shrink-0"></i>
                        <div>
                            <h4 class="a1">
                                <img src="{{ asset('Public_pages/images/email.png') }}" alt=""
                                    class="inline-icon email-colored">



                                رسالتنا للمجتمع
                            </h4>
                            <p>نربط بين المتبرعين بالدم والمستشفيات والمحتاجين لتأمين احتياجاتهم بشكل سريع وآمن</p>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </section> <!-- /Features Section -->

    <!-- CSS -->
    <style>
        .img-fluid {
            max-width: 100%;
            height: auto;
        }

        .inline-icon {
            width: 20px;
            height: 10px;
            margin-inline-end: 8px;
            vertical-align: middle;
        }
    </style>

    <!-- CSS -->
    <style>
        .inline-icon {
            width: 24px;
            height: 24px;
            margin-inline-end: 8px;
            vertical-align: middle;
        }
    </style>
    <br>
    <div class="row justify-content-center text-center testimonials" style="--bs-gutter-x: 0rem;" data-aos="fade-up"
        data-aos-delay="100">
        <div class="col-xl-6 col-lg-8">
            <h2 class="a1">خدماتنا<span>.</span></h2>
            <p>نحن نقدم مجموعة من الخدمات التي تسهل عملية التبرع بالدم، وتساعد على ربط المتبرعين بالمستشفيات والمحتاجين
                في وقت الحاجة
            </p>
        </div>
    </div>

    <!-- Features Section -->
    <section class="features">
        <div class="icons">
            <div class="icon-box">
                <img src="{{ asset('Public_pages/images/3333.png') }}" alt="ينقذ الأرواح">
                <h5>إرسال تنبيهات للمحتاجين</h5>
                <p style="color: #555555;font-size: 14px;">نقوم بإرسال إشعارات فورية للمستشفيات أو المرضى عند الحاجة
                    الماسة للتبرعات</p>
            </div>
            <div class="icon-box">
                <img src="{{ asset('Public_pages/images/2222.png') }}" alt="يساهم في المجتمع">
                <h5>البحث عن مراكز التبرع بالدم</h5>
                <p style="color: #555555;font-size: 14px;">نساعد المتبرعين في العثور على أقرب مراكز للتبرع بالدم أو
                    المستشفيات التي بحاجة ماسة للدم</p>
            </div>
            <div class="icon-box">
                <img src="{{ asset('Public_pages/images/1111.png') }}" alt="يحسن صحة القلب">
                <h5>التسجيل كمستخدم</h5>
                <p style="color: #555555;font-size: 14px;">يمكن للمستخدمين التسجيل بسهولة على منصتنا كمتبرعين بالدم أو
                    كجهات بحاجة للدم</p>
            </div>
            <div class="icon-box">
                <img src="{{ asset('Public_pages/images/5555.png') }}" alt="يحسن إنتاج خلايا الدم">
                <h5>دعم المستفيدين من التبرع</h5>
                <p style="color: #555555;font-size: 14px;">نقدم الدعم الكامل للمستفيدين من التبرع بالدم، مثل متابعة
                    احتياجاتهم وإرسال التحديثات المتعلقة بالدم</p>
            </div>
            <div class="icon-box">
                <img src="{{ asset('Public_pages/images/4444.png') }}" alt="يكشف عن الأمراض مبكرًا">
                <h5> الجدولة والتأكيد</h5>
                <p style="color: #555555;   font-size: 14px;  ">يمكن للمتبرعين تحديد موعد للتبرع بالدم عبر الموقع، مع
                    تأكيد مواعيدهم لتوفير تجربة مريحة ومرنة.</p>
            </div>
        </div>
    </section>

    <!-- قصص النجاح -->

    <br>
    <div class="row justify-content-center text-center" style="--bs-gutter-x: 0rem;" data-aos="fade-up"
        data-aos-delay="100">
        <div class="col-xl-6 col-lg-8">
            <h2 class="a1">تأثيرنا<span>.</span></h2>
            <p>بفضل دعمكم، حققنا العديد من الإنجازات التي ساعدت في إنقاذ الأرواح
            </p>
        </div>
    </div>

    <br>

    <!-- Stats Section -->
    <section class="stats text-center py-5">
        <div>
            <h2 class="d-flex justify-content-center align-items-center gap-2">
                <span class="counter" data-target="950">0</span>+
                <img src="{{ asset('Public_pages/images/heart.png') }}" alt="" class="stat-icon">
            </h2>
            <p>تم إنقاذ أكثر من 950 حياة بفضل تبرعاتكم</p>
        </div>
        <div>
            <h2 class="d-flex justify-content-center align-items-center gap-2">
                <span class="counter" data-target="500">0</span>+
                <img style="width: 50px;" src="{{ asset('Public_pages/images/Group 20 (2).png') }}" alt=""
                    class="stat-icon">
            </h2>
            <p>متبرع ساعدوا في تحقيق رسالتنا</p>
        </div>
        <div>
            <h2 class="d-flex justify-content-center align-items-center gap-2">
                <span class="counter" data-target="150">0</span>+
                <img src="{{ asset('Public_pages/images/hospital.png') }}" alt="" class="stat-icon">
            </h2>
            <p>تعاوننا مع 150 مستشفى لتوزيع التبرعات</p>
        </div>
    </section>

    <br>

    <!-- Footer Section -->
    <footer class="footer text-center py-4">
        <div>
            <h4>حقوق النشر</h4>
            <p>كل الحقوق محفوظة 2025 ©</p>
        </div>
        <div>
            <h4>تواصل</h4>
            <p>البريد الإلكتروني – واتساب</p>
        </div>
        <div>
            <h4>روابط سريعة</h4>
            <p>سياسة الخصوصية – الشروط والاستخدام</p>
        </div>
    </footer>

    <!-- زر "تبرع الآن" الثابت -->
    <!-- <a href="#donation-form" class="donate-now-btn">
  <span>+ تبرع الآن</span>
</a> -->

    <!-- Bootstrap JS -->
    <script src="{{asset('assets/js/welcome.js')}}" crossorigin="anonymous">
    </script>

    <!-- كود العداد المتحرك -->
    <script>
        const counters = document.querySelectorAll('.counter');
        const speed = 200; // سرعة العداد

        counters.forEach(counter => {
            const updateCount = () => {
                const target = +counter.getAttribute('data-target');
                const count = +counter.innerText;
                const increment = target / speed;

                if (count < target) {
                    counter.innerText = Math.ceil(count + increment);
                    setTimeout(updateCount, 10);
                } else {
                    counter.innerText = target;
                }
            };

            const observer = new IntersectionObserver(entries => {
                if (entries[0].isIntersecting) {
                    updateCount();
                    observer.disconnect();
                }
            }, {
                threshold: 1
            });

            observer.observe(counter);
        });
    </script>

</body>

</html>
