{{-- resources/views/User/Donation_details.blade.php --}}
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تفاصيل طلب التبرع</title>

    <!-- Bootstrap RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            background-color: #f8f9fa;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
        }

        .badge-urgent {
            background-color: red;
        }

        #map {
            height: 300px;
            border-radius: 15px;
        }
    </style>
</head>

<body>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="mb-0">تفاصيل طلب التبرع</h4>
                        @if ($donation_requests->urgent)
                            <span class="badge badge-urgent text-white" data-bs-toggle="tooltip" data-bs-placement="top"
                                title="هذا الطلب يحتاج لتبرع دم عاجل">⚠️ عاجل</span>
                        @endif
                    </div>

                    <ul class="list-group list-group-flush mb-4">
                        <li class="list-group-item">
                            <i class="bi bi-droplet-fill text-danger me-2"></i>
                            <strong>نوع الدم:</strong> {{ $donation_requests->bloodType->type }}
                        </li>
                        <li class="list-group-item">
                            <i class="bi bi-calendar-event text-success me-2"></i>
                            <strong>تاريخ التبرع:</strong>
                            {{ \Carbon\Carbon::parse($donation_requests->donation_date)->format('Y-m-d') }}
                        </li>

                        <li class="list-group-item">
                            <i class="bi bi-hospital text-warning me-2"></i>
                            <strong>المستشفى:</strong> {{ $donation_requests->hospital->name }}
                        </li>

                        <li class="list-group-item">
                            <i class="bi bi-geo-alt-fill text-info me-2"></i>
                            <strong>المحافظة:</strong> {{ $donation_requests->gov->name_ar }}
                        </li>

                        <li class="list-group-item">
                            <i class="bi bi-chat-dots-fill text-secondary me-2"></i>
                            <strong>الوصف:</strong> {{ $donation_requests->description }}
                        </li>
                    </ul>
                    @if (!empty($donation_requests->latitude) && !empty($donation_requests->longitude))
                        <h5 class="mb-3">موقع المستشفى الميداني</h5>
                        <div id="map"></div>
                    @endif

                </div>

            </div>
        </div>
    </div>
    @if (!empty($donation_requests->latitude) && !empty($donation_requests->longitude))
        <script>
            var map = L.map('map').setView([{{ $donation_requests->latitude }}, {{ $donation_requests->longitude }}], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);
            L.marker([{{ $donation_requests->latitude }}, {{ $donation_requests->longitude }}]).addTo(map)
                .bindPopup('موقع ميداني')
                .openPopup();


            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
        </script>
    @endif

</body>

</html>
