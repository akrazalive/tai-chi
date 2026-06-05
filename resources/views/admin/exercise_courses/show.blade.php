@extends('admin.templates.layout')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">{{ $page_heading }}</h4>
            <div class="page-title-right">
                <a href="{{ route('admin.exercise_courses') }}" class="btn btn-light"><i class="ri-arrow-left-line align-bottom me-1"></i> Back to Courses</a>
                <a href="#" class="btn btn-primary"><i class="ri-edit-line align-bottom me-1"></i> Edit Course</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                @if($id == 1)
                    <img src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?q=80&w=1200&auto=format&fit=crop" alt="" class="img-fluid rounded mb-4" style="width: 100%; height: 400px; object-fit: cover;">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-success-subtle text-success fs-14 px-3 py-2 me-3">8 Mins</span>
                        <span class="badge bg-info-subtle text-info fs-14 px-3 py-2 me-3">Easy</span>
                        <span class="badge bg-warning-subtle text-warning fs-14 px-3 py-2"><i class="ri-fire-fill"></i> 45 Kcal</span>
                    </div>
                    <h2 class="mb-3">Anti-Aging Tai Chi Walk</h2>
                    <p class="text-muted fs-15 mb-4">A gentle, easy-to-follow routine designed to promote vitality, longevity, and balance. This course focuses on fundamental Tai Chi walking movements that stimulate energy flow and improve cardiovascular health without stressing the joints.</p>
                @else
                    <img src="https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?q=80&w=1200&auto=format&fit=crop" alt="" class="img-fluid rounded mb-4" style="width: 100%; height: 400px; object-fit: cover;">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-success-subtle text-success fs-14 px-3 py-2 me-3">15 Mins</span>
                        <span class="badge bg-info-subtle text-info fs-14 px-3 py-2 me-3">Intermediate</span>
                        <span class="badge bg-warning-subtle text-warning fs-14 px-3 py-2"><i class="ri-fire-fill"></i> 80 Kcal</span>
                    </div>
                    <h2 class="mb-3">Morning Flow Energy</h2>
                    <p class="text-muted fs-15 mb-4">Start your day with dynamic movements to awaken your senses and increase flexibility. This sequence incorporates moderate stretching and flowing forms.</p>
                @endif
                
                <h5 class="mb-3">Course Curriculum</h5>
                <div class="accordion custom-accordionwithicon accordion-border-box" id="curriculumAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                <i class="ri-play-circle-line me-2 text-primary"></i> 1. Warm-up & Breathing (2:00)
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#curriculumAccordion">
                            <div class="accordion-body">
                                Start with deep belly breathing to center the mind and prepare the body for movement. Includes gentle neck and shoulder rolls.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                <i class="ri-play-circle-line me-2 text-primary"></i> 2. The Core Walk (4:00)
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#curriculumAccordion">
                            <div class="accordion-body">
                                The main segment focusing on the slow, deliberate steps of Tai Chi walking. Emphasizes weight transfer and balance.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                <i class="ri-play-circle-line me-2 text-primary"></i> 3. Cool Down (2:00)
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#curriculumAccordion">
                            <div class="accordion-body">
                                Return to a resting state with closing energy gathering movements and final deep breaths.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header border-bottom-dashed">
                <h5 class="card-title mb-0">Course Information</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <i class="ri-user-star-line text-muted fs-16"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-1">Instructor</h6>
                            <p class="text-muted mb-0">Male Coach (Master Chen)</p>
                        </div>
                    </li>
                    <li class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <i class="ri-group-line text-muted fs-16"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-1">Enrolled Users</h6>
                            <p class="text-muted mb-0">1,245</p>
                        </div>
                    </li>
                    <li class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <i class="ri-star-fill text-warning fs-16"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-1">Rating</h6>
                            <p class="text-muted mb-0">4.8 (120 reviews)</p>
                        </div>
                    </li>
                    <li class="d-flex">
                        <div class="flex-shrink-0">
                            <i class="ri-lock-line text-muted fs-16"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-1">Access Level</h6>
                            <p class="text-muted mb-0">Premium / VIP Only</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <div class="card">
            <div class="card-header border-bottom-dashed">
                <h5 class="card-title mb-0">Associated Goals</h5>
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge bg-light text-body fs-13">Anti-Aging</span>
                    <span class="badge bg-light text-body fs-13">Flexibility</span>
                    <span class="badge bg-light text-body fs-13">Joint Health</span>
                    <span class="badge bg-light text-body fs-13">Stress Relief</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
