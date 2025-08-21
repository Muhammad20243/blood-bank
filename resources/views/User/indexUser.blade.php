<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>الملف الشخصي</title>

    {{-- <link href="https://fonts.googleapis.com/css2?family=Tajawal&display=swap" rel="stylesheet" /> --}}
    <link href="https://fonts.googleapis.com/css2?family=Cairo&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="{{ asset('assets/css/pages/style.css') }}" rel="stylesheet" />
    <style>
        .drop-logo-wrapper {
            width: 50px;
            height: 60px;
            background-color: white;
            border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%;
            /* شكل بيضاوي مائل */
            position: relative;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            display: flex;
            justify-content: center;
            align-items: center;
            transition: transform 0.3s ease;
            overflow: hidden;
        }

        .drop-logo-wrapper::after {
            content: '';
            position: absolute;
            top: -35%;
            left: 50%;
            transform: translateX(-50%);
            width: 30%;
            height: 30%;
            background-color: white;
            border-radius: 50%;
        }

        .drop-logo-wrapper:hover {
            transform: scale(1.05);
        }

        .drop-logo {
            width: 65%;
            height: auto;
            z-index: 2;
        }

        .drop-logo {
            width: 100%;
            /* تكبير الصورة لملء العنصر */
            height: auto;
            /* يحافظ على نسبة العرض والارتفاع */
            object-fit: contain;
            /* يجعل الصورة تناسب الصندوق */
        }

        .notification-wrapper {
            position: relative;
            margin-left: 20px;
            cursor: pointer;
        }

        #notificationIcon {
            color: #ffffff;
            transition: transform 0.3s ease;
            position: relative;
        }

        #notificationIcon:hover {
            transform: scale(1.2);
        }

        .notif-dot {
            position: absolute;
            top: -5px;
            right: -6px;
            width: 10px;
            height: 10px;
            background-color: red;
            border-radius: 50%;
            border: 2px solid white;
        }

        .notification-dropdown {
            display: none;
            position: absolute;
            top: 130%;
            right: 0;
            background-color: #fff;
            border-radius: 10px;
            width: 300px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
            z-index: 999;
            padding: 15px;
            font-family: 'Cairo', sans-serif;
        }

        .notification-dropdown.show {
            display: block;
        }

        .notification-dropdown h4 {
            margin-bottom: 10px;
            font-size: 16px;
            font-weight: bold;
            color: #dc3545;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
        }

        .notification-dropdown ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .notification-dropdown ul li {
            padding: 10px;
            border-bottom: 1px solid #f1f1f1;
            font-size: 14px;
            transition: background 0.3s ease;
        }

        .notification-dropdown ul li a {
            color: #333;
            text-decoration: none;
            display: block;
        }

        .notification-dropdown ul li:hover {
            background-color: #f9f9f9;
        }

        .notification-dropdown ul li:hover a {
            color: #000;
        }

        .notification-dropdown .view-all {
            display: block;
            margin-top: 10px;
            text-align: center;
            color: #007bff;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s ease;
        }

        .notification-dropdown .view-all:hover {
            color: #0056b3;
        }


        /* Footer */
        .footer {
            background: #E74C3C;
            color: white;
            display: flex;
            justify-content: space-around;
            padding: 0.2rem;
            font-size: 0.7rem;
            flex-wrap: wrap;
        }

        .footer div {
            max-width: 200px;
        }

        .profile-logout-item {
            display: flex;
            align-items: center;
            padding: 10px 12px;
            color: #dc3545;
            font-weight: bold;
            font-size: 15px;
            text-decoration: none;
            border-radius: 6px;
            transition: background 0.3s ease, color 0.3s ease;
        }

        .profile-logout-item i {
            margin-left: 8px;
            font-size: 16px;
        }

        .profile-logout-item:hover {
            background-color: #f8d7da;
            color: #c82333;
        }

        .btn {
            cursor: pointer;
            transition: background-color 0.3s ease, box-shadow 0.2s ease;
        }

        .btn:hover,
        .btn:focus {
            box-shadow: 0 0 8px rgba(220, 53, 69, 0.6);
            outline: none;
        }
    </style>

    <style>
        body {
            overflow-x: hidden;
        }

        .notification-wrapper,
        .profile-wrapper {
            position: relative;
        }

        .notification-dropdown,
        .profile-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 10px);
            right: -100px;
            font-family: 'Cairo', sans-serif;
            font-size: 14px;
            color: #333;
            background: #fff;
            border: 1px solid #ddd;
            padding: 15px;
            z-index: 100;
            width: 260px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .notification-dropdown.show,
        .profile-dropdown.show {
            display: block;
        }

        @media (max-width: 500px) {

            .notification-dropdown,
            .profile-dropdown {
                width: 90vw;
                right: 5vw;
            }
        }

        /* تعديل input وزر التعديل */
        #editForm {
            display: none;
        }

        #editForm .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        #editForm .info-row input {
            width: 60%;
            max-width: 300px;
            padding: 8px 12px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-family: 'Cairo', sans-serif;
            box-sizing: border-box;
            background-color: #f9f9f9;
        }

        .edit-btn {
            padding: 8px 16px;
            font-size: 14px;
            font-family: 'Cairo', sans-serif;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
            margin-top: 10px;
            margin-right: 10px;
            display: inline-block;
        }

        .edit-btn:hover {
            opacity: 0.9;
        }

        .card {
            min-height: 300px;
        }

        /* زر تسجيل الخروج داخل القائمة المنسدلة */
        .profile-dropdown form button {
            background: transparent;
            border: none;
            color: #E74C3C;
            cursor: pointer;
            padding: 0;
            font-size: 14px;
            font-family: 'Cairo', sans-serif;
        }

        .profile-dropdown form button i {
            margin-left: 6px;
        }

        .info-row select {
            width: 60%;
            max-width: 300px;
            padding: 8px 12px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-family: 'Cairo', sans-serif;
            background-color: #f9f9f9;
        }
    </style>

    {{-- <link href="{{ asset('Public_pages/style.css') }}" rel="stylesheet"> --}}
