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
    </div>
    <!-- row closed -->
    <br><br><div class="stats-cards">
    <!-- إجمالي المتبرعين -->
    <div class="card">
        <div class="card-header">
            <div class="card-icon"><i class="fas fa-users"></i></div>
            <span class="card-title">إجمالي المتبرعين</span>
        </div>
        <div class="card-value">{{ $donors_count }}</div>
        @if ($change > 0)
            <div class="card-change positive">
                <i class="fas fa-arrow-up"></i>
                <span>{{ round($change, 1) }}% زيادة عن الشهر الماضي</span>
            </div>
        @elseif ($change < 0)
            <div class="card-change negative">
                <i class="fas fa-arrow-down"></i>
                <span>{{ round(abs($change), 1) }}% انخفاض عن الشهر الماضي</span>
            </div>
        @else
            <div class="card-change neutral">
                <i class="fas fa-minus"></i>
                <span>لا يوجد تغيير عن الشهر الماضي</span>
            </div>
        @endif
    </div>

    <!-- التبرعات اليوم -->
    <div class="card">
        <div class="card-header">
            <div class="card-icon"><i class="fas fa-tint"></i></div>
            <span class="card-title">التبرعات اليوم</span>
        </div>
        <div class="card-value">{{ $todayDonations }}</div>
        @if ($changeFromYesterday > 0)
            <div class="card-change positive">
                <i class="fas fa-arrow-up"></i>
                <span>{{ round($changeFromYesterday, 2) }}% زيادة عن الأمس</span>
            </div>
        @elseif ($changeFromYesterday < 0)
            <div class="card-change negative">
                <i class="fas fa-arrow-down"></i>
                <span>{{ round(abs($changeFromYesterday), 2) }}% انخفاض عن الأمس</span>
            </div>
        @else
            <div class="card-change neutral">
                <i class="fas fa-minus"></i>
                <span>لا يوجد تغيير عن الأمس</span>
            </div>
        @endif
    </div>

    <!-- طلبات الدم -->
    <div class="card">
        <div class="card-header">
            <div class="card-icon"><i class="fas fa-hand-holding-medical"></i></div>
            <span class="card-title">طلبات الدم</span>
        </div>
        <div class="card-value">{{ $totalRequests }}</div>
        @if ($requestChangePercent > 0)
            <div class="card-change positive">
                <i class="fas fa-arrow-up"></i>
                <span>{{ round($requestChangePercent, 2) }}% زيادة عن الأسبوع الماضي</span>
            </div>
        @elseif ($requestChangePercent < 0)
            <div class="card-change negative">
                <i class="fas fa-arrow-down"></i>
                <span>{{ round(abs($requestChangePercent), 2) }}% نقصان عن الأسبوع الماضي</span>
            </div>
        @else
            <div class="card-change neutral">
                <i class="fas fa-minus"></i>
                <span>لا يوجد تغيير عن الأسبوع الماضي</span>
            </div>
        @endif
    </div>

    <!-- عدد التبرعات هذا الشهر -->
    <div class="card">
        <div class="card-header">
            <div class="card-icon"><i class="fas fa-warehouse"></i></div>
            <span class="card-title">عدد التبرعات هذا الشهر</span>
        </div>
        <div class="card-value">{{ $currentMonthDonations }}</div>
        @if ($donationChangePercent > 0)
            <div class="card-change positive">
                <i class="fas fa-arrow-up"></i>
                <span>{{ round($donationChangePercent, 2) }}% زيادة عن الشهر الماضي</span>
            </div>
        @elseif ($donationChangePercent < 0)
            <div class="card-change negative">
                <i class="fas fa-arrow-down"></i>
                <span>{{ round(abs($donationChangePercent), 2) }}% نقصان عن الشهر الماضي</span>
            </div>
        @else
            <div class="card-change neutral">
                <i class="fas fa-minus"></i>
                <span>لا يوجد تغيير عن الشهر الماضي</span>
            </div>
        @endif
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
        // رسم بياني لعدد التبرعات خلال الشهر
        const ctxDonations = document.getElementById('donationsChart').getContext('2d');
        const donationsChart = new Chart(ctxDonations, {
            type: 'line',
            data: {
                labels: @json($donationsChartData['labels']),
                datasets: [{
                    label: 'عدد التبرعات',
                    data: @json($donationsChartData['data']),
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
                        intersect: false,
                        callbacks: {
                            label: function(context) {
                                return `عدد التبرعات: ${context.raw}`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#eee'
                        },
                        ticks: {
                            stepSize: 1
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

        // رسم بياني لتوزيع فصائل الدم
        const ctxBloodTypes = document.getElementById('bloodTypeChart').getContext('2d');
        const bloodTypeChart = new Chart(ctxBloodTypes, {
            type: 'doughnut',
            data: {
                labels: @json($bloodTypeChartData['labels']),
                datasets: [{
                    label: 'نسبة الفصائل',
                    data: @json($bloodTypeChartData['data']),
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
                            padding: 15,
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((context.raw / total) * 100).toFixed(1);
                                return `${context.label}: ${context.raw} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    </script>
@endsection
