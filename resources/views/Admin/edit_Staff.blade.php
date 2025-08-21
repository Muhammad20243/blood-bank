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
                <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ تعديل مستخدم</span>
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
                    <form action="{{ route('update_Staff', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>الاسم</label>
                                <input type="text" name="name" value="{{ $user->name }}" class="form-control"
                                    required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>البريد الإلكتروني</label>
                                <input type="email" name="email" value="{{ $user->email }}" class="form-control"
                                    required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>رقم الهاتف</label>
                                <input type="text" name="phone" value="{{ $user->phone }}" class="form-control">
                            </div>



                            <div class="col-md-6 mb-3">
                                <label>الجنس</label>
                                <select name="gender" class="form-control" required>
                                    <option value="ذكر" {{ $user->gender == 'ذكر' ? 'selected' : '' }}>ذكر</option>
                                    <option value="أنثى" {{ $user->gender == 'أنثى' ? 'selected' : '' }}>أنثى</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>الحالة</label>
                                <select name="Status" class="form-control">
                                    <option value="مفعل" {{ $user->Status == 'مفعل' ? 'selected' : '' }}>مفعل</option>
                                    <option value="غير مفعل" {{ $user->Status == 'غير مفعل' ? 'selected' : '' }}>غير مفعل
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>المحافظة</label>
                                <select name="gov_id" class="form-control">
                                    @foreach ($governorates as $gov)
                                        <option value="{{ $gov->id }}"
                                            {{ $user->gov_id == $gov->id ? 'selected' : '' }}>
                                            {{ $gov->name_ar }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-12 mb-6">
                                <label>صلاحية المستخدم</label>
                                {!! Form::select(
                                    'roles_name[]',
                                    $roles->pluck('name', 'name'),
                                    is_string($user->roles_name) ? json_decode($user->roles_name, true) : $user->roles_name,
                                    ['class' => 'form-control', 'multiple' => true],
                                ) !!}

                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <button class="btn btn-primary" type="submit">تحديث المستخدم</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
