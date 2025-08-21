@extends('layouts.master')
@section('css')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" />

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

        .toast-success {
            background-color: #28a745 !important;
            /* أخضر */
            color: #ffffff !important;
            /* أبيض */
            border: none !important;
            box-shadow: 0 0 10px rgba(0, 128, 0, 0.3);
        }
    </style>
@endsection
@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">/</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ قائمة
                    /</span>
            </div>
        </div>
    </div>

    <!-- breadcrumb -->
@endsection

@section('content')
    <!-- row -->
    <div class="row">
        @if (session('success'))
            <div class="alert alert-danger">
                {{ session('success') }}
            </div>
        @endif


    </div>
    <!-- row closed -->
    



    <div class="col-xl-12">
        <div class="card mg-b-20">
            <div class="card-header pb-0">

                {{-- <a href="{{ route('create_Hospital') }}" class="modal-effect btn btn-sm btn-primary" style="color:white"><i
										class="fas fa-plus"></i>&nbsp;اضافة مستشفى/a>
 --}}

                {{-- <a class="modal-effect btn btn-sm btn-primary" href="{{ route('User_donations_export') }}" style="color:white"><i
                        class="fas fa-file-download"></i>&nbsp;تصدير اكسيل</a> --}}


            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example1" class="table key-buttons text-md-nowrap"
                        data-page-length='50'style="text-align: center">
                        <thead>
                            <tr>
                                <th class="border-bottom-0">الاسم</th>
                                <th class="border-bottom-0">البريد الإلكتروني</th>
                                <th class="border-bottom-0">رقم الجوال</th>
                                <th class="border-bottom-0">الجنس</th>
                                <th class="border-bottom-0">فصيلة الدم</th>
                                <th class="border-bottom-0">المدينة</th>
                                <th class="border-bottom-0">آخر تاريخ تبرع</th>
                                <th class="border-bottom-0">الحالة الصحية</th>
                                @if (auth()->user()->role_as == 1)
                                    <th class="border-bottom-0">تأكيد التبرع</th>
                                @endif
                            </tr>
                        </thead>

                        <tbody>
                            @php
                                $i = 0;
                            @endphp
                            @foreach ($User_donations as $User_donation)
                                @php
                                    $i++;
                                @endphp
                                <tr id="donation-row-{{ $User_donation->id }}">

                                    <td>{{ $User_donation->name }}</td>
                                    <td>{{ $User_donation->email }}</td>
                                    <td>{{ $User_donation->phone ?? 'غير متوفر' }}</td>
                                    <td>{{ $User_donation->gender }}</td>
                                    <td>{{ $User_donation->bloodType->type }}</td>
                                    <td>{{ $User_donation->gov->name_ar }}</td>
                                    <td>{{ $User_donation->last_donation_date }}</td>
                                    <td>{{ $User_donation->health_status }}</td>
                                    @if (auth()->user()->role_as == 1)
                                        <td>
                                            <a style="color: #ffffff" class="btn btn-success btn-sm" data-toggle="modal"
                                                data-target="#confirm_donation_modal"
                                                data-request_id="{{ $User_donation->id }}"
                                                data-donation_request="{{ $donationRequest->id }}">
                                                <i class="fas fa-check"></i> تأكيد التبرع
                                            </a>

                                        </td>
                                    @endif



                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    <!-- تأكيد التبرع -->
    <div class="modal fade" id="confirm_donation_modal" tabindex="-1" role="dialog" aria-labelledby="confirmDonationLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmDonationLabel">تأكيد التبرع</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    هل أنت متأكد من تأكيد هذا التبرع؟
                    <input type="hidden" id="donor_id">
                    <input type="hidden" id="donationRequest">

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-success" id="confirmDonationBtn">تأكيد</button>
                </div>
            </div>
        </div>
    </div>





    </div>
    <!-- Container closed -->

    </div>
    <!-- main-content closed -->
@endsection
@section('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        // عند الضغط على زر تأكيد التبرع، قم بتمرير ID للمتبرع إلى المودال
        $('#confirm_donation_modal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget); // الزر المضغوط
            var donorId = button.data('request_id'); // ID المتبرع
            var donationRequest = button.data('donation_request'); // ID الطلب

            var modal = $(this);
            modal.find('#donor_id').val(donorId);
            modal.find('#donationRequest').val(donationRequest); // إرسال الطلب أيضاً
        });


        $('#confirmDonationBtn').click(function() {
            var donationRequest = $('#donationRequest').val();
            var donorId = $('#donor_id').val();

            // تعطيل الزر أثناء المعالجة
            $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> جاري المعالجة...');

            $.ajax({
                url: "{{ route('confirm_donation') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    donationRequest: donationRequest,
                    donor_id: donorId
                },
                success: function(response) {
                    if (response.status === 'success') {
                        $('#confirm_donation_modal').modal('hide');
                        $('#donation-row-' + donorId).fadeOut(300, function() {
                            $(this).remove();
                        });
                        toastr.success(response.message);
                    } else {
                        toastr.error(response.message || 'حدث خطأ أثناء تأكيد التبرع');
                    }
                },
                error: function(xhr) {
                    var errorMessage = 'حدث خطأ أثناء تأكيد التبرع';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    toastr.error(errorMessage);
                    console.error('Error details:', xhr);
                },
                complete: function() {
                    // إعادة تفعيل الزر
                    $('#confirmDonationBtn').prop('disabled', false).html('تأكيد');
                }
            });
        });
    </script>

    <!-- Internal Data tables -->

    <script src="{{ URL::asset('assets/plugins/datatable/js/jquery.dataTables.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.bootstrap4.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ URL::asset('assets/js/table-data.js') }}"></script>
@endsection
