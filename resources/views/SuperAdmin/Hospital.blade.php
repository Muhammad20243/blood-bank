@extends('layouts.master')
@section('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <style>
        /* تنسيق البطاقات الإحصائية */
        .stats-cards {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            margin-bottom: 30px;
        }

        .stats-cards .card {
            background-color: #fff;
            color: #333;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            padding: 25px 20px;
            flex: 1 1 220px;
            max-width: 280px;
            text-align: center;
            transition: transform 0.3s ease;
            cursor: default;
        }

        .stats-cards .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(231, 76, 60, 0.3);
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 15px;
        }

        .card-icon {
            font-size: 28px;
            color: #E74C3C;
        }

        .card-title {
            font-weight: 700;
            font-size: 18px;
            color: #E74C3C;
        }

        .card-value {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .card-change {
            font-weight: 600;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .card-change.positive {
            color: #27ae60;
            /* أخضر */
        }

        .card-change.negative {
            color: #c0392b;
            /* أحمر غامق */
        }

        /* تنسيق قسم الرسوم البيانية */
        .charts {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
            padding: 20px;
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
        }

        .chart-container {
            flex: 1 1 45%;
            background-color: #fefefe;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.06);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-width: 300px;
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .chart-title {
            font-size: 20px;
            font-weight: 700;
            color: #E74C3C;
        }

        .chart-actions .btn {
            background-color: #E74C3C;
            color: #fff;
            border: none;
            padding: 6px 14px;
            border-radius: 5px;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .chart-actions .btn:hover {
            background-color: #c0392b;
        }

        .chart-actions .btn i {
            font-size: 14px;
        }

        canvas {
            border-radius: 12px;
            background-color: #fff;
            box-shadow: inset 0 2px 6px rgba(0, 0, 0, 0.05);
            max-height: 350px;
        }

        /* أزرار صغيرة */
        .btn-secondary.btn-sm {
            padding: 5px 10px;
        }

        .loader-img {
            width: 50px;
            height: 50px;
            background-image: url('http://127.0.0.1:8000/assets/img/loader.svg');
            background-color: red;
            /* لا يؤثر على لون SVG */
            mask: url('http://127.0.0.1:8000/assets/img/loader.svg') no-repeat center;
            -webkit-mask: url('http://127.0.0.1:8000/assets/img/loader.svg') no-repeat center;
            background-color: red;
        }
    </style>
@endsection
@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">المستشفيات</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ قائمة
                    المشتشفيات</span>
            </div>
        </div>
    </div>

    <!-- breadcrumb -->
@endsection

@section('content')
    <!-- row -->
    <div class="row">



    </div>
    <!-- row closed -->

    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>{{ session('success') }}</strong>
            <button type="button" class="close" data-dismiss="alert" aria-label="إغلاق">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    @if (session()->has('destroy'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>{{ session('destroy') }}</strong>
            <button type="button" class="close" data-dismiss="alert" aria-label="إغلاق">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif


    <div class="col-xl-12">
        <div class="card mg-b-20">
            <div class="card-header pb-0">

                {{-- <a href="{{ route('create_Hospital') }}" class="modal-effect btn btn-sm btn-primary" style="color:white"><i
										class="fas fa-plus"></i>&nbsp;اضافة مستشفى/a>
 --}}

                {{-- <a class="modal-effect btn btn-sm btn-primary" href="{{ route('Hospitalss_export') }}" style="color:white"><i
                        class="fas fa-file-download"></i>&nbsp;تصدير اكسيل</a> --}}


            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example1" class="table key-buttons text-md-nowrap"
                        data-page-length='50'style="text-align: center">
                        <thead>
                            <tr>
                                <th class="border-bottom-0">#</th>
                                <th class="border-bottom-0">الاسم</th>
                                <th class="border-bottom-0">المحافظة</th>
                                <th class="border-bottom-0">العنوان</th>
                                <th class="border-bottom-0">رقم الاتصال</th>
                                <th class="border-bottom-0">موثق</th>
                                <th class="border-bottom-0">العمليات</th>
                            </tr>
                        </thead>

                        <tbody>
                            @php
                                $i = 0;
                            @endphp
                            @foreach ($Hospitals as $Hospitals)
                                @php
                                    $i++;
                                @endphp
                                <tr>
                                    <td>{{ $i }}</td>
                                    <td>{{ $Hospitals->name }} </td>
                                    <td>{{ $Hospitals->gov->name_ar }}</td>
                                    <td>{{ $Hospitals->address }}</td>
                                    {{-- <td><a
														href="{{ url('/Hospitalss/Details') }}/{{ $Hospitals->id }}">{{ $Hospitals->HospitalsSection->section_name }}</a>
												</td> --}}
                                    <td>{{ $Hospitals->contact_number }}</td>

                                    <td>
                                        @if ($Hospitals->verified == 0)
                                            <span class="text-danger">لم يتم التحقق منها</span>
                                        @elseif($Hospitals->verified == 1)
                                            <span class="text-success">تم التحقق منها</span>
                                        @else
                                            <span class="text-warning">!!خطاء</span>
                                        @endif

                                    </td>

                                    <td>
                                        <div class="dropdown">
                                            <button aria-expanded="false" aria-haspopup="true"
                                                class="btn ripple btn-primary btn-sm" data-toggle="dropdown"
                                                type="button">العمليات<i class="fas fa-caret-down ml-1"></i></button>
                                            <div class="dropdown-menu tx-13">
                                                <a class="dropdown-item"
                                                    href="{{ url('Super/hospitals/edit') }}/{{ $Hospitals->id }}">
                                                    <i class="fas fa-edit text-primary"></i>&nbsp;&nbsp;تعديل مستشفى
                                                </a>
                                                <a class="dropdown-item" href="#"
                                                    data-Hospitals_id="{{ $Hospitals->id }}" data-toggle="modal"
                                                    data-target="#delete_Hospitals"><i
                                                        class="text-danger fas fa-trash-alt"></i>&nbsp;&nbsp;حذف
                                                    المستشفى</a>

                                                <a class="dropdown-item"
                                                    href="{{ url('Super/dashboard/Hospital_Staff/' . $Hospitals->id) }}">
                                                    <i class="fas fa-hospital text-success"></i>&nbsp;&nbsp;طاقم المستشفى
                                                </a>

                                            </div>
                                        </div>

                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- مودال الحذف -->
    <div class="modal fade" id="delete_Hospitals" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form method="POST" action="{{ route('hospitals_destroy', 0) }}" id="deleteForm">
                @csrf
                @method('DELETE')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">حذف المستشفى</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        هل أنت متأكد من حذف هذا المستشفى؟
                        <input type="hidden" name="hospital_id" id="hospital_id" value="">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-danger">تأكيد الحذف</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    </div>
    <!-- Container closed -->

    </div>
    <!-- main-content closed -->
@endsection
@section('js')
    <script>
        $('#delete_Hospitals').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget)
            var hospital_id = button.data('hospitals_id')
            var modal = $(this)
            modal.find('#hospital_id').val(hospital_id)
            let form = modal.find('form')
            let action = form.attr('action').replace(/\/\d+$/, '/' + hospital_id)
            form.attr('action', action)
        })
    </script>
    <!-- Internal Data tables -->
    <script src="{{ URL::asset('assets/plugins/datatable/js/jquery.dataTables.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.bootstrap4.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ URL::asset('assets/js/table-data.js') }}"></script>
@endsection
