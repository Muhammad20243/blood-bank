<!DOCTYPE html>
<html lang="ar">

<head>
    <title>تسجيل الدخول</title>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Favicon icon -->
    <link rel="icon" href="{{ asset('assets/assets/images/Screenshot 2025-04-22 133056 (1).png') }}"
        type="image/x-icon">

    <!-- Fontawesome icon -->
    <link rel="stylesheet" href="{{ asset('assets/assets/fonts/fontawesome/css/fontawesome-all.min.css') }}">

    <!-- Vendor CSS -->
    <link rel="stylesheet" href="{{ asset('assets/assets/css/style.css') }}">

    <style>
        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f5f5f5;
        }

        .card {
            display: flex;
            max-width: 900px;
            width: 100%;
            margin: 40px auto;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .card .row {
            flex-wrap: nowrap;
            width: 100%;
            margin: 0;
        }

        .card-body {
            padding: 30px 25px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            height: 100%;
        }

        .card img.left-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 12px 0 0 12px;
        }

        .btn {
            width: 60%;
        }

        input.form-control {
            padding: 6px 10px;
            font-size: 14px;
            height: 36px;
            width: 100%;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }

        #img {
            width: 35%;
            height: 70%;
        }

        @media (max-width: 768px) {
            .card {
                flex-direction: column;
                max-width: 95%;
            }

            .card .row {
                flex-direction: column;
            }

            .card img.left-img {
                border-radius: 12px 12px 0 0;
                height: 250px;
            }

            .card .row>div:first-child {
                display: none;
                /* إخفاء الصورة على الشاشات الصغيرة */
            }
        }
    </style>
</head>

<body>
    <div class="auth-wrapper">
        <div class="container">
            <div class="card">
                <div class="row no-gutters">
                    <div class="col-md-6">
                        <img src="{{ asset('assets/assets/images/AdobeStock_71654301_Preview.jpeg') }}" alt=""
                            class="left-img">
                    </div>
                    <div class="col-md-6">
                        <div class="card-body text-center">
                            <div class="mb-4">
                                <img src="{{ asset('assets/assets/images/Group 4.png') }}" alt="Logo" id="img"
                                    class="img-fluid mb-4">
                            </div>
                            <h3 class="mb-4">تسجيل الدخول</h3>

                            <form method="POST" action="{{ route('login') }}">
                                @csrf

                                <div class="input mb-3">
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        name="email" placeholder="البريد الإلكتروني" value="{{ old('email') }}"
                                        required autofocus>
                                    @error('email')
                                        <span class="invalid-feedback d-block"
                                            role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>

                                <div class="input mb-3">
                                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                                        name="password" placeholder="كلمة المرور" required>
                                    @error('password')
                                        <span class="invalid-feedback d-block"
                                            role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>

                                <div class="form-group text-end">
                                    <div class="checkbox checkbox-fill d-inline">
                                        <input type="checkbox" name="remember" id="remember"
                                            {{ old('remember') ? 'checked' : '' }}>
                                        <label for="remember" class="cr">حفظ بيانات الدخول</label>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-danger shadow-2 mb-4">تسجيل الدخول</button>
                            </form>

                            <p class="mb-0 text-muted">لا تملك حساب؟ <a href="{{ route('register') }}">إنشاء حساب
                                    جديد</a></p>
                            <p class="mb-0 text-muted">نسيت كلمة المرور؟ <a
                                    href="{{ route('password.request') }}">إعادة تعيين</a></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer">
                <p>Made with <i class="fas fa-heart"></i> by <a href="#" target="_blank">M.R</a></p>
            </div>
        </div>
    </div>

    <!-- Required Js -->
    <script src="{{ asset('assets/assets/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('assets/assets/js/popper.min.js') }}"></script>
    <script src="{{ asset('assets/assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <script>
        feather.replace();
    </script>
</body>

</html>
