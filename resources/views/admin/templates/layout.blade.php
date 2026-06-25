<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg"
    data-sidebar-image="none" data-preloader="enable" data-theme="default" data-theme-colors="default">

<head>

    <meta charset="utf-8" />
    <title>{{$page_heading}}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="" name="description" />
    <meta content="" name="author" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('admin_assets/assets/images/favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Fascinate+Inline&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- plugin css -->
    <link href="{{ asset('admin_assets/assets/libs/jsvectormap/css/jsvectormap.min.css') }}" rel="stylesheet"
        type="text/css" />

    <!-- Layout config Js -->
    <script src="{{ asset('admin_assets/assets/js/layout.js') }}"></script>
    <!-- Bootstrap Css -->
    <link href="{{ asset('admin_assets/assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{ asset('admin_assets/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{ asset('admin_assets/assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="{{ asset('admin_assets/assets/css/custom.min.css') }}" rel="stylesheet" type="text/css" />

    <link href="{{ asset('admin_assets/assets/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet"
        type="text/css" />
    <!-- custom them Css-->
    <link href="{{ asset('admin_assets/assets/css/custom-theme.css') }}" rel="stylesheet" type="text/css" />

    <!-- Toastr CSS (CDN) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"
        type="text/css" />
    <style>
        .error {
            color: red;
            font-size: 0.875em;
            margin-top: 0.25em;
        }
    </style>
    @yield('head')
    <style>
        /* Persian field styling — applies to all admin forms */
        input[dir="rtl"],
        textarea[dir="rtl"] {
            font-size: 0.75rem;
            font-family: 'Tahoma', 'Arial', sans-serif;
            letter-spacing: 0;
            line-height: 1.6;
        }
    </style>
</head>

<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

        <header id="page-topbar" class="header-main">
            <div class="layout-width">
                <div class="navbar-header">
                    <div class="d-flex">
                        <!-- LOGO -->
                        <div class="navbar-brand-box horizontal-logo">
                            <a href="#" class="logo logo-dark">
                                <span class="logo-sm">
                                    <img src="{{ asset('admin_assets/assets/images/sensys-icon.svg') }}" alt=""
                                        height="22">
                                </span>
                                <span class="logo-lg">
                                    <img src="{{ asset('admin_assets/assets/images/sensys-logo-light.svg') }}" alt=""
                                        height="17">
                                </span>
                            </a>

                            <a href="#" class="logo logo-light">
                                <span class="logo-sm">
                                    <img src="{{ asset('admin_assets/assets/images/sensys-icon.svg') }}" alt=""
                                        height="22">
                                </span>
                                <span class="logo-lg">
                                    <img src="{{ asset('admin_assets/assets/images/sensys-logo-light.svg') }}" alt=""
                                        height="17">
                                </span>
                            </a>
                        </div>

                        <button type="button"
                            class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger material-shadow-none"
                            id="topnav-hamburger-icon">
                            <span class="hamburger-icon">
                                <span></span>
                                <span></span>
                                <span></span>
                            </span>
                        </button>

                        <!-- App Search-->
                        <form class="app-search d-none d-md-block">
                            <div class="position-relative">
                                <input type="text" class="form-control" placeholder="Search..." autocomplete="off"
                                    id="search-options" value="">
                                <span class="mdi mdi-magnify search-widget-icon"></span>
                                <span class="mdi mdi-close-circle search-widget-icon search-widget-icon-close d-none"
                                    id="search-close-options"></span>
                            </div>
                            <div class="dropdown-menu dropdown-menu-lg" id="search-dropdown">
                                <div data-simplebar style="max-height: 320px;">
                                    <!-- item-->
                                    <div class="dropdown-header">
                                        <h6 class="text-overflow text-muted mb-0 text-uppercase">Recent Searches</h6>
                                    </div>

                                    <div class="dropdown-item bg-transparent text-wrap">
                                        <a href="#" class="btn btn-soft-secondary btn-sm rounded-pill">how to setup <i
                                                class="mdi mdi-magnify ms-1"></i></a>
                                        <a href="#" class="btn btn-soft-secondary btn-sm rounded-pill">buttons <i
                                                class="mdi mdi-magnify ms-1"></i></a>
                                    </div>
                                    <!-- item-->
                                    <div class="dropdown-header mt-2">
                                        <h6 class="text-overflow text-muted mb-1 text-uppercase">Pages</h6>
                                    </div>

                                    <!-- item-->
                                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                                        <i class="ri-bubble-chart-line align-middle fs-18 text-muted me-2"></i>
                                        <span>Analytics Dashboard</span>
                                    </a>

                                    <!-- item-->
                                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                                        <i class="ri-lifebuoy-line align-middle fs-18 text-muted me-2"></i>
                                        <span>Help Center</span>
                                    </a>

                                    <!-- item-->
                                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                                        <i class="ri-user-settings-line align-middle fs-18 text-muted me-2"></i>
                                        <span>My account settings</span>
                                    </a>

                                    <!-- item-->
                                    <div class="dropdown-header mt-2">
                                        <h6 class="text-overflow text-muted mb-2 text-uppercase">Members</h6>
                                    </div>

                                    <div class="notification-list">
                                        <!-- item -->
                                        <a href="javascript:void(0);" class="dropdown-item notify-item py-2">
                                            <div class="d-flex">
                                                <img src="{{ asset('admin_assets/assets/images/users/avatar-2.jpg') }}"
                                                    class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                                <div class="flex-grow-1">
                                                    <h6 class="m-0">Angela Bernier</h6>
                                                    <span class="fs-11 mb-0 text-muted">Manager</span>
                                                </div>
                                            </div>
                                        </a>
                                        <!-- item -->
                                        <a href="javascript:void(0);" class="dropdown-item notify-item py-2">
                                            <div class="d-flex">
                                                <img src="{{ asset('admin_assets/assets/images/users/avatar-3.jpg') }}"
                                                    class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                                <div class="flex-grow-1">
                                                    <h6 class="m-0">David Grasso</h6>
                                                    <span class="fs-11 mb-0 text-muted">Web Designer</span>
                                                </div>
                                            </div>
                                        </a>
                                        <!-- item -->
                                        <a href="javascript:void(0);" class="dropdown-item notify-item py-2">
                                            <div class="d-flex">
                                                <img src="{{ asset('admin_assets/assets/images/users/avatar-5.jpg') }}"
                                                    class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                                <div class="flex-grow-1">
                                                    <h6 class="m-0">Mike Bunch</h6>
                                                    <span class="fs-11 mb-0 text-muted">React Developer</span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>

                                <div class="text-center pt-3 pb-1">
                                    <a href="#" class="btn btn-primary btn-sm">View All Results <i
                                            class="ri-arrow-right-line ms-1"></i></a>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="d-flex align-items-center">

                        <div class="dropdown d-md-none topbar-head-dropdown header-item">
                            <button type="button"
                                class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle"
                                id="page-header-search-dropdown" data-bs-toggle="dropdown" aria-haspopup="true"
                                aria-expanded="false">
                                <i class="bx bx-search fs-22"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                                aria-labelledby="page-header-search-dropdown">
                                <form class="p-3">
                                    <div class="form-group m-0">
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Search ..."
                                                aria-label="Recipient's username">
                                            <button class="btn btn-primary" type="submit"><i
                                                    class="mdi mdi-magnify"></i></button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>


                        <div class="ms-1 header-item d-none d-sm-flex">
                            <button type="button"
                                class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle"
                                data-toggle="fullscreen">
                                <i class='bx bx-fullscreen fs-22'></i>
                            </button>
                        </div>

                        <div class="ms-1 header-item d-none d-sm-flex">
                            <button type="button"
                                class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle light-dark-mode">
                                <i class='bx bx-moon fs-22'></i>
                            </button>
                        </div>

                        <div class="dropdown topbar-head-dropdown ms-1 header-item d-none" id="notificationDropdown">
                            <button type="button"
                                class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle"
                                id="page-header-notifications-dropdown" data-bs-toggle="dropdown"
                                data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false">
                                <i class='bx bx-bell fs-22'></i>
                                <span
                                    class="position-absolute topbar-badge fs-10 translate-middle badge rounded-pill bg-danger">3<span
                                        class="visually-hidden">unread messages</span></span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                                aria-labelledby="page-header-notifications-dropdown">

                                <div class="dropdown-head bg-primary bg-pattern rounded-top">
                                    <div class="p-3">
                                        <div class="row align-items-center">
                                            <div class="col">
                                                <h6 class="m-0 fs-16 fw-semibold text-white"> Notifications </h6>
                                            </div>
                                            <div class="col-auto dropdown-tabs">
                                                <span class="badge bg-light text-body fs-13"> 4 New</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="px-2 pt-2">
                                        <ul class="nav nav-tabs dropdown-tabs nav-tabs-custom" data-dropdown-tabs="true"
                                            id="notificationItemsTab" role="tablist">
                                            <li class="nav-item waves-effect waves-light">
                                                <a class="nav-link active" data-bs-toggle="tab" href="#all-noti-tab"
                                                    role="tab" aria-selected="true">
                                                    All (4)
                                                </a>
                                            </li>
                                            <li class="nav-item waves-effect waves-light">
                                                <a class="nav-link" data-bs-toggle="tab" href="#messages-tab" role="tab"
                                                    aria-selected="false">
                                                    Messages
                                                </a>
                                            </li>
                                            <li class="nav-item waves-effect waves-light">
                                                <a class="nav-link" data-bs-toggle="tab" href="#alerts-tab" role="tab"
                                                    aria-selected="false">
                                                    Alerts
                                                </a>
                                            </li>
                                        </ul>
                                    </div>

                                </div>

                                <div class="tab-content position-relative" id="notificationItemsTabContent">
                                    <div class="tab-pane fade show active py-2 ps-2" id="all-noti-tab" role="tabpanel">
                                        <div data-simplebar style="max-height: 300px;" class="pe-2">
                                            <div
                                                class="text-reset notification-item d-block dropdown-item position-relative">
                                                <div class="d-flex">
                                                    <div class="avatar-xs me-3 flex-shrink-0">
                                                        <span
                                                            class="avatar-title bg-info-subtle text-info rounded-circle fs-16">
                                                            <i class="bx bx-badge-check"></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <a href="#!" class="stretched-link">
                                                            <h6 class="mt-0 mb-2 lh-base">Your <b>Elite</b> author
                                                                Graphic
                                                                Optimization <span class="text-secondary">reward</span>
                                                                is
                                                                ready!
                                                            </h6>
                                                        </a>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> Just 30 sec
                                                                ago</span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input" type="checkbox" value=""
                                                                id="all-notification-check01">
                                                            <label class="form-check-label"
                                                                for="all-notification-check01"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div
                                                class="text-reset notification-item d-block dropdown-item position-relative">
                                                <div class="d-flex">
                                                    <img src="{{ asset('admin_assets/assets/images/users/avatar-2.jpg') }}"
                                                        class="me-3 rounded-circle avatar-xs flex-shrink-0"
                                                        alt="user-pic">
                                                    <div class="flex-grow-1">
                                                        <a href="#!" class="stretched-link">
                                                            <h6 class="mt-0 mb-1 fs-13 fw-semibold">Angela Bernier</h6>
                                                        </a>
                                                        <div class="fs-13 text-muted">
                                                            <p class="mb-1">Answered to your comment on the cash flow
                                                                forecast's
                                                                graph 🔔.</p>
                                                        </div>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> 48 min
                                                                ago</span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input" type="checkbox" value=""
                                                                id="all-notification-check02">
                                                            <label class="form-check-label"
                                                                for="all-notification-check02"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div
                                                class="text-reset notification-item d-block dropdown-item position-relative">
                                                <div class="d-flex">
                                                    <div class="avatar-xs me-3 flex-shrink-0">
                                                        <span
                                                            class="avatar-title bg-danger-subtle text-danger rounded-circle fs-16">
                                                            <i class='bx bx-message-square-dots'></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <a href="#!" class="stretched-link">
                                                            <h6 class="mt-0 mb-2 fs-13 lh-base">You have received <b
                                                                    class="text-success">20</b> new messages in the
                                                                conversation
                                                            </h6>
                                                        </a>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> 2 hrs ago</span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input" type="checkbox" value=""
                                                                id="all-notification-check03">
                                                            <label class="form-check-label"
                                                                for="all-notification-check03"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div
                                                class="text-reset notification-item d-block dropdown-item position-relative">
                                                <div class="d-flex">
                                                    <img src="{{ asset('admin_assets/assets/images/users/avatar-8.jpg') }}"
                                                        class="me-3 rounded-circle avatar-xs flex-shrink-0"
                                                        alt="user-pic">
                                                    <div class="flex-grow-1">
                                                        <a href="#!" class="stretched-link">
                                                            <h6 class="mt-0 mb-1 fs-13 fw-semibold">Maureen Gibson</h6>
                                                        </a>
                                                        <div class="fs-13 text-muted">
                                                            <p class="mb-1">We talked about a project on linkedin.</p>
                                                        </div>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> 4 hrs ago</span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input" type="checkbox" value=""
                                                                id="all-notification-check04">
                                                            <label class="form-check-label"
                                                                for="all-notification-check04"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="my-3 text-center view-all">
                                                <button type="button"
                                                    class="btn btn-soft-success waves-effect waves-light">View
                                                    All Notifications <i
                                                        class="ri-arrow-right-line align-middle"></i></button>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="tab-pane fade py-2 ps-2" id="messages-tab" role="tabpanel"
                                        aria-labelledby="messages-tab">
                                        <div data-simplebar style="max-height: 300px;" class="pe-2">
                                            <div class="text-reset notification-item d-block dropdown-item">
                                                <div class="d-flex">
                                                    <img src="{{ asset('admin_assets/assets/images/users/avatar-3.jpg') }}"
                                                        class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                                    <div class="flex-grow-1">
                                                        <a href="#!" class="stretched-link">
                                                            <h6 class="mt-0 mb-1 fs-13 fw-semibold">James Lemire</h6>
                                                        </a>
                                                        <div class="fs-13 text-muted">
                                                            <p class="mb-1">We talked about a project on linkedin.</p>
                                                        </div>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> 30 min
                                                                ago</span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input" type="checkbox" value=""
                                                                id="messages-notification-check01">
                                                            <label class="form-check-label"
                                                                for="messages-notification-check01"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="text-reset notification-item d-block dropdown-item">
                                                <div class="d-flex">
                                                    <img src="{{ asset('admin_assets/assets/images/users/avatar-2.jpg') }}"
                                                        class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                                    <div class="flex-grow-1">
                                                        <a href="#!" class="stretched-link">
                                                            <h6 class="mt-0 mb-1 fs-13 fw-semibold">Angela Bernier</h6>
                                                        </a>
                                                        <div class="fs-13 text-muted">
                                                            <p class="mb-1">Answered to your comment on the cash flow
                                                                forecast's
                                                                graph 🔔.</p>
                                                        </div>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> 2 hrs ago</span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input" type="checkbox" value=""
                                                                id="messages-notification-check02">
                                                            <label class="form-check-label"
                                                                for="messages-notification-check02"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="text-reset notification-item d-block dropdown-item">
                                                <div class="d-flex">
                                                    <img src="{{ asset('admin_assets/assets/images/users/avatar-6.jpg') }}"
                                                        class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                                    <div class="flex-grow-1">
                                                        <a href="#!" class="stretched-link">
                                                            <h6 class="mt-0 mb-1 fs-13 fw-semibold">Kenneth Brown</h6>
                                                        </a>
                                                        <div class="fs-13 text-muted">
                                                            <p class="mb-1">Mentionned you in his comment on 📃 invoice
                                                                #12501.
                                                            </p>
                                                        </div>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> 10 hrs
                                                                ago</span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input" type="checkbox" value=""
                                                                id="messages-notification-check03">
                                                            <label class="form-check-label"
                                                                for="messages-notification-check03"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="text-reset notification-item d-block dropdown-item">
                                                <div class="d-flex">
                                                    <img src="{{ asset('admin_assets/assets/images/users/avatar-8.jpg') }}"
                                                        class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                                    <div class="flex-grow-1">
                                                        <a href="#!" class="stretched-link">
                                                            <h6 class="mt-0 mb-1 fs-13 fw-semibold">Maureen Gibson</h6>
                                                        </a>
                                                        <div class="fs-13 text-muted">
                                                            <p class="mb-1">We talked about a project on linkedin.</p>
                                                        </div>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> 3 days
                                                                ago</span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input" type="checkbox" value=""
                                                                id="messages-notification-check04">
                                                            <label class="form-check-label"
                                                                for="messages-notification-check04"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="my-3 text-center view-all">
                                                <button type="button"
                                                    class="btn btn-soft-success waves-effect waves-light">View
                                                    All Messages <i
                                                        class="ri-arrow-right-line align-middle"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade p-4" id="alerts-tab" role="tabpanel"
                                        aria-labelledby="alerts-tab"></div>

                                    <div class="notification-actions" id="notification-actions">
                                        <div class="d-flex text-muted justify-content-center">
                                            Select <div id="select-content" class="text-body fw-semibold px-1">0</div>
                                            Result <button type="button" class="btn btn-link link-danger p-0 ms-3"
                                                data-bs-toggle="modal"
                                                data-bs-target="#removeNotificationModal">Remove</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="dropdown ms-sm-3 header-item topbar-user">
                            <button type="button" class="btn material-shadow-none" id="page-header-user-dropdown"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="d-flex align-items-center">
                                    <img class="rounded-circle header-profile-user"
                                        src="{{ asset('admin_assets/assets/images/users/user-dummy-img.jpg') }}"
                                        alt="Header Avatar">
                                    <span class="text-start ms-xl-2">
                                        <span
                                            class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">{{Auth::user()->name ?? ''}}</span>
                                        {{--<span
                                            class="d-none d-xl-block ms-1 fs-12 user-name-sub-text">Admin</span>--}}
                                    </span>
                                </span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <!-- item-->
                                <h6 class="dropdown-header">Welcome !</h6>

                                <!--<a class="dropdown-item" href="{{ route('admin.settings') }}"><i class="mdi mdi-cog-outline text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Settings</span></a>-->
                                <!-- <a class="dropdown-item" href="#"><i class="mdi mdi-lock text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Lock screen</span></a> -->
                                <a class="dropdown-item" href="{{ route("admin.logout") }}"><i
                                        class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> <span
                                        class="align-middle" data-key="t-logout">Logout</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- removeNotificationModal -->
        <div id="removeNotificationModal" class="modal fade zoomIn" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                            id="NotificationModalbtn-close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mt-2 text-center">
                            <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                                colors="primary:#f7b84b,secondary:#f06548" style="width:100px;height:100px"></lord-icon>
                            <div class="mt-4 pt-2 fs-15 mx-4 mx-sm-5">
                                <h4>Are you sure ?</h4>
                                <p class="text-muted mx-4 mb-0">Are you sure you want to remove this Notification ?</p>
                            </div>
                        </div>
                        <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                            <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn w-sm btn-danger" id="delete-notification">Yes, Delete
                                It!</button>
                        </div>
                    </div>

                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- ========== App Menu ========== -->
        <div class="app-menu navbar-menu">
            <!-- LOGO -->
            <div class="navbar-brand-box">
                <!-- Dark Logo-->
                <a href="{{ route('admin.dashboard') }}" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="{{ asset('admin_assets/site_logo_sm.png') }}" alt="{{env('APP_NAME')}}"
                            height="36">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ asset('admin_assets/site_logo.png') }}"
                            alt="{{env('APP_NAME')}}" height="50">
                    </span>
                </a>
                <!-- Light Logo-->
                <a href="{{ route('admin.dashboard') }}" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="{{ asset('admin_assets/site_logo_sm.png') }}" alt="{{env('APP_NAME')}}"
                            height="36">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ asset('admin_assets/site_logo.png') }}"
                            alt="{{env('APP_NAME')}}" height="50">
                    </span>
                </a>
                <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
                    id="vertical-hover">
                    <i class="ri-record-circle-line"></i>
                </button>
            </div>

            <div class="dropdown sidebar-user m-1 rounded">
                <button type="button" class="btn material-shadow-none" id="page-header-user-dropdown"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="d-flex align-items-center gap-2">
                        <img class="rounded header-profile-user"
                            src="{{ asset('admin_assets/assets/images/users/avatar-1.jpg') }}" alt="Header Avatar">
                        <span class="text-start">
                            <span class="d-block fw-medium sidebar-user-name-text">Anna Adame</span>
                            <span class="d-block fs-14 sidebar-user-name-sub-text"><i
                                    class="ri ri-circle-fill fs-10 text-success align-baseline"></i> <span
                                    class="align-middle">Online</span></span>
                        </span>
                    </span>
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                    <!-- item-->
                    <h6 class="dropdown-header">Welcome Anna!</h6>
                    <a class="dropdown-item" href="#"><i
                            class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i> <span
                            class="align-middle">Profile</span></a>
                    <a class="dropdown-item" href="#"><i
                            class="mdi mdi-message-text-outline text-muted fs-16 align-middle me-1"></i> <span
                            class="align-middle">Messages</span></a>
                    <a class="dropdown-item" href="#"><i
                            class="mdi mdi-calendar-check-outline text-muted fs-16 align-middle me-1"></i> <span
                            class="align-middle">Taskboard</span></a>
                    <a class="dropdown-item" href="#"><i
                            class="mdi mdi-lifebuoy text-muted fs-16 align-middle me-1"></i> <span
                            class="align-middle">Help</span></a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#"><i class="mdi mdi-wallet text-muted fs-16 align-middle me-1"></i>
                        <span class="align-middle">Balance : <b>$5971.67</b></span></a>
                    <a class="dropdown-item" href="#"><span
                            class="badge bg-success-subtle text-success mt-1 float-end">New</span><i
                            class="mdi mdi-cog-outline text-muted fs-16 align-middle me-1"></i> <span
                            class="align-middle">Settings</span></a>
                    <a class="dropdown-item" href="#"><i class="mdi mdi-lock text-muted fs-16 align-middle me-1"></i>
                        <span class="align-middle">Lock screen</span></a>
                    <a class="dropdown-item" href="#"><i class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i>
                        <span class="align-middle" data-key="t-logout">Logout</span></a>
                </div>
            </div>
            <div id="scrollbar">
                <div class="container-fluid">


                    <div id="two-column-menu">
                    </div>
                    <ul class="navbar-nav" id="navbar-nav">
                        <li class="menu-title"><span data-key="t-menu">Menu</span></li>
                        @can('dashboard')
                            <li class="nav-item">
                                <a class="nav-link menu-link {{ Route::currentRouteName() == 'admin.dashboard' ? 'active' : '' }}"
                                    href="{{ route('admin.dashboard') }}" role="button" aria-expanded="false">
                                    <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboard</span>
                                </a>
                            </li>
                        @endcan



                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#MasterMenu" data-bs-toggle="collapse" role="button"
                                aria-expanded="{{ in_array(Route::currentRouteName(), ['admin.membership_plans', 'admin.membership_plans.create', 'admin.membership_plans.edit', 'admin.body_types', 'admin.body_types.create', 'admin.body_types.edit', 'admin.bothering_issues', 'admin.bothering_issues.create', 'admin.bothering_issues.edit', 'admin.main_goals', 'admin.main_goals.create', 'admin.main_goals.edit', 'admin.best_shapes', 'admin.best_shapes.create', 'admin.best_shapes.edit', 'admin.weight_changes', 'admin.weight_changes.create', 'admin.weight_changes.edit', 'admin.tai_chi_familiarities', 'admin.tai_chi_familiarities.create', 'admin.tai_chi_familiarities.edit', 'admin.workout_preferences', 'admin.workout_preferences.create', 'admin.workout_preferences.edit', 'admin.training_frequencies', 'admin.training_frequencies.create', 'admin.training_frequencies.edit', 'admin.workout_durations', 'admin.workout_durations.create', 'admin.workout_durations.edit', 'admin.water_intakes', 'admin.water_intakes.create', 'admin.water_intakes.edit', 'admin.energy_levels', 'admin.energy_levels.create', 'admin.energy_levels.edit', 'admin.sleep_hours', 'admin.sleep_hours.create', 'admin.sleep_hours.edit', 'admin.special_occasions', 'admin.special_occasions.create', 'admin.special_occasions.edit']) ? 'true' : 'false' }}"
                                aria-controls="MasterMenu">
                                <i class="ri-list-check"></i> <span data-key="t-master">Master</span>
                            </a>
                            <div class="collapse menu-dropdown {{ in_array(Route::currentRouteName(), ['admin.membership_plans', 'admin.membership_plans.create', 'admin.membership_plans.edit', 'admin.body_types', 'admin.body_types.create', 'admin.body_types.edit', 'admin.bothering_issues', 'admin.bothering_issues.create', 'admin.bothering_issues.edit', 'admin.main_goals', 'admin.main_goals.create', 'admin.main_goals.edit', 'admin.best_shapes', 'admin.best_shapes.create', 'admin.best_shapes.edit', 'admin.weight_changes', 'admin.weight_changes.create', 'admin.weight_changes.edit', 'admin.tai_chi_familiarities', 'admin.tai_chi_familiarities.create', 'admin.tai_chi_familiarities.edit', 'admin.workout_preferences', 'admin.workout_preferences.create', 'admin.workout_preferences.edit', 'admin.training_frequencies', 'admin.training_frequencies.create', 'admin.training_frequencies.edit', 'admin.workout_durations', 'admin.workout_durations.create', 'admin.workout_durations.edit', 'admin.water_intakes', 'admin.water_intakes.create', 'admin.water_intakes.edit', 'admin.energy_levels', 'admin.energy_levels.create', 'admin.energy_levels.edit', 'admin.sleep_hours', 'admin.sleep_hours.create', 'admin.sleep_hours.edit', 'admin.special_occasions', 'admin.special_occasions.create', 'admin.special_occasions.edit']) ? 'show' : '' }}"
                                id="MasterMenu">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('admin.membership_plans') }}"
                                            class="nav-link {{ in_array(Route::currentRouteName(), ['admin.membership_plans', 'admin.membership_plans.create', 'admin.membership_plans.edit']) ? 'active' : '' }}"
                                            data-key="t-membership-plans">Membership Plans</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.body_types') }}"
                                            class="nav-link {{ in_array(Route::currentRouteName(), ['admin.body_types', 'admin.body_types.create', 'admin.body_types.edit']) ? 'active' : '' }}"
                                            data-key="t-body-types">Body Types</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.bothering_issues') }}"
                                            class="nav-link {{ in_array(Route::currentRouteName(), ['admin.bothering_issues', 'admin.bothering_issues.create', 'admin.bothering_issues.edit']) ? 'active' : '' }}"
                                            data-key="t-bothering-issues">Bothering Issues</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.main_goals') }}"
                                            class="nav-link {{ in_array(Route::currentRouteName(), ['admin.main_goals', 'admin.main_goals.create', 'admin.main_goals.edit']) ? 'active' : '' }}"
                                            data-key="t-main-goals">Main Goals</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.best_shapes') }}"
                                            class="nav-link {{ in_array(Route::currentRouteName(), ['admin.best_shapes', 'admin.best_shapes.create', 'admin.best_shapes.edit']) ? 'active' : '' }}"
                                            data-key="t-best-shapes">Best Shapes</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.weight_changes') }}"
                                            class="nav-link {{ in_array(Route::currentRouteName(), ['admin.weight_changes', 'admin.weight_changes.create', 'admin.weight_changes.edit']) ? 'active' : '' }}"
                                            data-key="t-weight-changes">Weight Changes</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.tai_chi_familiarities') }}"
                                            class="nav-link {{ in_array(Route::currentRouteName(), ['admin.tai_chi_familiarities', 'admin.tai_chi_familiarities.create', 'admin.tai_chi_familiarities.edit']) ? 'active' : '' }}"
                                            data-key="t-tai-chi-familiarities">Tai Chi Familiarities</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.workout_preferences') }}"
                                            class="nav-link {{ in_array(Route::currentRouteName(), ['admin.workout_preferences', 'admin.workout_preferences.create', 'admin.workout_preferences.edit']) ? 'active' : '' }}"
                                            data-key="t-workout-preferences">Workout Preferences</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.training_frequencies') }}"
                                            class="nav-link {{ in_array(Route::currentRouteName(), ['admin.training_frequencies', 'admin.training_frequencies.create', 'admin.training_frequencies.edit']) ? 'active' : '' }}"
                                            data-key="t-training-frequencies">Training Frequencies</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.workout_durations') }}"
                                            class="nav-link {{ in_array(Route::currentRouteName(), ['admin.workout_durations', 'admin.workout_durations.create', 'admin.workout_durations.edit']) ? 'active' : '' }}"
                                            data-key="t-workout-durations">Workout Durations</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.water_intakes') }}"
                                            class="nav-link {{ in_array(Route::currentRouteName(), ['admin.water_intakes', 'admin.water_intakes.create', 'admin.water_intakes.edit']) ? 'active' : '' }}"
                                            data-key="t-water-intakes">Water Intakes</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.energy_levels') }}"
                                            class="nav-link {{ in_array(Route::currentRouteName(), ['admin.energy_levels', 'admin.energy_levels.create', 'admin.energy_levels.edit']) ? 'active' : '' }}"
                                            data-key="t-energy-levels">Energy Levels</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.sleep_hours') }}"
                                            class="nav-link {{ in_array(Route::currentRouteName(), ['admin.sleep_hours', 'admin.sleep_hours.create', 'admin.sleep_hours.edit']) ? 'active' : '' }}"
                                            data-key="t-sleep-hours">Sleep Hours</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.special_occasions') }}"
                                            class="nav-link {{ in_array(Route::currentRouteName(), ['admin.special_occasions', 'admin.special_occasions.create', 'admin.special_occasions.edit']) ? 'active' : '' }}"
                                            data-key="t-special-occasions">Special Occasions</a>
                                    </li>
                                </ul>
                            </div>
                        </li>





                        <!-- Customers Menu -->
                        <li class="nav-item">
                            <a class="nav-link menu-link {{ in_array(Route::currentRouteName(), ['admin.customers', 'admin.customers.list']) ? 'active' : '' }}" href="{{ route('admin.customers') }}">
                                <i class="ri-group-fill"></i> <span data-key="t-customers">Customers</span>
                            </a>
                        </li>



                        <!-- Banners Menu 
                        <li class="nav-item">
                            <a class="nav-link menu-link {{ in_array(Route::currentRouteName(), ['admin.banners', 'admin.banners.create', 'admin.banners.edit']) ? 'active' : '' }}" href="{{ route('admin.banners') }}">
                                <i class="ri-image-line"></i> <span data-key="t-banners">Banners</span>
                            </a>
                        </li>
                        -->
                        <!-- Contact Us Menu -->
                        <li class="nav-item">
                            <a class="nav-link menu-link {{ in_array(Route::currentRouteName(), ['admin.contact_us']) ? 'active' : '' }}" href="{{ route('admin.contact_us') }}">
                                <i class="ri-image-line"></i> <span data-key="t-banners">Contact Us</span>
                            </a>
                        </li>

                        

                        <!-- Home Management Menu 
                        <li class="nav-item">
                            <a class="nav-link menu-link {{ in_array(Route::currentRouteName(), ['admin.home_sections', 'admin.home_sections.create', 'admin.home_sections.edit']) ? 'active' : '' }}" href="{{ route('admin.home_sections') }}">
                                <i class="ri-home-7-line"></i> <span data-key="t-home-management">Home Management</span>
                            </a>
                        </li>
                        -->

                        <!-- CMS Menu -->
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#CmsMenu" data-bs-toggle="collapse" role="button"
                                aria-expanded="{{ in_array(Route::currentRouteName(), ['admin.cms_pages', 'admin.cms_pages.create', 'admin.cms_pages.edit', 'admin.faqs', 'admin.faqs.create', 'admin.faqs.edit']) ? 'true' : 'false' }}"
                                aria-controls="CmsMenu">
                                <i class="ri-file-text-line"></i> <span data-key="t-cms">CMS</span>
                            </a>
                            <div class="collapse menu-dropdown {{ in_array(Route::currentRouteName(), ['admin.cms_pages', 'admin.cms_pages.create', 'admin.cms_pages.edit', 'admin.faqs', 'admin.faqs.create', 'admin.faqs.edit']) ? 'show' : '' }}"
                                id="CmsMenu">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('admin.cms_pages') }}"
                                            class="nav-link {{ in_array(Route::currentRouteName(), ['admin.cms_pages', 'admin.cms_pages.create', 'admin.cms_pages.edit']) ? 'active' : '' }}"
                                            data-key="t-pages">Pages</a>
                                    </li>
                                     <li class="nav-item">
                                        <a href="{{ route('admin.faqs') }}"
                                            class="nav-link {{ in_array(Route::currentRouteName(), ['admin.faqs', 'admin.faqs.create', 'admin.faqs.edit']) ? 'active' : '' }}"
                                            data-key="t-pages">FAQS</a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <!-- Exercise Courses Menu -->
                        <li class="nav-item">
                            <a class="nav-link menu-link {{ in_array(Route::currentRouteName(), ['admin.exercise_courses', 'admin.exercise_courses.show']) ? 'active' : '' }}" href="{{ route('admin.exercise_courses') }}">
                                <i class="ri-video-line"></i> <span data-key="t-exercise-courses">Exercise Courses</span>
                            </a>
                        </li>

                        <!-- Workouts Menu -->
                        <li class="nav-item">
                            <a class="nav-link menu-link {{ in_array(Route::currentRouteName(), ['admin.workouts.index', 'admin.workouts.create', 'admin.workouts.edit']) ? 'active' : '' }}" href="{{ route('admin.workouts.index') }}">
                                <i class="ri-run-line"></i> <span data-key="t-workouts">Workouts</span>
                            </a>
                        </li>

                         <li class="nav-item">
                            <a class="nav-link menu-link {{ in_array(Route::currentRouteName(), ['admin.public_notifications', 'admin.public_notifications.create']) ? 'active' : '' }}"
                                href="{{ route('admin.public_notifications') }}" role="button" aria-expanded="false">
                                <i class="ri-notification-3-line"></i> <span data-key="t-public-notifications">Public Notifications</span>
                            </a>
                        </li>


                        @if(auth()->user()->can("roles") || auth()->user()->can("users") || auth()->user()->can("roles-create") || auth()->user()->can("users-create") || auth()->user()->can("roles-edit") || auth()->user()->can("users-edit"))

                            <li class="nav-item">
                                <a class="nav-link menu-link" href="#Settings" data-bs-toggle="collapse" role="button"
                                    aria-expanded="{{ in_array(Route::currentRouteName(), ['admin.roles', 'admin.logs', 'admin.roles.edit', 'admin.roles.create', 'admin.users', 'admin.create', 'admin.edit']) ? 'true' : 'false' }}"
                                    aria-controls="sidebarAdvanceUI">
                                    <i class="ri-settings-2-line"></i> <span data-key="t-advance-ui">Administration</span>
                                </a>
                                <div class="collapse menu-dropdown {{ in_array(Route::currentRouteName(), ['admin.roles', 'admin.roles.edit', 'admin.roles.create', 'admin.users', 'admin.create', 'admin.edit', 'admin.logs']) ? 'show' : '' }}"
                                    id="Settings">
                                    <ul class="nav nav-sm flex-column">
                                        @can("users")
                                            <li class="nav-item d-none">
                                                <a href="{{ route('admin.users') }}"
                                                    class="nav-link {{ in_array(Route::currentRouteName(), ['admin.users', 'admin.create', 'admin.edit']) ? 'active' : '' }}"
                                                    data-key="t-sweet-alerts">Users</a>
                                            </li>
                                        @endcan

                                        @can("roles")
                                            <li class="nav-item d-none">
                                                <a href="{{ route("admin.roles") }}"
                                                    class="nav-link {{ in_array(Route::currentRouteName(), ['admin.roles', 'admin.roles.edit', 'admin.roles.create']) ? 'active' : '' }}"
                                                    data-key="t-nestable-list">Role</a>
                                            </li>
                                        @endcan
                                        {{--<li class="nav-item">
                                            <a href="#" class="nav-link" data-key="t-nestable-list">Role Module</a>
                                        </li>--}}

                                        <li class="nav-item">
                                            <a href="{{ route("admin.logs") }}"
                                                class="nav-link {{ in_array(Route::currentRouteName(), ['admin.logs']) ? 'active' : '' }}"
                                                data-key="t-nestable-list">Login Tracks</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route("admin.settings") }}"
                                                class="nav-link {{ in_array(Route::currentRouteName(), ['admin.settings']) ? 'active' : '' }}"
                                                data-key="t-nestable-list">Site Settings</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        @endif

                        @if(auth()->user()->can('reports'))
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#reportList" data-bs-toggle="collapse" role="button"
                                aria-expanded="{{ in_array(Route::currentRouteName(), ['admin.vendors_report','admin.customers_report','admin.vouchers_report']) ? 'true' : 'false' }}"
                                aria-controls="reportList">
                                <i class="ri-line-chart-line"></i> <span data-key="t-cms">Reports</span>
                            </a>
                            <div class="collapse menu-dropdown {{ in_array(Route::currentRouteName(),['admin.vendors_report','admin.customers_report','admin.vouchers_report']) ? 'show' : '' }}"
                                id="reportList">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('admin.customers_report') }}"
                                            class="nav-link {{ in_array(Route::currentRouteName(), ['admin.customers_report']) ? 'active' : '' }}"
                                            data-key="t-pages">Customers</a>
                                    </li>


                                   
                                </ul>
                            </div>
                        </li>
                        @endif

                    </ul>
                </div>
                <!-- Sidebar -->
            </div>

            <div class="sidebar-background"></div>
        </div>
        <!-- Left Sidebar End -->
        <!-- Vertical Overlay-->
        <div class="vertical-overlay"></div>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div
                                class="page-title-box d-sm-flex align-items-center justify-content-between bg-galaxy-transparent">
                                <h4 class="mb-sm-0">{{$page_heading}}</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a
                                                href="javascript: void(0);">{{env('APP_NAME')}}</a></li>
                                        <li class="breadcrumb-item active">{{$page_heading}}</li>
                                    </ol>
                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    @yield('content')
                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <script>document.write(new Date().getFullYear())</script> © {{env('APP_NAME')}}.
                        </div>
                        <!-- <div class="col-sm-6">
                            <div class="text-sm-end d-none d-sm-block">
                                Design & Develop by Themesbrand
                            </div>
                        </div> -->
                    </div>
                </div>
            </footer>
        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->



    <!--start back-to-top-->
    <button onclick="topFunction()" class="btn btn-danger btn-icon" id="back-to-top">
        <i class="ri-arrow-up-line"></i>
    </button>
    <!--end back-to-top-->

    <!--preloader-->
    <div id="preloader">
        <div id="status">
            <div class="spinner-border text-primary avatar-sm" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script src="{{ asset('admin_assets/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin_assets/assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('admin_assets/assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('admin_assets/assets/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('admin_assets/assets/js/pages/plugins/lord-icon-2.1.0.js') }}"></script>
    <script src="{{ asset('admin_assets/assets/js/plugins.js') }}"></script>

    <!-- apexcharts -->
    <script src="{{ asset('admin_assets/assets/libs/apexcharts/apexcharts.min.js') }}"></script>

    <!-- Vector map-->
    <script src="{{ asset('admin_assets/assets/libs/jsvectormap/js/jsvectormap.min.js') }}"></script>
    <script src="{{ asset('admin_assets/assets/libs/jsvectormap/maps/world-merc.js') }}"></script>

    <!-- Dashboard init -->
    <script src="{{ asset('admin_assets/assets/js/pages/dashboard-crm.init.js') }}"></script>
    <script src="{{ asset('admin_assets/assets/js/pages/dashboard-analytics.init.js') }}"></script>

    <!-- prismjs plugin -->
    <script src="{{ asset('admin_assets/assets/libs/prismjs/prism.js') }}"></script>

    <!-- google maps api -->
    <script
        src="https://maps.google.com/maps/api/js?key={{ config('global.google_map_key') }}&libraries=places"></script>

    <!-- gmaps plugins -->
    <script src="{{ asset('admin_assets/assets/libs/gmaps/gmaps.min.js') }}"></script>

    <!-- gmaps init -->
    <script src="{{ asset('admin_assets/assets/js/pages/gmaps.init.js') }}"></script>

    <!-- jQuery + validation (CDN fallback) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/additional-methods.min.js"></script>
    <!-- Toastify fallback script (CDN) to ensure toast notifications are available without document.write -->
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <!-- Toastr JS (CDN) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <!-- App js -->
    <script src="{{ asset('admin_assets/assets/js/app.js') }}"></script>
    <script src="{{ asset('admin_assets/assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{asset('/')}}js/WebApp.js"></script>
    <script type="text/javascript">
        WebApp.init({
            site_url: '{{ url('') }}', // Replace with your actual site URL
            base_url: '/', // Optional: Root relative path
            site_name: '' // Optional
        });

        // Detect and send user timezone to server
        (function () {
            // Get timezone from browser
            const timezone = Intl.DateTimeFormat().resolvedOptions().timeZone;

            // Check if timezone is already stored in cookie
            const storedTimezone = document.cookie.split('; ').find(row => row.startsWith('user_timezone='));

            if (!storedTimezone || storedTimezone.split('=')[1] !== timezone) {
                // Store in cookie (expires in 1 year)
                const expiryDate = new Date();
                expiryDate.setFullYear(expiryDate.getFullYear() + 1);
                document.cookie = `user_timezone=${timezone}; expires=${expiryDate.toUTCString()}; path=/`;

                // Send to server via AJAX
                fetch('{{ route("admin.set_timezone") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ timezone: timezone })
                }).catch(error => console.log('Timezone detection error:', error));
            }
        })();
    </script>

    @yield('script')

    <!-- Firebase SDK (Compat) -->
    <script src="https://www.gstatic.com/firebasejs/9.0.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.0.0/firebase-database-compat.js"></script>

    <script>
        // Firebase configuration
        const firebaseConfig = {
            apiKey: "{{ env('FIREBASE_API_KEY') }}",
            authDomain: "{{ env('FIREBASE_AUTH_DOMAIN') }}",
            databaseURL: "{{ env('FIREBASE_DATABASE_URL') }}",
            projectId: "{{ env('FIREBASE_PROJECT_ID') }}",
            storageBucket: "{{ env('FIREBASE_STORAGE_BUCKET') }}",
            messagingSenderId: "{{ env('FIREBASE_MESSAGING_SENDER_ID') }}",
            appId: "{{ env('FIREBASE_APP_ID') }}"
        };

        // Initialize Firebase
        if (!firebase.apps.length) {
            firebase.initializeApp(firebaseConfig);
        }
        const database = firebase.database();
        const pageLoadTime = Math.floor(Date.now() / 1000);
        const currentRoute = "{{ Route::currentRouteName() }}";
        const currentId = "{{ request()->route('id') }}";

        // Listen for AdminNotifications
        const processedNotifications = JSON.parse(sessionStorage.getItem('processedAdminNotifications') || '{}');
        database.ref('AdminNotifications')
            .orderByKey()
            .startAt(String(pageLoadTime))
            .on('child_added', (snapshot) => {
                const notificationId = snapshot.key;
                if (processedNotifications[notificationId]) return;

                const notification = snapshot.val();
                if (!notification || !notification.description) return;

                // Mark as processed to prevent duplicate toasts and reload loops
                processedNotifications[notificationId] = true;
                sessionStorage.setItem('processedAdminNotifications', JSON.stringify(processedNotifications));

                // Show toast notification
                // toastr.info(notification.description, notification.title, {
                //     timeOut: 10000,
                //     progressBar: true,
                //     closeButton: true,
                //     onclick: function() {
                //         // if (notification.ticket_id) {
                //         //     window.location.href = "{{ url('admin/tickets/detail') }}/" + notification.ticket_id;
                //         // } 
                //     }
                // });

                // Page reload logic
               
            });
    </script>
</body>

</html>