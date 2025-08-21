@extends('layouts.master')

@section('css')
    <!--- Internal Select2 css-->
    <link href="{{ URL::asset('assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet">
    <!---Internal Fileupload css-->
    <link href="{{ URL::asset('assets/plugins/fileuploads/css/fileupload.css') }}" rel="stylesheet" type="text/css" />
    <!---Internal Fancy uploader css-->
    <link href="{{ URL::asset('assets/plugins/fancyuploder/fancy_fileupload.css') }}" rel="stylesheet" />
    <!--Internal Sumoselect css-->
    <link rel="stylesheet" href="{{ URL::asset('assets/plugins/sumoselect/sumoselect-rtl.css') }}">
    <!--Internal  TelephoneInput css-->
    <link rel="stylesheet" href="{{ URL::asset('assets/plugins/telephoneinput/telephoneinput-rtl.css') }}">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            direction: rtl;
            color: #333;
            background-color: #f5f7fb;
        }
        .urgent-switch {
            display: flex;
            align-items: center;
            gap: 10px;
            background-color: #fff0f0;
            border: 1px solid #f5c2c2;
            padding: 12px 16px;
            border-radius: 10px;
            transition: background-color 0.3s ease;
        }
        .urgent-switch:hover {
            background-color: #ffe5e5;
        }
        .urgent-switch label {
            margin: 0;
            font-weight: 500;
            color: #d63333;
            cursor: pointer;
        }
        #map {
            height: 300px;
            width: 100%;
            border-radius: 8px;
        }
        .modal-content {
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            border: none;
        }
        .modal-header {
            background-color: #f9f9f9;
            border-bottom: 1px solid #eee;
        }
        .modal-footer {
            background-color: #f9f9f9;
            border-top: 1px solid #eee;
        }
        .gov-select-wrapper {
            background: linear-gradient(145deg, #ffffff, #f8f9fa);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid #e9ecef;
            position: relative;
            overflow: hidden;
        }
        .gov-select-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(to bottom, #3498db, #2980b9);
        }
        .gov-select-label {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            color: #2c3e50;
            font-size: 1.2rem;
            font-weight: 600;
        }
        .gov-select-label i {
            color: #3498db;
            font-size: 1.4rem;
            background: rgba(52, 152, 219, 0.1);
            padding: 8px;
            border-radius: 8px;
        }
        .gov-select {
            width: 100%;
            padding: 15px;
            font-size: 1.1rem;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            background-color: #ffffff;
            transition: all 0.3s ease;
            cursor: pointer;
            color: #2c3e50;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%233498db' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: left 15px center;
            background-size: 20px;
            padding-left: 45px;
        }
        .gov-select:hover {
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        .gov-select:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
            outline: none;
        }
        .gov-select option {
            padding: 15px;
            font-size: 1.1rem;
            background-color: white;
            color: #2c3e50;
        }
        .gov-select option:first-child {
            color: #6c757d;
            font-style: italic;
        }
        .gov-select-hint {
            margin-top: 12px;
            color: #6c757d;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 15px;
            background-color: rgba(52, 152, 219, 0.05);
            border-radius: 8px;
        }
        .gov-select-hint i {
            color: #3498db;
            font-size: 1rem;
        }
        .gov-select option:checked {
            background-color: #3498db;
            color: white;
        }
        .gov-select option:hover {
            background-color: #f8f9fa;
        }
    </style>
@endsection

@section('title')
    طلب وحدات دم
@stop

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">اضافة طلب</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ طلبات الدم</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection

@section('content')
    @if (session('sessions'))
        <div class="alert alert-danger">
            {{ session('sessions') }}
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

    <!-- row -->
    <div class="row">
        <div class="col-lg-12 col-md-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('donation_requests') }}" method="POST" id="bloodRequestForm" novalidate>
                        @csrf
                        <div class="row">
                            <div class="col">
                                <label for="location_type" class="control-label">نوع الموقع</label>
                                <select name="location_type" id="location_type" class="form-control SlectBox" required>
                                    <option value="" disabled selected>اختر نوع الموقع</option>
                                    <option value="hospital">مستشفى</option>
                                    <option value="mobile">موقع ميداني</option>
                                </select>
                            </div>

                            <div class="col">
                                <label for="blood_type_id" class="control-label">فصيلة الدم</label>
                                <select name="blood_type_id" class="form-control SlectBox" required>
                                    <option value="" disabled selected>اختر فصيلة الدم</option>
                                    @foreach ($types as $type)
                                        <option value="{{ $type->id }}">{{ $type->type }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col">
                                <label for="units_needed" class="control-label">عدد الوحدات</label>
                                <input type="number" name="units_needed" class="form-control" placeholder="عدد الوحدات المطلوبة" min="1" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col">
                                <label for="donation_date" class="control-label">تاريخ التبرع المتوقع</label>
                                <input type="date" id="donation_date" name="donation_date" class="form-control" required>
                            </div>

                            <div class="col">
                                <!-- الطلب عاجل -->
                                <div class="urgent-switch mt-4">
                                    <input class="form-check-input" type="checkbox" id="urgentRequest" name="urgent" value="1">
                                    <label for="urgentRequest" data-bs-toggle="tooltip" data-bs-placement="top" title="حدد هذا الخيار إذا كان الطلب عاجلاً">هل الطلب عاجل؟</label>
                                </div>
                            </div>

                            <div class="col"></div> <!-- عمود فارغ للمحاذاة -->
                        </div>

                        <div class="row">
                            <div class="col">
                                <label for="notes" class="control-label">ملاحظات إضافية</label>
                                <textarea name="notes" class="form-control" placeholder="ملاحظات إضافية (اختياري)" rows="3"></textarea>
                            </div>
                        </div>

                        <!-- إحداثيات الموقع (مخفية) -->
                        <input type="hidden" name="latitude" id="latitude">
                        <input type="hidden" name="longitude" id="longitude">
                        <input type="hidden" name="gov_id" id="gov_id">

                        <div class="d-flex justify-content-center mt-4">
                            <button type="submit" class="btn btn-primary">إرسال الطلب</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 1080;">
        <div id="liveToast" class="toast align-items-center text-white bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body" id="toastMessage">
                    <!-- هنا تظهر رسالة التنبيه -->
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="إغلاق"></button>
            </div>
        </div>
    </div>

    <!-- مودال الخريطة -->
    <div class="modal fade" id="mapModal" tabindex="-1" aria-labelledby="mapModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold text-primary" id="mapModalLabel">
                        <i class="fas fa-map-marker-alt me-2"></i>
                        حدد موقع التبرع على الخريطة
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="gov-select-wrapper">
                        <div class="gov-select-label">
                            <i class="fas fa-city"></i>
                            اختر المحافظة
                        </div>
                        <select class="gov-select" id="gov_select" required>
                            <option value="" selected disabled>اختر المحافظة من القائمة</option>
                            @foreach ($govs as $gov)
                                <option value="{{ $gov->id }}">{{ $gov->name_ar }}</option>
                            @endforeach
                        </select>
                        <div class="gov-select-hint">
                            <i class="fas fa-info-circle"></i>
                            اختر المحافظة التي سيتم فيها التبرع بالدم
                        </div>
                    </div>

                    <!-- خريطة اختيار الموقع -->
                    <div id="map" style="height: 400px; width: 100%; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);"></div>

                    <!-- ملاحظة -->
                    <div class="alert alert-info mt-3 mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        اضغط على الخريطة لتحديد موقع التبرع بدقة
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>
                        إلغاء
                    </button>
                    <button type="button" class="btn btn-primary px-4" id="saveLocationBtn">
                        <i class="fas fa-save me-1"></i>
                        حفظ الموقع
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <!-- Internal Select2 js-->
    <script src="{{ URL::asset('assets/plugins/select2/js/select2.min.js') }}"></script>
    <!--Internal Fileuploads js-->
    <script src="{{ URL::asset('assets/plugins/fileuploads/js/fileupload.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/fileuploads/js/file-upload.js') }}"></script>
    <!--Internal Fancy uploader js-->
    <script src="{{ URL::asset('assets/plugins/fancyuploder/jquery.ui.widget.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/fancyuploder/jquery.fileupload.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/fancyuploder/jquery.iframe-transport.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/fancyuploder/jquery.fancy-fileupload.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/fancyuploder/fancy-uploader.js') }}"></script>
    <!--Internal  Form-elements js-->
    <script src="{{ URL::asset('assets/js/advanced-form-elements.js') }}"></script>
    <script src="{{ URL::asset('assets/js/select2.js') }}"></script>
    <!--Internal Sumoselect js-->
    <script src="{{ URL::asset('assets/plugins/sumoselect/jquery.sumoselect.js') }}"></script>
    <!--Internal  Datepicker js -->
    <script src="{{ URL::asset('assets/plugins/jquery-ui/ui/widgets/datepicker.js') }}"></script>
    <!--Internal  jquery.maskedinput js -->
    <script src="{{ URL::asset('assets/plugins/jquery.maskedinput/jquery.maskedinput.js') }}"></script>
    <!--Internal  spectrum-colorpicker js -->
    <script src="{{ URL::asset('assets/plugins/spectrum-colorpicker/spectrum.js') }}"></script>
    <!-- Internal form-elements js -->
    <script src="{{ URL::asset('assets/js/form-elements.js') }}"></script>
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function() {
            // تهيئة المتغيرات
            let map = null;
            let marker = null;
            let mapModal = null;
            let mapInitialized = false;

            // إحداثيات مركز قطاع غزة
            const GAZA_CENTER = [31.5017, 34.4668];
            const GAZA_ZOOM = 10;

            // تهيئة المودال
            function initializeModal() {
                const modalElement = document.getElementById('mapModal');
                if (!modalElement) {
                    console.error('Modal element not found');
                    return;
                }

                try {
                    mapModal = new bootstrap.Modal(modalElement);
                    console.log('Modal initialized successfully');
                } catch (error) {
                    console.error('Error initializing modal:', error);
                }
            }

            // تهيئة الخريطة
            function initializeMap() {
                console.log('Initializing map');
                const mapElement = document.getElementById('map');
                if (!mapElement) {
                    console.error('Map element not found');
                    return;
                }

                try {
                    if (map) {
                        map.remove();
                    }

                    map = L.map(mapElement).setView(GAZA_CENTER, GAZA_ZOOM);
                    
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap contributors'
                    }).addTo(map);

                    // إضافة حدود قطاع غزة
                    const gazaBounds = L.latLngBounds(
                        [31.2, 34.2], // جنوب غرب
                        [31.6, 34.6]  // شمال شرق
                    );
                    map.setMaxBounds(gazaBounds);

                    map.on('click', function(e) {
                        const lat = e.latlng.lat.toFixed(6);
                        const lng = e.latlng.lng.toFixed(6);
                        
                        if (marker) {
                            map.removeLayer(marker);
                        }
                        
                        marker = L.marker([lat, lng]).addTo(map);
                        $('#latitude').val(lat);
                        $('#longitude').val(lng);
                    });

                    mapInitialized = true;
                    console.log('Map initialized successfully');
                } catch (error) {
                    console.error('Error initializing map:', error);
                }
            }

            // تهيئة المودال عند تحميل الصفحة
            initializeModal();

            // معالجة تغيير نوع الموقع
            $('#location_type').on('change', function() {
                const locationType = $(this).val();
                console.log('Location type changed:', locationType);

                if (locationType === 'mobile') {
                    // إعادة تعيين القيم
                    $('#latitude').val('');
                    $('#longitude').val('');
                    $('#gov_id').val('');
                    
                    try {
                        // فتح المودال
                        if (mapModal) {
                            mapModal.show();
                            console.log('Modal shown');

                            // تهيئة الخريطة بعد فتح المودال
                            setTimeout(() => {
                                if (!mapInitialized) {
                                    initializeMap();
                                }
                                if (map) {
                                    map.invalidateSize();
                                    map.setView(GAZA_CENTER, GAZA_ZOOM);
                                }
                            }, 300);
                        } else {
                            console.error('Modal not initialized');
                        }
                    } catch (error) {
                        console.error('Error showing modal:', error);
                    }
                }
            });

            // عند فتح المودال
            $('#mapModal').on('shown.bs.modal', function() {
                console.log('Modal shown event triggered');
                if (map) {
                    setTimeout(() => {
                        map.invalidateSize();
                        map.setView(GAZA_CENTER, GAZA_ZOOM);
                    }, 300);
                }
            });

            // حفظ الموقع
            $('#saveLocationBtn').on('click', function() {
                const selectedGovId = $('#gov_select').val();
                const latitude = $('#latitude').val();
                const longitude = $('#longitude').val();

                if (!selectedGovId) {
                    alert('يرجى اختيار المحافظة أولاً');
                    return;
                }

                if (!latitude || !longitude) {
                    alert('يرجى تحديد الموقع على الخريطة');
                    return;
                }

                $('#gov_id').val(selectedGovId);
                if (mapModal) {
                    mapModal.hide();
                }
            });

            // التحقق من النموذج
            $('#bloodRequestForm').on('submit', function(e) {
                const locationType = $('#location_type').val();
                if (locationType === 'mobile') {
                    const latitude = $('#latitude').val();
                    const longitude = $('#longitude').val();
                    const govId = $('#gov_id').val();

                    if (!latitude || !longitude || !govId) {
                        e.preventDefault();
                        alert('يرجى تحديد موقع التبرع على الخريطة');
                        if (mapModal) {
                            mapModal.show();
                        }
                    }
                }
            });
        });
    </script>
@endsection
