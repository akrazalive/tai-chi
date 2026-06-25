@extends('admin.templates.layout')
@section('head')
<style>
    .exercise-block {
        border: 1px solid #e9ebec;
        padding: 15px;
        margin-bottom: 15px;
        border-radius: 5px;
        background: #f8f9fa;
        position: relative;
    }
    .remove-exercise-btn {
        position: absolute;
        top: 10px;
        right: 10px;
    }
</style>
@endsection
@section('content')
<form id="workoutForm" autocomplete="off" class="needs-validation" novalidate enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" value="{{ $id }}" id="id">
    
    <div class="row">
        <!-- Main Workout Details -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ $page_heading }}</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label" for="title">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="title" name="title"
                                    placeholder="e.g. Qigong Belly Fat Burn" required value="{{ $title }}">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label" for="title_fa">Title (Persian)</label>
                                <input type="text" class="form-control" dir="rtl" id="title_fa" name="title_fa"
                                    placeholder="عنوان را وارد کنید" value="{{ $title_fa }}">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label" for="subtitle">Subtitle</label>
                                <input type="text" class="form-control" id="subtitle" name="subtitle"
                                    placeholder="Enter Subtitle" value="{{ $subtitle }}">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label" for="subtitle_fa">Subtitle (Persian)</label>
                                <input type="text" class="form-control" dir="rtl" id="subtitle_fa" name="subtitle_fa"
                                    placeholder="زیرنویس را وارد کنید" value="{{ $subtitle_fa }}">
                            </div>
                        </div>

                        <div class="col-xl-12">
                            <div class="mb-3">
                                <label class="form-label" for="description">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3">{{ $description }}</textarea>
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="mb-3">
                                <label class="form-label" for="description_fa">Description (Persian)</label>
                                <textarea class="form-control" dir="rtl" id="description_fa" name="description_fa" rows="3" style="font-family:'Tahoma','Arial',sans-serif;">{{ $description_fa }}</textarea>
                            </div>
                        </div>

                        <div class="col-xl-4">
                            <div class="mb-3">
                                <label class="form-label" for="difficulty_level">Type / Difficulty <span class="text-danger">*</span></label>
                                <select class="form-select" id="difficulty_level" name="difficulty_level" required>
                                    <option value="Low" {{ $difficulty_level == 'Low' ? 'selected' : '' }}>Low (Easy)</option>
                                    <option value="Medium" {{ $difficulty_level == 'Medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="High" {{ $difficulty_level == 'High' ? 'selected' : '' }}>High (Hard)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="mb-3">
                                <label class="form-label" for="duration_seconds">Duration (Seconds)</label>
                                <input type="number" class="form-control" id="duration_seconds" name="duration_seconds"
                                    placeholder="Total duration" value="{{ $duration_seconds }}">
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="mb-3">
                                <label class="form-label" for="calories_burn_estimate">Calories Burn Estimate</label>
                                <input type="number" class="form-control" id="calories_burn_estimate" name="calories_burn_estimate"
                                    placeholder="e.g. 150" value="{{ $calories_burn_estimate }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Exercises Section -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Exercises List</h5>
                    <button type="button" class="btn btn-sm btn-primary" id="addGroupBtn">+ Add Exercise Group</button>
                </div>
                <div class="card-body" id="groupsContainer">
                    @if(!empty($grouped_exercises) && count($grouped_exercises) > 0)
                        @php $gIndex = 0; @endphp
                        @foreach($grouped_exercises as $groupName => $groupExercises)
                            <div class="group-block card bg-light mt-3 border" data-group-index="{{ $gIndex }}">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center w-50">
                                        <label class="mb-0 me-2 fw-bold">Group Name:</label>
                                        <input type="text" class="form-control form-control-sm" name="groups[{{ $gIndex }}][group_name]" value="{{ $groupName }}" placeholder="e.g. Warm Up, Main">
                                    </div>
                                    <div class="d-flex align-items-center w-50 ms-2">
                                        <label class="mb-0 me-2 fw-bold text-nowrap">Group (Persian):</label>
                                        <input type="text" class="form-control form-control-sm" dir="rtl" name="groups[{{ $gIndex }}][group_name_fa]" value="{{ $groupExercises[0]->group_name_fa ?? '' }}" placeholder="نام گروه به فارسی">
                                    </div>
                                    <button type="button" class="btn btn-danger btn-sm remove-group-btn"><i class="ri-delete-bin-line"></i> Remove Group</button>
                                </div>
                                <div class="card-body exercises-container p-3">
                                    @foreach($groupExercises as $exIndex => $exercise)
                                        <div class="exercise-block mb-3 p-3 bg-white border rounded position-relative" data-ex-index="{{ $exIndex }}">
                                            <button type="button" class="btn btn-sm btn-danger remove-exercise-btn position-absolute" style="top: 10px; right: 10px;"><i class="ri-delete-bin-line"></i></button>
                                            <input type="hidden" name="groups[{{ $gIndex }}][exercises][{{ $exIndex }}][id]" value="{{ $exercise->id }}">
                                            <div class="row">
                                                <div class="col-md-4 mb-2">
                                                    <label class="form-label">Exercise Title <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" name="groups[{{ $gIndex }}][exercises][{{ $exIndex }}][title]" value="{{ $exercise->title }}" required>
                                                </div>
                                                <div class="col-md-4 mb-2">
                                                    <label class="form-label">Title (Persian)</label>
                                                    <input type="text" class="form-control" dir="rtl" name="groups[{{ $gIndex }}][exercises][{{ $exIndex }}][title_fa]" value="{{ $exercise->title_fa }}" placeholder="عنوان تمرین">
                                                </div>
                                                <div class="col-md-4 mb-2">
                                                    <label class="form-label">Duration (Seconds) <span class="text-danger">*</span></label>
                                                    <input type="number" class="form-control" name="groups[{{ $gIndex }}][exercises][{{ $exIndex }}][duration_seconds]" value="{{ $exercise->duration_seconds }}" required>
                                                </div>
                                                <div class="col-md-4 mb-2">
                                                    <label class="form-label">Video File</label>
                                                    <input type="file" class="form-control" name="groups[{{ $gIndex }}][exercises][{{ $exIndex }}][video]" accept="video/*">
                                                    @if($exercise->video)
                                                        <small class="text-muted"><a href="{{ $exercise->video_url_full }}" target="_blank">View existing video</a></small>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="mt-2 instructions-container border-top pt-2">
                                                <label class="form-label mb-1">Instructions (English)</label>
                                                <div class="instructions-list">
                                                    @if(!empty($exercise->instructions) && is_array($exercise->instructions))
                                                        @foreach($exercise->instructions as $instIndex => $inst)
                                                            <div class="d-flex mb-2 instruction-row">
                                                                <input type="text" class="form-control me-2 form-control-sm" name="groups[{{ $gIndex }}][exercises][{{ $exIndex }}][instructions][]" value="{{ $inst }}">
                                                                <button type="button" class="btn btn-danger btn-sm remove-instruction-btn"><i class="ri-subtract-line"></i></button>
                                                            </div>
                                                        @endforeach
                                                    @else
                                                        <div class="d-flex mb-2 instruction-row">
                                                            <input type="text" class="form-control me-2 form-control-sm" name="groups[{{ $gIndex }}][exercises][{{ $exIndex }}][instructions][]" placeholder="Enter instruction step">
                                                            <button type="button" class="btn btn-danger btn-sm remove-instruction-btn"><i class="ri-subtract-line"></i></button>
                                                        </div>
                                                    @endif
                                                </div>
                                                <button type="button" class="btn btn-sm btn-outline-secondary add-instruction-btn mt-1">+ Add Instruction</button>
                                            </div>
                                            <div class="mt-2 instructions-fa-container border-top pt-2">
                                                <label class="form-label mb-1">Instructions (Persian)</label>
                                                <div class="instructions-fa-list">
                                                    @if(!empty($exercise->instructions_fa) && is_array($exercise->instructions_fa))
                                                        @foreach($exercise->instructions_fa as $instIndex => $inst)
                                                            <div class="d-flex mb-2 instruction-fa-row">
                                                                <input type="text" dir="rtl" class="form-control me-2 form-control-sm" name="groups[{{ $gIndex }}][exercises][{{ $exIndex }}][instructions_fa][]" value="{{ $inst }}">
                                                                <button type="button" class="btn btn-danger btn-sm remove-instruction-fa-btn"><i class="ri-subtract-line"></i></button>
                                                            </div>
                                                        @endforeach
                                                    @else
                                                        <div class="d-flex mb-2 instruction-fa-row">
                                                            <input type="text" dir="rtl" class="form-control me-2 form-control-sm" name="groups[{{ $gIndex }}][exercises][{{ $exIndex }}][instructions_fa][]" placeholder="مرحله دستورالعمل را وارد کنید">
                                                            <button type="button" class="btn btn-danger btn-sm remove-instruction-fa-btn"><i class="ri-subtract-line"></i></button>
                                                        </div>
                                                    @endif
                                                </div>
                                                <button type="button" class="btn btn-sm btn-outline-secondary add-instruction-fa-btn mt-1">+ Add Persian Instruction</button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="card-footer bg-white border-top-0 pt-0">
                                    <button type="button" class="btn btn-sm btn-success add-exercise-btn" data-group-index="{{ $gIndex }}">+ Add Exercise to Group</button>
                                </div>
                            </div>
                            @php $gIndex++; @endphp
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar / Media Details -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Media & Settings</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label" for="thumbnail_image">Thumbnail Image</label>
                        <input type="file" class="form-control" id="thumbnail_image" name="thumbnail_image" accept="image/*">
                        @if($thumbnail_image && $workout)
                            <div class="mt-2">
                                <img src="{{ $workout->thumbnail_image_url }}" class="img-fluid rounded" alt="Thumbnail">
                            </div>
                        @endif
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label" for="video_url">Workout Full Video (Optional)</label>
                        <input type="file" class="form-control" id="video_url" name="video_url" accept="video/*">
                        @if($video_url && $workout)
                            <div class="mt-2">
                                <a href="{{ $workout->video_url_full }}" target="_blank" class="btn btn-sm btn-info">View Uploaded Video</a>
                            </div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="is_premium">Is Premium?</label>
                        <select class="form-select" id="is_premium" name="is_premium">
                            <option value="0" {{ $is_premium == 0 ? 'selected' : '' }}>No (Free)</option>
                            <option value="1" {{ $is_premium == 1 ? 'selected' : '' }}>Yes (Premium)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="phase">Progression Phase <span class="text-danger">*</span></label>
                        <select class="form-select" id="phase" name="phase">
                            <option value="">-- Not Set --</option>
                            <option value="phase_1" {{ ($workout->phase ?? '') == 'phase_1' ? 'selected' : '' }}>Phase 1: Foundation (Days 1–10)</option>
                            <option value="phase_2" {{ ($workout->phase ?? '') == 'phase_2' ? 'selected' : '' }}>Phase 2: Building (Days 11–20)</option>
                            <option value="phase_3" {{ ($workout->phase ?? '') == 'phase_3' ? 'selected' : '' }}>Phase 3: Flow (Days 21–30)</option>
                        </select>
                        <small class="text-muted">Used for 30-day plan assignment.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="intensity">Intensity Level</label>
                        <select class="form-select" id="intensity" name="intensity">
                            <option value="">-- Not Set --</option>
                            <option value="low" {{ ($workout->intensity ?? '') == 'low' ? 'selected' : '' }}>Low (Gentle)</option>
                            <option value="moderate" {{ ($workout->intensity ?? '') == 'moderate' ? 'selected' : '' }}>Moderate</option>
                            <option value="high" {{ ($workout->intensity ?? '') == 'high' ? 'selected' : '' }}>High (Intense)</option>
                        </select>
                    </div>

                    {{-- Dynamic Master Data Tags --}}
                    @php
                        $mainGoals = \App\Models\MainGoal::where('status', 1)->orderBy('sort_order')->get();
                        $selectedMainGoalIds = $workout ? $workout->main_goals->pluck('id')->toArray() : [];

                        $botheringIssues = \App\Models\BotheringIssue::where('status', 1)->orderBy('sort_order')->get();
                        $selectedIssueIds = $workout ? $workout->bothering_issues->pluck('id')->toArray() : [];

                        $specialOccasions = \App\Models\SpecialOccasion::where('status', 1)->orderBy('sort_order')->get();
                        $selectedOccasionIds = $workout ? $workout->special_occasions->pluck('id')->toArray() : [];

                        $focusTags = \App\Models\WorkoutTag::where('status', 1)->where('category', 'focus_area')->orderBy('sort_order')->get();
                        $selectedTagIds = $workout ? $workout->tags->pluck('id')->toArray() : [];
                    @endphp

                    {{-- Main Goals --}}
                    @if($mainGoals->count() > 0)
                    <div class="mb-3">
                        <label class="form-label fw-semibold">🎯 Main Goals</label>
                        <div class="border rounded p-2" style="max-height: 200px; overflow-y: auto;">
                            @foreach($mainGoals as $goal)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="main_goal_ids[]"
                                        value="{{ $goal->id }}" id="goal_{{ $goal->id }}"
                                        {{ in_array($goal->id, $selectedMainGoalIds) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="goal_{{ $goal->id }}">
                                        {{ $goal->title }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- Bothering Issues (Health Conditions) --}}
                    @if($botheringIssues->count() > 0)
                    <div class="mb-3">
                        <label class="form-label fw-semibold">💊 Health Conditions / Issues</label>
                        <div class="border rounded p-2" style="max-height: 200px; overflow-y: auto;">
                            @foreach($botheringIssues as $issue)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="bothering_issue_ids[]"
                                        value="{{ $issue->id }}" id="issue_{{ $issue->id }}"
                                        {{ in_array($issue->id, $selectedIssueIds) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="issue_{{ $issue->id }}">
                                        {{ $issue->title }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- Special Occasions --}}
                    @if($specialOccasions->count() > 0)
                    <div class="mb-3">
                        <label class="form-label fw-semibold">🎉 Special Occasions</label>
                        <div class="border rounded p-2" style="max-height: 200px; overflow-y: auto;">
                            @foreach($specialOccasions as $occasion)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="special_occasion_ids[]"
                                        value="{{ $occasion->id }}" id="occasion_{{ $occasion->id }}"
                                        {{ in_array($occasion->id, $selectedOccasionIds) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="occasion_{{ $occasion->id }}">
                                        {{ $occasion->title }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- Focus Areas (Legacy Tags) --}}
                    @if($focusTags->count() > 0)
                    <div class="mb-3">
                        <label class="form-label fw-semibold">🎯 Focus Areas</label>
                        <div class="border rounded p-2" style="max-height: 200px; overflow-y: auto;">
                            @foreach($focusTags as $tag)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="tag_ids[]"
                                        value="{{ $tag->id }}" id="tag_{{ $tag->id }}"
                                        {{ in_array($tag->id, $selectedTagIds) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="tag_{{ $tag->id }}">
                                        {{ $tag->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label" for="status">Status</label>
                        <select class="form-select" id="status2" name="status">
                            <option value="1" {{ $status == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ $status == 0 ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="text-end mt-4">
                        <a href="{{ route('admin.workouts.index') }}" class="btn btn-light">Cancel</a>
                        <button type="submit" class="btn btn-success" id="btnSubmit">Save Workout</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Template for new Group -->
<template id="groupTemplate">
    <div class="group-block card bg-light mt-3 border" data-group-index="__GINDEX__">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center w-50">
                <label class="mb-0 me-2 fw-bold">Group Name:</label>
                <input type="text" class="form-control form-control-sm" name="groups[__GINDEX__][group_name]" placeholder="e.g. Warm Up, Main">
            </div>
            <div class="d-flex align-items-center w-50 ms-2">
                <label class="mb-0 me-2 fw-bold text-nowrap">Group (Persian):</label>
                <input type="text" class="form-control form-control-sm" dir="rtl" name="groups[__GINDEX__][group_name_fa]" placeholder="نام گروه به فارسی">
            </div>
            <button type="button" class="btn btn-danger btn-sm remove-group-btn"><i class="ri-delete-bin-line"></i> Remove Group</button>
        </div>
        <div class="card-body exercises-container p-3">
            <!-- Exercises will be appended here -->
        </div>
        <div class="card-footer bg-white border-top-0 pt-0">
            <button type="button" class="btn btn-sm btn-success add-exercise-btn" data-group-index="__GINDEX__">+ Add Exercise to Group</button>
        </div>
    </div>
</template>

<!-- Template for new Exercise -->
<template id="exerciseTemplate">
    <div class="exercise-block mb-3 p-3 bg-white border rounded position-relative" data-ex-index="__EXINDEX__">
        <button type="button" class="btn btn-sm btn-danger remove-exercise-btn position-absolute" style="top: 10px; right: 10px;"><i class="ri-delete-bin-line"></i></button>
        <div class="row">
            <div class="col-md-4 mb-2">
                <label class="form-label">Exercise Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="groups[__GINDEX__][exercises][__EXINDEX__][title]" required>
            </div>
            <div class="col-md-4 mb-2">
                <label class="form-label">Title (Persian)</label>
                <input type="text" class="form-control" dir="rtl" name="groups[__GINDEX__][exercises][__EXINDEX__][title_fa]" placeholder="عنوان تمرین">
            </div>
            <div class="col-md-4 mb-2">
                <label class="form-label">Duration (Seconds) <span class="text-danger">*</span></label>
                <input type="number" class="form-control" name="groups[__GINDEX__][exercises][__EXINDEX__][duration_seconds]" required>
            </div>
            <div class="col-md-4 mb-2">
                <label class="form-label">Video File</label>
                <input type="file" class="form-control" name="groups[__GINDEX__][exercises][__EXINDEX__][video]" accept="video/*">
            </div>
        </div>
        <div class="mt-2 instructions-container border-top pt-2">
            <label class="form-label mb-1">Instructions (English)</label>
            <div class="instructions-list">
                <div class="d-flex mb-2 instruction-row">
                    <input type="text" class="form-control me-2 form-control-sm" name="groups[__GINDEX__][exercises][__EXINDEX__][instructions][]" placeholder="Enter instruction step">
                    <button type="button" class="btn btn-danger btn-sm remove-instruction-btn"><i class="ri-subtract-line"></i></button>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary add-instruction-btn mt-1">+ Add Instruction</button>
        </div>
        <div class="mt-2 instructions-fa-container border-top pt-2">
            <label class="form-label mb-1">Instructions (Persian)</label>
            <div class="instructions-fa-list">
                <div class="d-flex mb-2 instruction-fa-row">
                    <input type="text" dir="rtl" class="form-control me-2 form-control-sm" name="groups[__GINDEX__][exercises][__EXINDEX__][instructions_fa][]" placeholder="مرحله دستورالعمل را وارد کنید">
                    <button type="button" class="btn btn-danger btn-sm remove-instruction-fa-btn"><i class="ri-subtract-line"></i></button>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary add-instruction-fa-btn mt-1">+ Add Persian Instruction</button>
        </div>
    </div>
</template>
@stop

@section('script')
<script>
    $(document).ready(function () {
        let groupIndex = {{ !empty($grouped_exercises) ? count($grouped_exercises) : 0 }};
        // We'll just use a generic counter for exercise index to avoid collisions
        let globalExIndex = 1000;

        // Add Group
        $('#addGroupBtn').click(function() {
            let template = $('#groupTemplate').html();
            template = template.replace(/__GINDEX__/g, groupIndex);
            $('#groupsContainer').append(template);
            
            // Automatically add one empty exercise to the new group
            addExerciseToGroup(groupIndex, $('#groupsContainer').find('.group-block').last().find('.exercises-container'));
            
            groupIndex++;
        });

        // Remove Group
        $(document).on('click', '.remove-group-btn', function() {
            $(this).closest('.group-block').remove();
        });

        // Add Exercise to Group
        $(document).on('click', '.add-exercise-btn', function() {
            let gIndex = $(this).data('group-index');
            let container = $(this).closest('.group-block').find('.exercises-container');
            addExerciseToGroup(gIndex, container);
        });

        function addExerciseToGroup(gIndex, container) {
            let template = $('#exerciseTemplate').html();
            template = template.replace(/__GINDEX__/g, gIndex);
            template = template.replace(/__EXINDEX__/g, globalExIndex);
            container.append(template);
            globalExIndex++;
        }

        // Remove Exercise
        $(document).on('click', '.remove-exercise-btn', function() {
            $(this).closest('.exercise-block').remove();
        });

        // Add Instruction
        $(document).on('click', '.add-instruction-btn', function() {
            let container = $(this).closest('.instructions-container').find('.instructions-list');
            let gIndex = $(this).closest('.group-block').data('group-index');
            let exIndex = $(this).closest('.exercise-block').data('ex-index');
            
            let rowHtml = `
                <div class="d-flex mb-2 instruction-row">
                    <input type="text" class="form-control me-2 form-control-sm" name="groups[${gIndex}][exercises][${exIndex}][instructions][]" placeholder="Enter instruction step">
                    <button type="button" class="btn btn-danger btn-sm remove-instruction-btn"><i class="ri-subtract-line"></i></button>
                </div>
            `;
            container.append(rowHtml);
        });

        // Remove Instruction
        $(document).on('click', '.remove-instruction-btn', function() {
            $(this).closest('.instruction-row').remove();
        });

        // Add Persian Instruction
        $(document).on('click', '.add-instruction-fa-btn', function() {
            let container = $(this).closest('.instructions-fa-container').find('.instructions-fa-list');
            let gIndex = $(this).closest('.group-block').data('group-index');
            let exIndex = $(this).closest('.exercise-block').data('ex-index');
            let rowHtml = `
                <div class="d-flex mb-2 instruction-fa-row">
                    <input type="text" dir="rtl" class="form-control me-2 form-control-sm" name="groups[${gIndex}][exercises][${exIndex}][instructions_fa][]" placeholder="مرحله دستورالعمل را وارد کنید">
                    <button type="button" class="btn btn-danger btn-sm remove-instruction-fa-btn"><i class="ri-subtract-line"></i></button>
                </div>
            `;
            container.append(rowHtml);
        });

        // Remove Persian Instruction
        $(document).on('click', '.remove-instruction-fa-btn', function() {
            $(this).closest('.instruction-fa-row').remove();
        });

        // Form Submit
        $('#workoutForm').submit(function (e) {
            e.preventDefault();
            if (!this.checkValidity()) {
                e.stopPropagation();
                $(this).addClass('was-validated');
                return;
            }

            var formData = new FormData(this);
            $('#btnSubmit').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');

            $.ajax({
                url: "{{ route('admin.workouts.store') }}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    if (response.status == 'success') {
                        Swal.fire({
                            text: response.message,
                            iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/tick.svg" class="img-fluid">',
                            timer: 3000,
                            timerProgressBar: true,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = response.redirect;
                        });
                    } else {
                        $('#btnSubmit').prop('disabled', false).html('Save Workout');
                        Swal.fire({
                            text: response.message,
                            iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">',
                            icon: 'error'
                        });
                    }
                },
                error: function (xhr) {
                    $('#btnSubmit').prop('disabled', false).html('Save Workout');
                    let message = 'Something went wrong.';
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        message = Object.values(errors)[0][0];
                    }
                    Swal.fire({
                        text: message,
                        iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">',
                        icon: 'error'
                    });
                }
            });
        });

        // If no groups, add one by default
        if (groupIndex === 0) {
            $('#addGroupBtn').click();
        }
    });
</script>
@stop
