@extends('layouts.master')

@section('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <style>
        label {
            font-weight: bold;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(231, 76, 60, 0.25);
            border-color: #e74c3c;
        }
    </style>
@endsection

@section('page-header')
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">المستخدمين</h4>
                <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ إضافة مستخدم</span>
            </div>
        </div>
    </div>
@endsection

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <div class="col-lg-12 col-md-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('store_Staff') }}" method="POST">
                        @csrf

                        <div class="row">
                            <!-- الاسم -->
                            <div class="col-md-6 mb-3">
                                <label for="name">الاسم</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>

                            <!-- البريد -->
                            <div class="col-md-6 mb-3">
                                <label for="email">البريد الإلكتروني</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>

                            <!-- كلمة المرور -->
                            <div class="col-md-6 mb-3">
                                <label for="password">كلمة المرور</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <!-- تأكيد كلمة المرور -->
                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation">تأكيد كلمة المرور</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>


                            <!-- الهاتف -->
                            <div class="col-md-6 mb-3">
                                <label for="phone">رقم الهاتف</label>
                                <input type="text" name="phone" class="form-control">
                            </div>


                            <!-- الجنس -->
                            <div class="col-md-6 mb-3">
                                <label for="gender">الجنس</label>
                                <select name="gender" class="form-control" required>
                                    <option value="ذكر">ذكر</option>
                                    <option value="أنثى">أنثى</option>
                                </select>
                            </div>

                            <!-- الحالة -->
                            <div class="col-md-6 mb-3">
                                <label for="Status">الحالة</label>
                                <select name="Status" class="form-control">
                                    <option value="مفعل">مفعل</option>
                                    <option value="غير مفعل">غير مفعل</option>
                                </select>
                            </div>

                            <!-- المحافظة -->
                            <div class="col-md-6 mb-3">
                                <label for="gov_id">المحافظة</label>
                                <select name="gov_id" class="form-control">
                                    @foreach ($governorates as $gov)
                                        <option value="{{ $gov->id }}">{{ $gov->name_ar }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-12 mb-6">
                                <label class="form-label">صلاحية المستخدم</label>
                                {!! Form::select(
                                    'roles_name[]',
                                    $roles->pluck('name', 'name'),
                                    [],
                                    ['class' => 'form-control', 'multiple' => true],
                                ) !!}
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <button class="btn btn-primary" type="submit">حفظ المستخدم</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.querySelector('form');
            const password = document.querySelector('input[name="password"]');
            const confirmPassword = document.querySelector('input[name="password_confirmation"]');

            form.addEventListener('submit', function(e) {
                if (password.value !== confirmPassword.value) {
                    e.preventDefault(); // منع إرسال النموذج
                    alert('كلمة المرور وتأكيدها غير متطابقتين');
                    confirmPassword.focus();
                }
            });
        });
    </script>
@endsection
