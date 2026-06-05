@extends('admin.templates.layout')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">{{ $page_heading }}</h5>
                <a href="{{ route('admin.customers') }}" class="btn btn-dark btn-sm">Back</a>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-3 text-center">
                        <img src="{{ $user->user_image_url }}" alt="avatar" class="img-thumbnail rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                        <h5 class="mt-3">{{ $user->name }}</h5>
                        <p class="text-muted">{{ $user->email }}</p>
                        @if($user->status == 1)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </div>
                    <div class="col-md-9">
                        <h6 class="text-uppercase fw-bold text-muted mb-3">Basic Information</h6>
                        <table class="table table-sm table-borderless">
                            <tbody>
                                <tr>
                                    <th style="width: 30%;">Phone:</th>
                                    <td>{{ $user->phone ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Membership Plan:</th>
                                    <td>{{ $user->membershipPlan->title ?? 'No Plan' }}</td>
                                </tr>
                                <tr>
                                    <th>Registered On:</th>
                                    <td>{{ $user->created_at->format('d M Y, h:i A') }}</td>
                                </tr>
                                <tr>
                                    <th>Current Weight:</th>
                                    <td>{{ $user->current_weight ?? 'N/A' }} lbs</td>
                                </tr>
                                <tr>
                                    <th>Target Weight:</th>
                                    <td>{{ $user->target_weight ?? 'N/A' }} lbs</td>
                                </tr>
                                <tr>
                                    <th>Height:</th>
                                    <td>{{ $user->height ?? 'N/A' }} cm</td>
                                </tr>
                            </tbody>
                        </table>

                        <h6 class="text-uppercase fw-bold text-muted mb-3 mt-4">Onboarding Details</h6>
                        <table class="table table-bordered table-striped">
                            <tbody>
                                <tr>
                                    <th style="width: 30%;">Body Type</th>
                                    <td>{{ $user->bodyType->title ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Bothering Issues</th>
                                    <td>
                                        @if(count($bothering_issues) > 0)
                                            <ul class="mb-0 ps-3">
                                                @foreach($bothering_issues as $issue)
                                                    <li>{{ $issue->title }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Main Goals</th>
                                    <td>
                                        @if(count($main_goals) > 0)
                                            <ul class="mb-0 ps-3">
                                                @foreach($main_goals as $goal)
                                                    <li>{{ $goal->title }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Best Shape</th>
                                    <td>{{ $user->bestShape->title ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Weight Change</th>
                                    <td>{{ $user->weightChange->title ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Tai Chi Familiarity</th>
                                    <td>{{ $user->taiChiFamiliarity->title ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Workout Preference</th>
                                    <td>{{ $user->workoutPreference->title ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Training Frequency</th>
                                    <td>{{ $user->trainingFrequency->title ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Workout Duration</th>
                                    <td>{{ $user->workoutDuration->title ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Water Intake</th>
                                    <td>{{ $user->waterIntake->title ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Energy Level</th>
                                    <td>{{ $user->energyLevel->title ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Sleep Hours</th>
                                    <td>{{ $user->sleepHour->title ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Special Occasion</th>
                                    <td>{{ $user->specialOccasion->title ?? 'N/A' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
