@extends('admin.templates.layout')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">{{ $page_heading }}</h4>
            <div class="page-title-right">
                <a href="#" class="btn btn-success"><i class="ri-add-line align-bottom me-1"></i> Add Course</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Static Course 1 -->
    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="card ribbon-box border shadow-none mb-lg-0">
            <div class="card-body">
                <div class="ribbon ribbon-primary ribbon-shape">New</div>
                <img src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?q=80&w=600&auto=format&fit=crop" alt="" class="img-fluid rounded mb-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="badge bg-success-subtle text-success">8 Mins • Easy</span>
                    <i class="ri-lock-unlock-line text-muted"></i>
                </div>
                <h5 class="fs-15 mb-2"><a href="{{ route('admin.exercise_courses.show', 1) }}" class="text-dark">Anti-Aging Tai Chi Walk</a></h5>
                <p class="text-muted mb-3">A gentle, easy-to-follow routine designed to promote vitality and longevity.</p>
                <div class="mt-auto">
                    <a href="{{ route('admin.exercise_courses.show', 1) }}" class="btn btn-soft-primary w-100">View Details</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Static Course 2 -->
    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="card ribbon-box border shadow-none mb-lg-0">
            <div class="card-body">
                <img src="https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?q=80&w=600&auto=format&fit=crop" alt="" class="img-fluid rounded mb-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="badge bg-warning-subtle text-warning">15 Mins • Intermediate</span>
                    <i class="ri-lock-line text-muted"></i>
                </div>
                <h5 class="fs-15 mb-2"><a href="{{ route('admin.exercise_courses.show', 2) }}" class="text-dark">Morning Flow Energy</a></h5>
                <p class="text-muted mb-3">Start your day with dynamic movements to awaken your senses.</p>
                <div class="mt-auto">
                    <a href="{{ route('admin.exercise_courses.show', 2) }}" class="btn btn-soft-primary w-100">View Details</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Static Course 3 -->
    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="card ribbon-box border shadow-none mb-lg-0">
            <div class="card-body">
                <img src="https://images.unsplash.com/photo-1552845108-5f782c113ab1?q=80&w=600&auto=format&fit=crop" alt="" class="img-fluid rounded mb-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="badge bg-danger-subtle text-danger">20 Mins • Advanced</span>
                    <i class="ri-lock-line text-muted"></i>
                </div>
                <h5 class="fs-15 mb-2"><a href="{{ route('admin.exercise_courses.show', 3) }}" class="text-dark">Deep Relaxation Sequence</a></h5>
                <p class="text-muted mb-3">Release deep tension and stress with advanced stretching.</p>
                <div class="mt-auto">
                    <a href="{{ route('admin.exercise_courses.show', 3) }}" class="btn btn-soft-primary w-100">View Details</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
