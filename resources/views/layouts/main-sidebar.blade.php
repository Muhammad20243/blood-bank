<link rel="stylesheet" href="https://cdn.materialdesignicons.com/7.2.96/css/materialdesignicons.min.css">
<style>
    .app-sidebar {
        width: 250px;
        background: #fff;
        border-right: 1px solid #ddd;
        height: 100vh;
        overflow-y: auto;
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    .side-menu {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .side-item-category {
        padding: 12px 20px;
        font-weight: bold;
        color: #555;
        text-transform: uppercase;
        font-size: 12px;
        border-bottom: 1px solid #eee;
    }

    .side-menu__item {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        color: #333;
        text-decoration: none;
        cursor: pointer;
        gap: 10px;
        transition: background-color 0.2s;
    }

    .side-menu__item:hover {
        background-color: #f0f0f0;
        color: #d33;
    }

    .side-menu__icon {
        font-size: 20px;
        min-width: 24px;
    }

    .slide-menu {
        list-style: none;
        padding-left: 20px;
        display: none;
        /* مخفي بشكل افتراضي */
    }

    .slide:hover>.slide-menu,
    .slide.open>.slide-menu {
        display: block;
        /* تظهر عند المرور أو فتح القائمة */
    }

    .slide-item {
        padding: 8px 20px;
        display: block;
        color: #666;
        text-decoration: none;
        font-size: 14px;
    }

    .slide-item:hover {
        color: #d33;
    }

    .side-menu .slide.active .side-menu__label,
    .side-menu .slide.active .side-menu__icon الدقة: (0, 4, 0) {
        color: #E74C3C;
    }

    .side-menu .slide.active .side-menu__label,
    .side-menu .slide.active .side-menu__icon {
        color: #E74C3C;
    }

    .side-menu__item.active .side-menu__label {
        color: #E74C3C;
    }

    .app-sidebar .slide .side-menu__item.active::before {
        background-color: #E74C3C;
    }

    .sidenav-toggled.sidenav-toggled-open .app-sidebar .slide .side-menu__item.active::before {
        background-color: #E74C3C;

    }

    .side-menu__item.active .side-menu__icon,
    .side-menu__item:hover .side-menu__icon,
    .side-menu__item:focus .side-menu__icon {
        color: #E74C3C;
    }

    @media (min-width: 768px) {
        .app.sidebar-mini.sidenav-toggled-open .side-menu__label {
            white-space: nowrap;
            -webkit-box-flex: 1;
            -ms-flex: 1 1 auto;
            flex: 0 0 auto;
            opacity: 1;
            display: block !important;
            position: initial;
            font-size: 0.875rem;
            line-height: 1;
            vertical-align: middle;
            font-weight: 400;
        }

        .dataTables_paginate .page-item.active .page-link {
            background-color: #E74C3C;
        }
    }
</style>
<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
<aside class="app-sidebar sidebar-scroll">
    <div class="main-sidebar-header active">
        <a class="desktop-logo logo-light active" href="{{ url('/' . ($page = 'index')) }}"><img
                src="{{ URL::asset('Public_pages/images/Group 4.png') }}" class="main-logo" alt="logo"></a>
        <a class="desktop-logo logo-dark active" href="{{ url('/' . ($page = 'index')) }}"><img
                src="{{ URL::asset('Public_pages/images/Group 4.png') }}" class="main-logo dark-theme"
                alt="logo"></a>
        <a class="logo-icon mobile-logo icon-light active" href="{{ url('/' . ($page = 'index')) }}"><img
                src="{{ URL::asset('Public_pages/images/Group 4.png') }}" class="logo-icon" alt="logo"></a>
        <a class="logo-icon mobile-logo icon-dark active" href="{{ url('/' . ($page = 'index')) }}"><img
                src="{{ URL::asset('Public_pages/images/Group 4.png') }}" class="logo-icon dark-theme"
                alt="logo"></a>
    </div>
    <div class="main-sidemenu">
        <div class="app-sidebar__user clearfix">
            <div class="dropdown user-pro-body">
                <div class="">
                    <img alt="user-img" class="avatar avatar-xl brround"
                        src="{{ auth()->user()->profile_image
                            ? asset('uploads/profile_images/' . auth()->user()->profile_image)
                            : URL::asset('Public_pages/images/1111.png') }}">
                    <span class="avatar-status profile-status bg-green"></span>
                </div>
                <div class="user-info">
                    <h4 class="font-weight-semibold mt-3 mb-0">{{ auth()->user()->name }}</h4>
                    <span class="mb-0 text-muted">
                        @if (auth()->user()->role_as == 2)
                            مسؤول المنصة
                        @elseif (auth()->user()->role_as == 1)
                            {{ auth()->user()->hospital->name }}
                        @else
                            مواطن
                        @endif
                    </span>

                </div>
            </div>
        </div>

        <ul class="side-menu">

            <li class="side-item side-item-category">ادارة المستخدمين</li>

            <li class="">
                <a class="side-menu__item" href="{{ url('Super/dashboard/superadmin') }}">
                    <i class="mdi mdi-view-dashboard-outline side-menu__icon"></i>
                    <span class="side-menu__label">الرئيسية</span>
                </a>
            </li>
            @if (auth()->user()->role_as == 2)

                @can('قائمة المتبرعون')
                    <li class="slide">
                        <a class="side-menu__item" data-toggle="slide" href="#">
                            <i class="mdi mdi-account-group-outline side-menu__icon"></i>
                            <span class="side-menu__label">المتبرعون</span>
                            <i class="angle fe fe-chevron-down"></i>
                        </a>
                        <ul class="slide-menu">

                            @can('عرض متبرعون')
                                <li><a class="slide-item" href="{{ url('Super/dashboard/Donors') }}">متبرعون</a></li>
                            @endcan

                        </ul>
                    </li>
                @endcan

            @else
                <li class="slide">
                    <a class="side-menu__item" data-toggle="slide" href="#">
                        <i class="mdi mdi-account-group-outline side-menu__icon"></i>
                        <span class="side-menu__label">المتبرعون</span>
                        <i class="angle fe fe-chevron-down"></i>
                    </a>
                    <ul class="slide-menu">
                        <li><a class="slide-item" href="{{ url('admin/dashboard/Donors') }}">متبرعون</a></li>
                    </ul>
                </li>
            @endif


            @if (auth()->user()->role_as == 2)
                @can('قائمة المستشفيات')
                    <li class="slide">
                        <a class="side-menu__item" data-toggle="slide" href="#">
                            <i class="mdi mdi-hospital-building side-menu__icon"></i>
                            <span class="side-menu__label">قائمة المستشفيات</span>
                            <i class="angle fe fe-chevron-down"></i>
                        </a>
                        <ul class="slide-menu">
                            @can('اضافة مستشفى')
                                <li><a class="slide-item" href="{{ url('Super/dashboard/Create_Hospital') }}">اضافة مستشفى</a>
                                </li>
                            @endcan
                            @can('طاقم مستشفيات')
                                <li><a class="slide-item" href="{{ url('Super/dashboard/Hospital_Staff') }}">طاقم مستشفيات</a>
                                </li>
                            @endcan
                            @can('عرض مستشفى')
                                <li><a class="slide-item" href="{{ url('Super/dashboard/Hospital') }}">مستشفيات</a>
                                </li>
                            @endcan

                        </ul>
                    </li>
                @endcan
            @else
            @endif


            @can('ادار المستخدمين')
                <li class="slide">
                    <a class="side-menu__item" data-toggle="slide" href="#">
                        <i class="mdi mdi-shield-account-outline side-menu__icon"></i>
                        <span class="side-menu__label">ادارت المستخدمين</span>
                        <i class="angle fe fe-chevron-down"></i>
                    </a>
                    <ul class="slide-menu">
                        @can('عرض مستخدم')
                            <li><a class="slide-item" href="{{ url('users') }}">المستخدمين</a></li>
                        @endcan
                        @can('عرض صلاحية')
                            <li><a class="slide-item" href="{{ url('roles') }}">الصلاحيات</a></li>
                        @endcan

                    </ul>
                </li>
            @endcan


            <li class="side-item side-item-category">العمليات</li>

            @if (auth()->user()->role_as == 1)
                @can('طلبات الدم')
                    <li class="slide">
                        <a class="side-menu__item" data-toggle="slide" href="#">
                            <i class="mdi mdi-blood-bag side-menu__icon"></i>
                            <span class="side-menu__label">طلبات الدم</span>
                            <i class="angle fe fe-chevron-down"></i>
                        </a>
                        <ul class="slide-menu">
                            @can('انشاء طلب')
                                <li><a class="slide-item" href="{{ url('admin/dashboard/Blood_request') }}">طلب دم</a></li>
                            @endcan
                            @can('عرض طلب')
                                <li><a class="slide-item" href="{{ url('admin/dashboard/Active_donation_requests') }}">طلبات
                                        الدم</a>
                                </li>
                            @endcan

                        </ul>
                    </li>
                @endcan
            @else
                @can('عرض طلب')
                    <li class="">
                        <a class="side-menu__item" href="{{ url('Super/dashboard/BloodRequestsAll') }}">
                            <i class="mdi mdi-blood-bag side-menu__icon"></i>
                            <span class="side-menu__label">طلبات الدم</span>
                        </a>
                    </li>
                @endcan
            @endif

            @if (auth()->user()->role_as == 1)
                @can('عرض التبرعات')
                    <li class="">
                        <a class="side-menu__item" href="{{ url('admin/dashboard/BDA') }}">
                            <i class="mdi mdi-heart-pulse side-menu__icon"></i>
                            <span class="side-menu__label">التبرعات دم</span>
                        </a>
                    </li>
                @endcan
        </ul>
    @else
        @can('عرض التبرعات')
            <li class="">
                <a class="side-menu__item" href="{{ url('Super/dashboard/BDA') }}">
                    <i class="mdi mdi-heart-pulse side-menu__icon"></i>
                    <span class="side-menu__label">التبرعات دم</span>
                </a>
            </li>
        @endcan

        </ul>
        @endif

        <br><br>
    </div>
</aside>
<script>
    document.querySelectorAll('.slide > a.side-menu__item').forEach(item => {
        item.addEventListener('click', e => {
            e.preventDefault();
            const parent = item.parentElement;
            parent.classList.toggle('open');
        });
    });
</script>
