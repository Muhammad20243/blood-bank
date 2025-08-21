@extends('layouts.master')

@section('css')
    <link href="{{ URL::asset('assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/plugins/fileuploads/css/fileupload.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('assets/plugins/fancyuploder/fancy_fileupload.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ URL::asset('assets/plugins/sumoselect/sumoselect-rtl.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/plugins/telephoneinput/telephoneinput-rtl.css') }}">
@endsection

@section('title')
    تعديل بيانات المتبرع
@stop

@section('page-header')
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">المتبرعون</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/
                    تعديل بيانات المتبرع</span>
            </div>
        </div>
    </div>
@endsection

@section('content')

    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>{{ session()->get('success') }}</strong>
            <button type="button" class="close" data-dismiss="alert" aria-label="إغلاق">&times;</button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-12 col-md-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('Donors_update', $User_Donors->id) }}" method="POST" autocomplete="off">
                        @csrf
                        @method('put')

                        <div class="row">
                            <div class="col">
                                <label for="name" class="control-label">الاسم</label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $User_Donors->name) }}" required>
                                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="col">
                                <label for="email" class="control-label">البريد الإلكتروني</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $User_Donors->email) }}" required>
                                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for="phone" class="control-label">رقم الجوال</label>
                                <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $User_Donors->phone) }}" required>
                                @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="col">
                                <label for="gov_id" class="control-label">المحافظة</label>
                                <select name="gov_id" id="gov_id" class="form-control SlectBox" required>
                                    <option value="" disabled>اختر المحافظة</option>
                                    @foreach ($govs as $gov)
                                        <option value="{{ $gov->id }}" {{ old('gov_id', $User_Donors->gov_id ?? null) == $gov->id ? 'selected' : '' }}>
                                            {{ $gov->name_ar }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('gov_id') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for="gender" class="control-label">الجنس</label>
                                <select name="gender" id="gender" class="form-control SlectBox" required>
                                    <option value="male" {{ old('gender', $User_Donors->gender) == 'male' ? 'selected' : '' }}>ذكر</option>
                                    <option value="female" {{ old('gender', $User_Donors->gender) == 'female' ? 'selected' : '' }}>أنثى</option>
                                </select>
                                @error('gender') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="col">
                                <label for="blood_type" class="control-label">فصيلة الدم</label>
                                {{-- Changed name to blood_type_id to match common database conventions and validation --}}
                                <select name="blood_type" id="blood_type" class="form-control SlectBox" required>
                                    <option value="" disabled>اختر فصيلة الدم</option>
                                    @foreach ($blood_types as $type)
                                        <option value="{{ $type->id }}" {{ old('blood_type', $User_Donors->blood_type_id ?? null) == $type->id ? 'selected' : '' }}>
                                            {{ $type->type }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('blood_type') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for="last_donation_date" class="control-label">تاريخ آخر تبرع</label>
                                <input type="date" class="form-control" id="last_donation_date" name="last_donation_date"
                                    value="{{ old('last_donation_date', $User_Donors->last_donation_date ? \Carbon\Carbon::parse($User_Donors->last_donation_date)->format('Y-m-d') : '') }}">
                                @error('last_donation_date') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>


                        </div>

                        {{-- Optional: Add password fields if you want to allow changing password --}}
                        <div class="row mt-3">
                            <div class="col">
                                <label for="password" class="control-label">كلمة المرور </label>
                                <input type="password" class="form-control" id="password" name="password">
                                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="col">
                                <label for="password_confirmation" class="control-label">تأكيد كلمة المرور</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-center">
                            <button type="submit" class="btn btn-primary">تحديث البيانات</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endsection

@section('js')
    <script src="{{ URL::asset('assets/plugins/select2/js/select2.min.js') }}"></script>
    <script src="{{ URL::asset('assets/js/select2.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/sumoselect/jquery.sumoselect.js') }}"></script>
@endsection
