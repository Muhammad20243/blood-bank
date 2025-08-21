@extends('layouts.master')
@section('css')
@endsection
@section('page-header')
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
@section('content')
    <!-- row -->
    <div class="row">


<br><br>


    </div>
    <!-- row closed -->
    <div class="stats-cards">
        <div class="card">
            <div class="card-header">
                <div class="card-icon"><i class="fas fa-users"></i></div>
                <span class="card-title">إجمالي المتبرعين</span>
            </div>
            <div class="card-value">1,245</div>
            <div class="card-change positive">
                <i class="fas fa-arrow-up"></i>
                <span>8% عن الشهر الماضي</span>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-icon"><i class="fas fa-tint"></i></div>
                <span class="card-title">التبرعات اليوم</span>
            </div>
            <div class="card-value">42</div>
            <div class="card-change positive">
                <i class="fas fa-arrow-up"></i>
                <span>15% عن الأمس</span>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-icon"><i class="fas fa-hand-holding-medical"></i></div>
                <span class="card-title">طلبات الدم</span>
            </div>
            <div class="card-value">28</div>
            <div class="card-change negative">
                <i class="fas fa-arrow-down"></i>
                <span>5% عن الأسبوع الماضي</span>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-icon"><i class="fas fa-warehouse"></i></div>
                <span class="card-title">عدد التبرعات هذا الشهر</span>
            </div>
            <div class="card-value">78%</div>
            <div class="card-change positive">
                <i class="fas fa-arrow-up"></i>
                <span>12% عن الشهر الماضي</span>
            </div>
        </div>
    </div>

    <!-- الرسوم البيانية -->
    <div class="charts">
        <div class="chart-container">
            <div class="chart-header">
                <h3 class="chart-title">التبرعات خلال الشهر</h3>
                <div class="chart-actions">
                    <button class="btn btn-secondary btn-sm d-inline-block">
                        <i class="fas fa-download"></i> تصدير
                    </button>
                    <button class="btn btn-secondary btn-sm d-inline-block">
                        <i class="fas fa-filter"></i> تصفية
                    </button>
                </div>

            </div>
            <canvas id="donationsChart"></canvas>
        </div>

        <div class="chart-container">
            <div class="chart-header">
                <h3 class="chart-title">توزيع فصائل الدم</h3>
                <div class="chart-actions">
                    <button class="btn btn-secondary btn-sm d-inline-block">
                        <i class="fas fa-download"></i> تصدير
                    </button>
                    <button class="btn btn-secondary btn-sm d-inline-block">
                        <i class="fas fa-filter"></i> تصفية
                    </button>
                </div>

            </div>
            <canvas id="bloodTypeChart"></canvas>
        </div>
    </div>
    </div>


    </div>
    <!-- Container closed -->

    </div>
    <!-- main-content closed -->
@endsection
@section('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // رسم بياني لعدد التبرعات خلال الشهر - مثال بيانات وهمية
        const ctxDonations = document.getElementById('donationsChart').getContext('2d');
        const donationsChart = new Chart(ctxDonations, {
            type: 'line',
            data: {
                labels: ['الأسبوع 1', 'الأسبوع 2', 'الأسبوع 3', 'الأسبوع 4'],
                datasets: [{
                    label: 'عدد التبرعات',
                    data: [30, 45, 60, 50],
                    borderColor: '#E74C3C',
                    backgroundColor: 'rgba(231, 76, 60, 0.2)',
                    fill: true,
                    tension: 0.3,
                    pointRadius: 5,
                    pointBackgroundColor: '#E74C3C'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#eee'
                        }
                    },
                    x: {
                        grid: {
                            color: '#eee'
                        }
                    }
                }
            }
        });

        // رسم بياني لتوزيع فصائل الدم - مثال بيانات وهمية
        const ctxBloodTypes = document.getElementById('bloodTypeChart').getContext('2d');
        const bloodTypeChart = new Chart(ctxBloodTypes, {
            type: 'doughnut',
            data: {
                labels: ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'],
                datasets: [{
                    label: 'نسبة الفصائل',
                    data: [25, 10, 20, 8, 7, 5, 15, 10],
                    backgroundColor: [
                        '#E74C3C',
                        '#C0392B',
                        '#EC7063',
                        '#CD6155',
                        '#F1948A',
                        '#B03A2E',
                        '#FF6F61',
                        '#D35400'
                    ],
                    borderColor: '#fff',
                    borderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            boxWidth: 20,
                            padding: 15
                        }
                    },
                    tooltip: {
                        enabled: true
                    }
                }
            }
        });
    </script>
@endsection
