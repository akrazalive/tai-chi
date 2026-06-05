@extends('vendor.templates.layout')

@section('content')
<style>
    .overlay-link {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 1;
        cursor: pointer;
    }
    .card-animate:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }
</style>

<div class="row">


    <!-- Vouchers Count -->
    <div class="col-xl-6 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <a href="{{ route('admin.vouchers') }}" style="width: 100%;height: 100%;position: absolute;left: 0;top: 0;"></a>
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Active Vouchers</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="{{ $vouchers_count }}">{{ $vouchers_count }}</span></h4>
                         <a href="{{ route('admin.vouchers') }}" class="text-decoration">View all vouchers</a>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-soft-warning rounded fs-3">
                            <i class="bx bx-purchase-tag-alt text-white"></i>
                        </span>
                    </div>
                </div>
            </div><!-- end card body -->
        </div><!-- end card -->
    </div><!-- end col -->

    <!-- Vouchers Count -->
    <div class="col-xl-6 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Average Saving Amount</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">{{ config('global.default_currency_code') }} <span class="counter-value" data-target="{{ $average_saving_amount }}">{{ $average_saving_amount }}</span></h4>
                         <a href="#}" class="text-decoration" style="pointer-events: none;">Average Saving</a>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-soft-warning rounded fs-3">
                            <i class="bx bx-money-withdraw text-white"></i>
                        </span>
                    </div>
                </div>
            </div><!-- end card body -->
        </div><!-- end card -->
    </div><!-- end col -->
</div>

                   
                    
                    
                    <div class="row">
                       <div class="col-xl-6 col-md-12">
    <div class="card">
        <div class="card-header align-items-center d-flex">
            <h4 class="card-title mb-0 flex-grow-1">Vouchers vs Redemptions</h4>
        </div>

        <div class="card-body pb-0">
            <div id="sales-forecast-chart" class="apex-charts" dir="ltr"></div>
        </div>
    </div>
</div>

                        
  
                        <div class="col-xl-6">
                            <div class="card card-height-100">
                                <div class="card-header align-items-center d-flex">
                                    <h4 class="card-title mb-0 flex-grow-1">Revnue Overview</h4>
                                    
                                </div><!-- end card header -->
                                <div class="card-body px-0">
                                   

                                    <div id="revenue-expenses-charts" class="apex-charts" dir="ltr"></div>
                                </div>
                            </div><!-- end card -->
                        </div><!-- end col -->
                    </div><!-- end row -->
                    
                    <div class="row mt-4">
                        <div class="col-xxl-12">
                            <div class="card card-height-100">
                                <div class="card-header align-items-center d-flex">
                                    <h4 class="card-title mb-0 flex-grow-1">Earnings Performance Analysis</h4>
                                    <div class="flex-shrink-0 d-flex gap-2">
                                        <select class="form-select form-select-sm w-auto" id="ep-voucher-filter">
                                            <option value="all">All Vouchers</option>
                                            @foreach($vendor_vouchers as $voucher)
                                                <option value="{{ $voucher->id }}">{{ $voucher->title }}</option>
                                            @endforeach
                                        </select>
                                        <select class="form-select form-select-sm w-auto" id="ep-timeline-filter">
                                            <option value="daily">Daily (30 days)</option>
                                            <option value="monthly" selected>Monthly (12 months)</option>
                                            <option value="yearly">Yearly</option>
                                        </select>
                                    </div>
                                </div><!-- end card header -->
                                <div class="card-body px-0">
                                    <div id="earnings-performance-chart" class="apex-charts" dir="ltr"></div>
                                </div>
                            </div><!-- end card -->
                        </div><!-- end col -->
                    </div><!-- end row -->

                    <!-- Latest Tickets and Engineer Visits -->


@stop

@section('script')
    <script>
        $(document).ready(function(){
            $('.ride .dropdown-item').on('click', function(e) {
                e.preventDefault();
                let showType = $(this).data("item");
                alert(showType);
            });
        });

        
    </script>
    <script>
document.addEventListener("DOMContentLoaded", function () {

    var options = {
        chart: {
            type: 'bar',
            height: 300
        },
        series: [{
            name: 'Count',
            data: [
                {{ $total_vouchers }},
                {{ $total_redemptions }}
            ]
        }],
        xaxis: {
            categories: ['Vouchers', 'Redemptions']
        },
        plotOptions: {
            bar: {
                distributed: true // ✅ important
            }
        },
        colors: ['#28a745', '#dc3545'] // 🟢 green, 🔴 red
    };

    var chart = new ApexCharts(document.querySelector("#sales-forecast-chart"), options);
    chart.render();

});
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    var options = {
        chart: {
            type: 'bar',
            height: 300
        },
        series: [{
            name: 'Total Vouchers',
            data: @json($vendor_voucher_counts)
        }],
        xaxis: {
            categories: @json($vendor_names)
        },
        plotOptions: {
            bar: {
                borderRadius: 4,
                horizontal: true // ✅ FIXED
            }
        },
        colors: ['#0d6efd'],
        dataLabels: {
            enabled: true
        }
    };

    var chart = new ApexCharts(document.querySelector("#vendors-chart"), options);
    chart.render();

});
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    var options = {
        chart: {
            type: 'line',
            height: 350
        },
        series: [
            {
                name: 'Bill Amount',
                data: @json($total_bill)
            },
            {
                name: 'Amount Saved',
                data: @json($total_saved)
            }
        ],
        xaxis: {
            categories: @json($dates)
        },
        stroke: {
            curve: 'smooth',
            width: 3
        },
        colors: ['#dc3545', '#28a745'], // 🔴 red, 🟢 green
        dataLabels: {
            enabled: false
        },
        legend: {
            position: 'top'
        }
    };

    var chart = new ApexCharts(document.querySelector("#revenue-expenses-charts"), options);
    chart.render();

});
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    var epChartOptions = {
        chart: {
            type: 'area',
            height: 350,
            toolbar: {
                show: false
            }
        },
        series: [],
        xaxis: {
            categories: [],
            type: 'category'
        },
        colors: ['#0d6efd'], // Blue for Earnings
        dataLabels: {
            enabled: false
        },
        stroke: {
            curve: 'smooth',
            width: 3
        },
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.1,
                stops: [0, 90, 100]
            }
        },
        noData: {
            text: 'Loading...'
        },
        yaxis: {
            title: { text: "Earnings ({{ config('global.default_currency_code', '£') }})" },
        }
    };

    var epChart = new ApexCharts(document.querySelector("#earnings-performance-chart"), epChartOptions);
    epChart.render();

    function fetchEarningsPerformanceData() {
        var voucherId = $('#ep-voucher-filter').val();
        var timeline = $('#ep-timeline-filter').val();

        $.ajax({
            url: "{{ route('vendor.dashboard.earnings_performance_data') }}",
            type: "GET",
            data: { voucher_id: voucherId, timeline: timeline },
            success: function(response) {
                var hasData = response.categories && response.categories.length > 0;
                epChart.updateOptions({
                    xaxis: {
                        categories: response.categories
                    },
                    noData: {
                        text: hasData ? 'Loading...' : 'No data available'
                    }
                });
                epChart.updateSeries([
                    {
                        name: 'Total Earnings',
                        data: response.revenue
                    }
                ]);
            },
            error: function(err) {
                console.error("Error fetching earnings performance data", err);
            }
        });
    }

    // Initial load
    fetchEarningsPerformanceData();

    // Filters change
    $('#ep-voucher-filter, #ep-timeline-filter').on('change', function() {
        fetchEarningsPerformanceData();
    });
});
</script>
@stop