</head>

<body>

    <header>
        <div class="header-left">
            <a href="{{ url('/') }}" class="drop-logo-wrapper">
                <img src="{{ URL::asset('Public_pages/images/Group 4.png') }}" alt="logo" class="drop-logo">
            </a>

        </div>
        <div class="header-right">
            <!-- أيقونة الإشعارات -->
            <div class="notification-wrapper">
                <i class="fa-regular fa-bell fa-lg" id="notificationIcon">
                    <span class="notif-dot"></span>
                </i>
                <div class="notification-dropdown" id="notificationDropdown">
                    <h4>الإشعارات الجديدة</h4>
                    <ul>
                        @foreach (Auth::User()->unreadNotifications as $notification)
                            <li>
                                <a href="{{ route('Notifications_user', $notification->data['donationRequest_id']) }}">
                                    <strong style="color: #009908">طلب تبرع بدم</strong><br>
                                    <span
                                        style="font-size: 13px; color: #555;">{{ $notification->data['name_hospital'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    <a href="" class="view-all">عرض كل الإشعارات</a>
                </div>
            </div>


            <!-- أيقونة البروفايل -->
            <div class="profile-wrapper">
                <img src="{{ asset('Public_pages/images/img.jpg') }}" alt="صورة المتبرع" id="profileIcon" />
                <div class="profile-dropdown" id="profileDropdown">
                    @if ($donor)
                        <h3>{{ $donor->name ?? 'غير معروف' }}</h3>
                        <p><strong>رقم الهاتف:</strong> {{ $donor->phone ?? 'غير متوفر' }}</p>
                        <p><strong>البريد الإلكتروني:</strong> {{ $donor->email ?? 'غير متوفر' }}</p>
                        <p><strong>فصيلة الدم:</strong> {{ $donor->bloodType->type ?? 'غير معروف' }}</p>
                    @else
                        <p>لم يتم العثور على معلومات المتبرع.</p>
                    @endif
                    {{-- <a href="{{ route('logout') }}" class="logout-btn">تسجيل خروج</a> --}}

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a href="{{ route('logout') }}" class="profile-logout-item"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                            <i class="fas fa-sign-out-alt"></i> تسجيل خروج
                        </a>
                    </form>



                </div>

            </div>
        </div>
    </header>

    <div class="container">
        {{-- المعلومات الشخصية --}}
        @if ($donor)
            <div class="card" id="profileCard">
                <h3>المعلومات الشخصية</h3>

                <form id="editForm" action="{{ route('user_update', $donor->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="info-row">
                        <span>الاسم:</span>
                        <input type="text" name="name" value="{{ $donor->name }}">
                    </div>
                    <div class="info-row">
                        <span>رقم الهاتف:</span>
                        <input type="text" name="phone" value="{{ $donor->phone }}">
                    </div>
                    <div class="info-row">
                        <span>البريد الإلكتروني:</span>
                        <input type="email" name="email" value="{{ $donor->email }}">
                    </div>
                    <div class="info-row">
                        <span>الجنس:</span>
                        <select name="gender">
                            <option value="male" {{ $donor->gender == 'male' ? 'selected' : '' }}>ذكر</option>
                            <option value="female" {{ $donor->gender == 'female' ? 'selected' : '' }}>أنثى</option>
                        </select>
                    </div>

                    <div class="info-row">
                        <span>فصيلة الدم:</span>
                        <select name="blood_type">
                            @php
                                $bloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
                            @endphp
                            @foreach ($bloodTypes as $type)
                                <option value="{{ $type }}"
                                    {{ ($donor->bloodType->type ?? '') == $type ? 'selected' : '' }}>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="info-row">
                        <span>العنوان:</span>
                        <select name="address">
                            @foreach ($governorates as $gov)
                                <option value="{{ $gov->name_ar }}"
                                    {{ ($donor->gov->name_ar ?? '') == $gov->name_ar ? 'selected' : '' }}>
                                    {{ $gov->name_ar }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="edit-btn" style="background-color: #2ecc71;">حفظ التعديل</button>
                    <button type="button" class="edit-btn" style="background-color: #e74c3c;"
                        onclick="cancelEdit()">إلغاء</button>
                </form>

                <div id="displayInfo">
                    <div class="info-row"><span>الاسم:</span> {{ $donor->name }}</div>
                    <div class="info-row"><span>رقم الهاتف:</span> {{ $donor->phone }}</div>
                    <div class="info-row"><span>البريد الإلكتروني:</span> {{ $donor->email }}</div>
                    <div class="info-row"><span>الجنس:</span> {{ $donor->gender }}</div>
                    <div class="info-row"><span>فصيلة الدم:</span> {{ $donor->bloodType->type ?? 'غير معروف' }}</div>
                    <div class="info-row"><span>العنوان:</span> {{ $donor->gov->name_ar ?? 'غير معروف' }}</div>
                    <a href="javascript:void(0)" class="edit-btn" style="background-color:#E74C3C;"
                        onclick="enableEdit()">تعديل المعلومات</a>
                </div>
            </div>
        @else
            <div class="card">
                <h3>المعلومات الشخصية</h3>
                <p>لم يتم العثور على بيانات المتبرع.</p>
            </div>
        @endif

        {{-- آخر عملية تبرع --}}
        <div class="card">
            @if ($lastDonation)
                <h3>آخر عملية تبرع</h3>
                <div class="info-row"><span>التاريخ:</span> {{ $lastDonation->date }}</div>
                <div class="info-row"><span>نوع التبرع:</span>دم كامل</div>
                <div class="info-row"><span>المستشفى:</span> {{ $lastDonation->hospital->name }}</div>
            @else
                <p>لا يوجد تبرعات حتى الآن.</p>
            @endif
        </div>

        {{-- الإحصائيات --}}
        <div class="card">
            <h3>إحصائيات</h3>
            <div class="stats">
                <div class="stat-box">
                    <div style="font-size: 24px; font-weight: bold;">{{ $donor_count }}</div>
                    مرات التبرع
                </div>
                <div class="stat-box">
                    <div style="font-size: 24px; font-weight: bold;">{{ $hospitalsDonatedTo }}</div>
                    <p>تبرع المستخدم في مستشفى مختلف.</p>

                </div>
                <div class="stat-box">
                    <div style="font-size: 24px; font-weight: bold;">
                        @if ($daysSinceLastDonation !== null)
                            <p>مر {{ $daysSinceLastDonation }} يوم على آخر تبرع.</p>
                        @else
                            <p>لا يوجد تبرعات سابقة.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        {{-- الطلبات --}}
        <div class="card p-3 shadow-sm rounded-3 mt-4">
            <h3 class="mb-3">طلبات التبرع المستلمة</h3>
            <table class="table table-striped table-hover text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>التاريخ</th>
                        <th>الجهة الطالبة</th>
                        <th>الفصيلة المطلوبة</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($donations as $donation)
                        <tr>
                            <td>{{ $donation->date }}</td>
                            <td>{{ $donation->donationRequest->hospital->name ?? 'غير معروف' }}</td>
                            <td>O+</td>
                            <td>
                                @if ($donation->created_at <= now())
                                    <span class="badge bg-success">تم التبرع</span>
                                @else
                                    <span class="badge bg-warning text-dark">جاري التنسيق</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-muted">لا توجد طلبات تبرع مسجلة</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>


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

    <script>
        const profileIcon = document.getElementById('profileIcon');
        const profileDropdown = document.getElementById('profileDropdown');
        const notificationIcon = document.getElementById('notificationIcon');
        const notificationDropdown = document.getElementById('notificationDropdown');

        document.addEventListener("click", function(e) {
            const isNotifClick = notificationIcon.contains(e.target);
            const isProfileClick = profileIcon.contains(e.target);

            if (isNotifClick) {
                notificationDropdown.classList.toggle("show");
                profileDropdown.classList.remove("show");
            } else if (!notificationDropdown.contains(e.target)) {
                notificationDropdown.classList.remove("show");
            }

            if (isProfileClick) {
                profileDropdown.classList.toggle("show");
                notificationDropdown.classList.remove("show");
            } else if (!profileDropdown.contains(e.target)) {
                profileDropdown.classList.remove("show");
            }
        });

        function enableEdit() {
            document.getElementById('editForm').style.display = 'block';
            document.getElementById('displayInfo').style.display = 'none';
        }

        function cancelEdit() {
            document.getElementById('editForm').style.display = 'none';
            document.getElementById('displayInfo').style.display = 'block';
        }
    </script>
    <script src="{{ asset('assets/js/js.js') }}"></script>




</body>

</html>
