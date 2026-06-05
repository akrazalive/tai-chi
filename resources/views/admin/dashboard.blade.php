@extends('admin.templates.layout')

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
    .apexcharts-tooltip-series-group, .apexcharts-tooltip .apexcharts-tooltip-title{
        color: #000 !important;
    }
</style>

<div class="row">
    <!-- Active Members Count -->
    <div class="col-xl col-md-6 mb-4">
        <div class="card card-animate h-100 mb-0">
            <div class="card-body">
                <a href="{{ route('admin.customers') }}" class="overlay-link"></a>
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Total Active Members</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="1245">1,245</span></h4>
                        <a href="{{ route('admin.customers') }}" class="text-decoration" style="position: relative; z-index: 2;">View all members</a>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-soft-success rounded fs-3">
                            <i class="bx bx-user-circle text-success"></i>
                        </span>
                    </div>
                </div>
            </div><!-- end card body -->
        </div><!-- end card -->
    </div><!-- end col -->

    <!-- Courses Count -->
    <div class="col-xl col-md-6 mb-4">
        <div class="card card-animate h-100 mb-0">
            <div class="card-body">
                <a href="{{ route('admin.exercise_courses') }}" class="overlay-link"></a>
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Exercise Courses</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="48">48</span></h4>
                        <a href="{{ route('admin.exercise_courses') }}" class="text-decoration" style="position: relative; z-index: 2;">View all courses</a>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-soft-primary rounded fs-3">
                            <i class="bx bx-video text-primary"></i>
                        </span>
                    </div>
                </div>
            </div><!-- end card body -->
        </div><!-- end card -->
    </div><!-- end col -->

    <!-- Calories Burned Count -->
    <div class="col-xl col-md-6 mb-4">
        <div class="card card-animate h-100 mb-0">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Total Calories Burned</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="850400">850,400</span> Kcal</h4>
                        <span class="text-muted fs-13">Platform wide</span>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-soft-danger rounded fs-3">
                            <i class="bx bxs-hot text-danger"></i>
                        </span>
                    </div>
                </div>
            </div><!-- end card body -->
        </div><!-- end card -->
    </div><!-- end col -->

    <!-- Avg Water Intake Count -->
    <div class="col-xl col-md-6 mb-4">
        <div class="card card-animate h-100 mb-0">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Avg Daily Water Intake</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="2.4">2.4</span> Liters</h4>
                        <span class="text-muted fs-13">Per user average</span>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-soft-info rounded fs-3">
                            <i class="bx bx-water text-info"></i>
                        </span>
                    </div>
                </div>
            </div><!-- end card body -->
        </div><!-- end card -->
    </div><!-- end col -->
</div>

<div class="row">
    <!-- Weekly Calories Burned -->
    <div class="col-lg-8 col-md-12">
        <div class="card card-height-100">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Weekly Calories Burned (Platform)</h4>
            </div>
            <div class="card-body pb-0">
                <div id="calories-chart" class="apex-charts" dir="ltr"></div>
            </div>
        </div>
    </div>

    <!-- User Body Types -->
    <div class="col-lg-4 col-md-12">
        <div class="card card-height-100">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">User Body Types</h4>
            </div>
            <div class="card-body">
                <div id="body-types-chart" class="apex-charts" dir="ltr"></div>
            </div><!-- end card body -->
        </div><!-- end card -->
    </div><!-- end col -->
</div><!-- end row -->

<div class="row mt-4">
    <!-- Top Exercises -->
    <div class="col-lg-12">
        <div class="card card-height-100">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Most Popular Exercise Courses</h4>
            </div><!-- end card header -->
            <div class="card-body px-0">
                <div id="top-exercises-chart" class="apex-charts" dir="ltr"></div>
            </div>
        </div><!-- end card -->
    </div><!-- end col -->
</div><!-- end row -->

@stop

@section('script')
<script>
document.addEventListener("DOMContentLoaded", function () {
    // Weekly Calories Chart
    var optionsCalories = {
        chart: {
            type: 'area',
            height: 350,
            toolbar: { show: false }
        },
        series: [{
            name: 'Calories Burned',
            data: [12000, 15000, 14000, 18000, 17500, 22000, 24000]
        }],
        xaxis: {
            categories: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']
        },
        colors: ['#f06548'],
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.9,
                stops: [0, 90, 100]
            }
        },
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth' }
    };
    var chartCalories = new ApexCharts(document.querySelector("#calories-chart"), optionsCalories);
    chartCalories.render();

    // Body Types Donut Chart
    var optionsBodyTypes = {
        chart: {
            type: 'donut',
            height: 320,
            toolbar: { show: false }
        },
        series: [450, 320, 280, 195],
        labels: ['Average', 'Slim', 'Athletic', 'Heavy'],
        colors: ['#0d6efd', '#28a745', '#ffc107', '#dc3545'],
        legend: {
            position: 'bottom',
            horizontalAlign: 'center',
            fontSize: '12px'
        },
        dataLabels: {
            enabled: true,
            formatter: function (val) {
                return val.toFixed(1) + "%";
            }
        },
        plotOptions: {
            pie: {
                donut: {
                    size: '65%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            label: 'Total Users',
                            color: '#495057',
                            fontSize: '14px',
                            fontWeight: '600'
                        }
                    }
                }
            }
        }
    };
    var chartBodyTypes = new ApexCharts(document.querySelector("#body-types-chart"), optionsBodyTypes);
    chartBodyTypes.render();

    // Top Exercises Bar Chart
    var optionsExercises = {
        chart: {
            type: 'bar',
            height: 350,
            toolbar: { show: false }
        },
        series: [{
            name: 'Completions',
            data: [420, 380, 310, 290, 210]
        }],
        xaxis: {
            categories: ['Anti-Aging Tai Chi Walk', 'Morning Flow Energy', 'Deep Relaxation', 'Joint Mobility Flow', 'Strength Core Balance']
        },
        plotOptions: {
            bar: {
                borderRadius: 4,
                horizontal: false,
                columnWidth: '45%'
            }
        },
        colors: ['#299cdb'],
        dataLabels: { enabled: true }
    };
    var chartExercises = new ApexCharts(document.querySelector("#top-exercises-chart"), optionsExercises);
    chartExercises.render();
});
</script>
@stop
