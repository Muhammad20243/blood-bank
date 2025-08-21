<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <title>إنشاء حساب جديد</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/assets/images/Screenshot 2025-04-22 133056 (1).png') }}"
        type="image/x-icon">

    <!-- Fontawesome -->
    <link rel="stylesheet" href="{{ asset('assets/assets/fonts/fontawesome/css/fontawesome-all.min.css') }}">

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('assets/assets/css/style.css') }}">

    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f5f5f5;
            font-family: sans-serif;
        }

        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f5f5f5;
        }

        .card {
            display: flex;
            flex-direction: row-reverse;
            width: 850px;
            max-width: 100%;
            border-radius: 12px;
            overflow: hidden;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
        }

        .card .row {
            margin: 0;
        }

        .card-body {
            padding: 30px 20px;
            flex: 1;
            text-align: center;
        }

        .card img.left-img {
            width: 100%;
            height: 100%;
            border-radius: 12px 0 0 12px;
            object-fit: cover;
        }

        .card-body img.logo {
            width: 100px;
            margin-bottom: 25px;
        }

        .card-body h3 {
            margin-bottom: 25px;
            font-size: 24px;
            font-weight: bold;
        }

        input.form-control {
            padding: 8px 12px;
            font-size: 16px;
            height: 40px;
            line-height: 1.5;
            width: 100%;
            margin-bottom: 15px;
            display: block;
            border-radius: 6px;
            border: 1px solid #ddd;
            transition: border-color 0.3s ease;
        }

        input.form-control:focus {
            border-color: #dc3545;
            outline: none;
        }

        .btn {
            width: 60%;
            padding: 12px 20px;
            background-color: #dc3545;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .btn:hover {
            background-color: #c82333;
            transform: translateY(-2px);
        }

        .btn:active {
            background-color: #b21f2d;
            transform: translateY(1px);
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }

        .footer i {
            color: red;
        }

        .text-muted {
            font-size: 14px;
            color: #666;
        }

        .text-muted a {
            color: #dc3545;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .card {
                flex-direction: column;
                max-width: 95%;
            }

            .card img.left-img {
                border-radius: 12px 12px 0 0;
                height: auto;
            }

            .card .row>div:first-child {
                display: none;
            }

            .btn {
                width: 100%;
                padding: 12px 20px;
            }
        }

        .hidden {
            display: none;
        }

        .container {
            width: auto;
            padding-right: 0px;
            padding-left: 15px;
            margin-right: auto;
            margin-left: auto;
        }
    </style>
</head>

