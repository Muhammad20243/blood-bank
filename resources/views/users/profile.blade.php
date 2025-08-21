@extends('layouts.master')
@section('css')
    <style>
        .tab-content img {
            width: 20%;
        }
    </style>
@endsection
@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">
                    الرئيسية</h4>
                <span class="text-muted mt-1 tx-13 ml-2 mb-0">/ الملف الشخصي</span>
            </div>
        </div>
    </div>

    <!-- breadcrumb -->
@endsection
@section('content')
    <!-- row -->

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="إغلاق">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif


    <div class="row row-sm">
        <div class="col-lg-4">
            <div class="card mg-b-20">
                <div class="card-body">
                    <div class="pl-0">
                        <div class="main-profile-overview">
                            <div class="main-img-user profile-user">
                                <img alt="صورة المستخدم"
                                    src="{{ auth()->user()->profile_image ? asset('uploads/profile_images/' . auth()->user()->profile_image) : asset('assets/img/faces/6.jpg') }}">
                                <a class="fas fa-camera profile-edit" href="JavaScript:void(0);"></a>
                            </div>

                            <div class="d-flex justify-content-between mg-b-20">
                                <div>
                                    <h5 class="main-profile-name">{{ auth()->user()->name }}</h5>
                                    <p class="main-profile-name-text">
                                        @if (auth()->user()->role_as == 2)
                                            مسؤول المنصة
                                        @elseif (auth()->user()->role_as == 1)
                                            {{ auth()->user()->hospital->name }}
                                        @else
                                            مواطن
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <hr class="mg-y-30">
                            <label class="main-content-label tx-13 mg-b-20">البيانات الشخصية</label>
                            <div class="main-profile-social-list">

                                <!-- الاسم -->
                                <div class="media">
                                    <div class="media-icon bg-primary-transparent text-primary">
                                        <i class="mdi mdi-account"></i>
                                    </div>
                                    <div class="media-body">
                                        <span>الاسم</span>
                                        <p>{{ auth()->user()->name }}</p>
                                    </div>
                                </div>

                                <!-- الجوال -->
                                <div class="media">
                                    <div class="media-icon bg-success-transparent text-success">
                                        <i class="mdi mdi-phone"></i>
                                    </div>
                                    <div class="media-body">
                                        <span>الجوال</span>
                                        <p>{{ auth()->user()->phone }}</p>
                                    </div>
                                </div>

                                <!-- البريد الإلكتروني -->
                                <div class="media">
                                    <div class="media-icon bg-info-transparent text-info">
                                        <i class="mdi mdi-email"></i>
                                    </div>
                                    <div class="media-body">
                                        <span>الإيميل</span>
                                        <p>{{ auth()->user()->email }}</p>
                                    </div>
                                </div>

                                <!-- الجنس -->
                                <div class="media">
                                    <div class="media-icon bg-danger-transparent text-danger">
                                        <i class="mdi mdi-gender-male-female"></i>
                                    </div>
                                    <div class="media-body">
                                        <span>الجنس</span>
                                        <p>{{ auth()->user()->gender }}</p>
                                    </div>
                                </div>
                            </div>
                            <hr class="mg-y-30">

                            <!--skill bar-->
                        </div><!-- main-profile-overview -->
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="row row-sm">
                <div class="col-sm-12 col-xl-4 col-lg-12 col-md-12">
                    <div class="card ">
                        <div class="card-body">
                            <div class="counter-status d-flex md-mb-0">
                                <div class="counter-icon bg-primary-transparent">
                                    <i class="mdi mdi-account-group text-primary"></i> <!-- عدد الموظفين -->
                                </div>
                                <div class="ml-auto">
                                    <h5 class="tx-13">عدد الموظفين</h5>
                                    <h2 class="mb-0 tx-22 mb-1 mt-1">{{ $hospitalUsersCount }}</h2>
                                    <p class="text-muted mb-0 tx-11"><i
                                            class="mdi mdi-arrow-up-bold-circle text-success mr-1"></i>زيادة</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-12 col-xl-4 col-lg-12 col-md-12">
                    <div class="card ">
                        <div class="card-body">
                            <div class="counter-status d-flex md-mb-0">
                                <div class="counter-icon bg-danger-transparent">
                                    <i class="mdi mdi-blood-bag text-danger"></i> <!-- عدد طلبات الدم -->
                                </div>
                                <div class="ml-auto">
                                    <h5 class="tx-13">عدد طلبات الدم</h5>
                                    <h2 class="mb-0 tx-22 mb-1 mt-1">{{ $DonationRequestCount }}</h2>
                                    <p class="text-muted mb-0 tx-11"><i
                                            class="mdi mdi-arrow-up-bold-circle text-success mr-1"></i>زيادة</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-12 col-xl-4 col-lg-12 col-md-12">
                    <div class="card ">
                        <div class="card-body">
                            <div class="counter-status d-flex md-mb-0">
                                <div class="counter-icon bg-success-transparent">
                                    <i class="mdi mdi-heart text-success"></i> <!-- عدد المتبرعين -->
                                </div>
                                <div class="ml-auto">
                                    <h5 class="tx-13">عدد المتبرعين</h5>
                                    <h2 class="mb-0 tx-22 mb-1 mt-1">{{ $DonationCount }}</h2>
                                    <p class="text-muted mb-0 tx-11"><i
                                            class="mdi mdi-arrow-up-bold-circle text-success mr-1"></i>زيادة</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="tabs-menu">
                        <ul class="nav nav-tabs profile navtab-custom panel-tabs">
                            <li class="nav-item">
                                <a href="#settings" data-toggle="tab" class="nav-link active">الإعدادات</a>
                            </li>
                        </ul>
                    </div>

                    <div class="tab-content">
                        <div class="tab-pane active" id="settings">
                            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="form-group text-center">
                                    <label> </label><br>
                                    <div class="mb-3 text-center">
                                        <label for="profile_image" class="form-label d-block">صورة الملف الشخصي</label>

                                        <img id="previewImage"
                                            src="{{ auth()->user()->profile_image ? asset('uploads/profile_images/' . auth()->user()->profile_image) : asset('default-profile.png') }}"
                                            alt="Profile Image" class="rounded-circle mb-2"
                                            style="width: 120px; height: 120px; object-fit: cover;">

                                        <input type="file" name="profile_image" id="profile_image"
                                            class="form-control mt-2" accept="image/*">
                                    </div>

                                    <!-- الاسم -->
                                    <div class="form-group">
                                        <label for="name">الاسم الكامل</label>
                                        <input type="text" name="name" id="name" class="form-control"
                                            value="{{ auth()->user()->name }}">
                                    </div>

                                    <!-- الإيميل -->
                                    <div class="form-group">
                                        <label for="email">البريد الإلكتروني</label>
                                        <input type="email" name="email" id="email" class="form-control"
                                            value="{{ auth()->user()->email }}">
                                    </div>

                                    <!-- الجوال -->
                                    <div class="form-group">
                                        <label for="phone">رقم الجوال</label>
                                        <input type="text" name="phone" id="phone" class="form-control"
                                            value="{{ auth()->user()->phone }}">
                                    </div>

                                    <!-- الجنس -->
                                    <div class="form-group">
                                        <label for="gender">الجنس</label>
                                        <select name="gender" id="gender" class="form-control">
                                            <option value="ذكر"
                                                {{ auth()->user()->gender == 'ذكر' ? 'selected' : '' }}>ذكر
                                            </option>
                                            <option value="أنثى"
                                                {{ auth()->user()->gender == 'أنثى' ? 'selected' : '' }}>
                                                أنثى</option>
                                        </select>
                                    </div>


                                    <!-- فصيلة الدم -->


                                    <!-- المحافظة -->








                                    <!-- كلمة المرور -->
                                    <div class="form-group">
                                        <label for="password">كلمة المرور الجديدة (اختياري)</label>
                                        <input type="password" name="password" id="password" class="form-control"
                                            placeholder="اتركه فارغ إذا لم ترغب بتغييره">
                                    </div>
                                    <!-- تأكيد كلمة المرور -->
                                    <div class="form-group">
                                        <label for="password_confirmation">تأكيد كلمة المرور</label>
                                        <input type="password" name="password_confirmation" id="password_confirmation"
                                            class="form-control" placeholder="أعد كتابة كلمة المرور">
                                    </div>

                                    <button type="submit" class="btn btn-primary w-md">حفظ التعديلات</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- row closed -->
    </div>
    <!-- Container closed -->
    </div>
    <!-- main-content closed -->
@endsection
@section('js')

<script>
    document.getElementById('profile_image').addEventListener('change', function (e) {
        const file = e.target.files[0];
        const preview = document.getElementById('previewImage');

        if (file) {
            const reader = new FileReader();

            reader.onload = function (event) {
                preview.src = event.target.result;
            };

            reader.readAsDataURL(file);
        }
    });
</script>

@endsection
