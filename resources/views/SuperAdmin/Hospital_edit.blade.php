@extends('layouts.master')

@section('css')
    <link href="{{ URL::asset('assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL::asset('assets/plugins/sumoselect/sumoselect-rtl.css') }}">
@endsection

@section('title')
    تعديل مستشفى
@stop

@section('page-header')
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">المستشفيات</h4>
                <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ تعديل مستشفى</span>
            </div>
        </div>
    </div>
@endsection

@section('content')

    @if (session()->has('Update'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>{{ session('Update') }}</strong>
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
                    <form action="{{ route('hospitals_update', $hospital->id) }}" method="POST" autocomplete="off">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col">
                                <label for="name" class="control-label">اسم المستشفى</label>
                                <input type="text" class="form-control" name="name"
                                    value="{{ old('name', $hospital->name) }}" required>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for="contact_number" class="control-label">رقم التواصل</label>
                                <input type="text" class="form-control" name="contact_number"
                                    value="{{ old('contact_number', $hospital->contact_number) }}" required>
                            </div>

                            <div class="col">
                                <label for="address" class="control-label">العنوان</label>
                                <input type="text" class="form-control" name="address"
                                    value="{{ old('address', $hospital->address) }}" required>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for="gov_id" class="control-label">المحافظة</label>
                                <select name="gov_id" class="form-control SlectBox" required>
                                    <option disabled>اختر المحافظة</option>
                                    @foreach ($govs as $gov)
                                        <option value="{{ $gov->id }}"
                                            {{ $hospital->gov_id == $gov->id ? 'selected' : '' }}>
                                            {{ $gov->name_ar }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col">
                                <label for="verified" class="control-label">حالة التحقق</label>
                                <select name="verified" class="form-control">
                                    <option value="0" {{ $hospital->verified == 0 ? 'selected' : '' }}>غير محقق</option>
                                    <option value="1" {{ $hospital->verified == 1 ? 'selected' : '' }}>تم التحقق</option>
                                </select>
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