<body>
    <div class="auth-wrapper">
        <div class="container">
            <div class="card">
                <div class="row no-gutters">
                    <div class="col-md-4 col-lg-6">
                        <img src="{{ asset('assets/assets/images/AdobeStock_241217937_Preview.jpeg') }}" alt="Image"
                            class="left-img">
                    </div>
                    <div class="col-md-8 col-lg-6">
                        <div class="card-body text-center">
                            <div class="mb-4">
                                <img src="{{ asset('assets/assets/images/Group 4.png') }}" alt="Logo"
                                    class="img-fluid mb-4 logo">
                            </div>
                            <h3 class="mb-4">إنشاء حساب جديد</h3>

                            <form method="POST" action="{{ route('register') }}">
                                @csrf
                                <div id="div1">
                                    <div class="input mb-3">
                                        <input type="text" name="name"
                                            class="form-control @error('name') is-invalid @enderror"
                                            placeholder="الاسم الكامل" value="{{ old('name') }}" required>
                                        @error('name')
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="input mb-3">
                                        <input type="email" name="email"
                                            class="form-control @error('email') is-invalid @enderror"
                                            placeholder="البريد الإلكتروني" value="{{ old('email') }}" required>
                                        @error('email')
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="input mb-3">
                                        <input type="password" name="password"
                                            class="form-control @error('password') is-invalid @enderror"
                                            placeholder="كلمة المرور" required>
                                        @error('password')
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="input mb-3">
                                        <input type="password" name="password_confirmation" class="form-control"
                                            placeholder="تأكيد كلمة المرور" required>
                                    </div>

                                    <button type="button" id="toggleButton" class="btn btn-danger shadow-2 mb-4"
                                        style="    color: #fff;
    background-color: #f44336;
    border-color: #f33527;">التالي</button>
                                </div>

                                <div id="div2" class="hidden">


                                    <style>
                                        body {
                                            background-color: #f5f5f5;
                                            font-family: sans-serif;
                                            margin: 0;
                                            padding: 0;
                                        }

                                        .auth-wrapper {
                                            min-height: 100vh;
                                            display: flex;
                                            align-items: center;
                                            justify-content: center;
                                        }

                                        .auth-content {
                                            max-width: 500px;
                                            width: 100%;
                                            background-color: #fff;
                                            border-radius: 12px;
                                            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
                                            padding: 30px;
                                            text-align: center;
                                        }

                                        .auth-content h5 {
                                            font-size: 24px;
                                            font-weight: bold;
                                            margin-bottom: 30px;
                                        }

                                        .input-group {
                                            margin-bottom: 15px;
                                        }

                                        .input-group input,
                                        .input-group select {
                                            width: 100%;
                                            padding: 12px;
                                            font-size: 16px;
                                            border-radius: 8px;
                                            border: 1px solid #ddd;
                                            outline: none;
                                            transition: border-color 0.3s ease;
                                        }

                                        .input-group input:focus,
                                        .input-group select:focus {
                                            border-color: #dc3545;
                                        }

                                        .btn {
                                            width: 60%;
                                            padding: 12px;
                                            background-color: #dc3545;
                                            color: white;
                                            border: none;
                                            border-radius: 8px;
                                            font-size: 16px;
                                            font-weight: bold;
                                            cursor: pointer;
                                            transition: background-color 0.3s ease;
                                        }

                                        .btn:hover {
                                            background-color: #c82333;
                                        }

                                        .btn:active {
                                            background-color: #b21f2d;
                                        }

                                        .footer {
                                            margin-top: 30px;
                                            font-size: 14px;
                                            text-align: center;
                                        }

                                        .footer i {
                                            color: red;
                                        }

                                        .text-muted {
                                            color: #666;
                                        }

                                        .text-muted a {
                                            color: #dc3545;
                                            text-decoration: none;
                                        }

                                        .gender-selection {
                                            display: flex;
                                            justify-content: center;
                                            margin-bottom: 30px;
                                        }

                                        .gender-option {
                                            display: inline-block;
                                            background-color: #f2f2f2;
                                            border-radius: 50px;
                                            padding: 10px 20px;
                                            margin: 5px;
                                            cursor: pointer;
                                            font-size: 18px;
                                            font-weight: bold;
                                            transition: background-color 0.3s, color 0.3s;
                                        }

                                        .gender-option i {
                                            margin-left: 8px;
                                        }

                                        .gender-option:hover {
                                            background-color: #dc3545;
                                            color: white;
                                        }

                                        .gender-option.active {
                                            background-color: #dc3545;
                                            color: white;
                                        }

                                        @media (max-width: 768px) {
                                            .auth-content {
                                                padding: 20px;
                                            }

                                            .btn {
                                                width: 100%;
                                            }
                                        }
                                    </style>


                                    <!-- الجنس -->
                                    <div class="gender-selection">
                                        <label>الجنس</label>
                                        <div class="gender-options">
                                            <label class="gender-option">
                                                <input type="radio" name="gender" value="female" id="female"
                                                    required>
                                                <span>أنثى</span>
                                            </label>

                                            <label class="gender-option">
                                                <input type="radio" name="gender" value="male" id="male"
                                                    required>
                                                <span>ذكر</span>
                                            </label>
                                        </div>
                                    </div>



                                    <!-- فصيلة الدم -->
                                    <div class="input-group">
                                        <select name="blood_type_id" class="form-control" required>
                                            <option value="">اختر فصيلة الدم</option>
                                            <option value="8">O-</option>
                                            <option value="7">O+</option>
                                            <option value="2">A-</option>
                                            <option value="1">A+</option>
                                            <option value="4">B-</option>
                                            <option value="3">B+</option>
                                            <option value="6">AB-</option>
                                            <option value="5">AB+</option>
                                        </select>
                                    </div>


                                    <div class="input-group">
                                        <input type="text" name="phone" class="form-control"
                                            placeholder="رقم الهاتف" required>
                                    </div>
                                    <div class="input-group">
                                        <select name="city" class="form-control" required>
                                            <option value="">اختر محافظة</option>
                                            <option value="1">شمال</option>
                                            <option value="2">غزة</option>
                                            <option value="3">خانيونس</option>
                                            <option value="4">رفح</option>
                                            <option value="5">وسطى</option>

                                        </select>
                                    </div>

                                    <!-- زر التسجيل -->
                                    <button type="submit" class="btn btn-danger shadow-2 mb-4"
                                        style="    color: #fff;
    background-color: #f44336;
    border-color: #f33527;">إنشاء
                                        الحساب</button>
                                </div>
                            </form>

                            <p class="mb-0 text-muted">هل لديك حساب بالفعل؟ <a href="{{ route('login') }}">تسجيل
                                    الدخول</a></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer">
                <p>Made with <i class="fas fa-heart"></i> by <a href="#" target="_blank">M.R</a></p>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('assets/assets/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('assets/assets/js/popper.min.js') }}"></script>
    <script src="{{ asset('assets/assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <script>
        feather.replace();

        const toggleButton = document.getElementById('toggleButton');
        const div1 = document.getElementById('div1');
        const div2 = document.getElementById('div2');

        window.onload = function() {
            div2.classList.add('hidden');
        };

        // دوال التحقق
        function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }

        function validatePassword(password) {
            return password.length >= 6;
        }

        function validatePhone(phone) {
            const re = /^[0-9]{10}$/;
            return re.test(phone);
        }

        toggleButton.addEventListener('click', function(e) {
            e.preventDefault();

            const name = document.querySelector('input[name="name"]').value.trim();
            const email = document.querySelector('input[name="email"]').value.trim();
            const password = document.querySelector('input[name="password"]').value;
            const passwordConfirmation = document.querySelector('input[name="password_confirmation"]').value;

            if (name.length < 3) {
                alert("الرجاء كتابة الاسم الكامل بشكل صحيح (3 أحرف على الأقل).");
                return;
            }

            if (!validateEmail(email)) {
                alert("يرجى إدخال بريد إلكتروني صحيح.");
                return;
            }

            if (!validatePassword(password)) {
                alert("كلمة المرور يجب أن تكون 6 أحرف على الأقل.");
                return;
            }

            if (password !== passwordConfirmation) {
                alert("تأكيد كلمة المرور لا يطابق كلمة المرور.");
                return;
            }

            // إذا كل شيء صحيح، يعرض الجزء الثاني ويخفي الأول
            div1.classList.add('hidden');
            div2.classList.remove('hidden');
        });

        // التحقق عند إرسال النموذج
        document.querySelector('form').addEventListener('submit', function(e) {
            const genderSelected = document.querySelector('input[name="gender"]:checked');
            const bloodType = document.querySelector('select[name="blood_type_id"]').value;
            const phone = document.querySelector('input[name="phone"]').value.trim();
            const city = document.querySelector('input[name="city"]').value.trim();

            if (!genderSelected) {
                alert("يرجى اختيار الجنس.");
                e.preventDefault();
                return;
            }

            if (bloodType === "") {
                alert("يرجى اختيار فصيلة الدم.");
                e.preventDefault();
                return;
            }

            if (!validatePhone(phone)) {
                alert("يرجى إدخال رقم هاتف صحيح مكون من 10 أرقام.");
                e.preventDefault();
                return;
            }

            if (city.length < 2) {
                alert("يرجى إدخال اسم مدينة صالح.");
                e.preventDefault();
                return;
            }
        });
        document.querySelector('form').addEventListener('submit', function(e) {
            const genderSelected = document.querySelector('input[name="gender"]:checked');
            const bloodType = document.querySelector('select[name="blood_type_id"]').value;
            const phone = document.querySelector('input[name="phone"]').value.trim();
            const city = document.querySelector('input[name="city"]').value.trim();

            if (!genderSelected) {
                alert("يرجى اختيار الجنس.");
                e.preventDefault();
                return;
            }

            if (bloodType === "") {
                alert("يرجى اختيار فصيلة الدم.");
                e.preventDefault();
                return;
            }

            if (!validatePhone(phone)) {
                alert("يرجى إدخال رقم هاتف صحيح مكون من 10 أرقام.");
                e.preventDefault();
                return;
            }

            if (city.length < 2) {
                alert("يرجى كتابة اسم المدينة بشكل صحيح.");
                e.preventDefault();
                return;
            }
        });
    </script>

</body>

</html>
