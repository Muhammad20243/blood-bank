@extends('layouts.master')

@section('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <style>
        /* التنسيقات كما أرسلتها بدون تعديل */
        /* ... نسخ نفس الـ CSS السابق ... */
    </style>
@endsection

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">طلبات دم</h4>
                <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ طلبات الدم</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection

@section('content')
    <!-- رسائل التنبيه -->
    <div class="row">
        @if (session('success'))
            <div class="alert alert-danger">
                {{ session('success') }}
            </div>
        @endif

        @if (session('success_2'))
            <div class="alert alert-success">
                {{ session('success_2') }}
            </div>
        @endif
    </div>


    <!-- جدول الطلبات -->
    <div class="col-xl-12">
        <div class="card mg-b-20">
            <div class="card-header pb-0">
                {{-- روابط إضافية مثل زر إضافة مستشفى أو تصدير --}}
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example1" class="table key-buttons text-md-nowrap" data-page-length='50' style="text-align: center">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>المستشفى</th>
                                <th>المحافظة</th>
                                <th>فصيلة الدم</th>
                                <th>الكمية المطلوبة</th>
                                <th>الوصف</th>
                                <th>تاريخ التبرع</th>
                                <th>عاجل؟</th>
                                <th>تاريخ الإنشاء</th>
                                <th>العمليات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i = 0; @endphp
                            @foreach ($Active_donation_requests as $Active_donation_request)
                                <tr>
                                    <td>{{ ++$i }}</td>
                                    <td>{{ $Active_donation_request->hospital->name }}</td>
                                    <td>{{ $Active_donation_request->gov->name_ar }}</td>
                                    <td>{{ $Active_donation_request->bloodType->type }}</td>
                                    <td>{{ $Active_donation_request->quantity_needed }}</td>
                                    <td>{{ $Active_donation_request->description }}</td>
                                    <td>{{ $Active_donation_request->donation_date }}</td>
                                    <td class="{{ $Active_donation_request->urgent ? 'text-danger fw-bold' : 'text-success' }}">
                                        <i class="fas {{ $Active_donation_request->urgent ? 'fa-exclamation-circle' : 'fa-check-circle' }}"></i>
                                        {{ $Active_donation_request->urgent ? 'طلب عاجل' : 'طلب غير عاجل' }}
                                    </td>
                                    <td>{{ $Active_donation_request->created_at }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn ripple btn-primary btn-sm" data-toggle="dropdown" type="button">
                                                العمليات <i class="fas fa-caret-down ml-1"></i>
                                            </button>
                                            <div class="dropdown-menu tx-13">

                                                <a class="dropdown-item" href="{{ url('/Active_donation_requests/edit/' . $Active_donation_request->id) }}">
                                                    <i class="fas fa-edit text-primary"></i> تعديل الطلب
                                                </a>

                                                <a class="dropdown-item" href="#" data-active_donation_request_id="{{ $Active_donation_request->id }}" data-toggle="modal" data-target="#complete_donation_modal">
                                                    <i class="text-success fas fa-check-circle"></i> اكتمال التبرع
                                                </a>

                                                <a class="dropdown-item" href="{{ url('admin/dashboard/donation/' . $Active_donation_request->id) }}">
                                                    <i class="fas fa-hospital text-success"></i> المتبرعين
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

    <!-- مودال تأكيد اكتمال التبرع -->
    <div class="modal fade" id="complete_donation_modal" tabindex="-1" role="dialog" aria-labelledby="completeDonationLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="completeDonationForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title">تأكيد اكتمال التبرع</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        هل أنت متأكد أنك تريد إنهاء هذا الطلب كـ "تم التبرع"؟
                        <input type="hidden" name="id" id="Active_donation_request_id">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-success">تأكيد</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        $('#complete_donation_modal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget)
            var request_id = button.data('active_donation_request_id')
            var modal = $(this)
            modal.find('#Active_donation_request_id').val(request_id)
            modal.find('#completeDonationForm').attr('action', "{{ route('ADR_Delet', '') }}/" + request_id)
        });
    </script>

    <!-- DataTables -->
    <script src="{{ URL::asset('assets/plugins/datatable/js/jquery.dataTables.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.bootstrap4.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ URL::asset('assets/js/table-data.js') }}"></script>
@endsection
