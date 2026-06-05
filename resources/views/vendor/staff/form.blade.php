@extends('vendor.templates.layout')

@section('content')

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header border-bottom-dashed">
                <h5 class="card-title mb-0">{{ $page_heading }}</h5>
            </div>
            <div class="card-body">
                <form id="staff-form" enctype="multipart/form-data">
                    @csrf
                    @if(isset($staff))
                        <input type="hidden" name="id" value="{{ $staff->id }}">
                    @endif

                    <div class="row g-3">
                        <div class="col-lg-6">
                            <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ $staff->name ?? '' }}" required>
                            <span class="text-danger error-text name_error"></span>
                        </div>
                        <div class="col-lg-6">
                            <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="username" name="username" value="{{ $staff->username ?? '' }}" required>
                            <span class="text-danger error-text username_error"></span>
                        </div>
                        <div class="col-lg-6">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ $staff->email ?? '' }}" required>
                            <span class="text-danger error-text email_error"></span>
                        </div>
                        <div class="col-lg-6">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status2" name="status">
                                <option value="1" {{ isset($staff) && $staff->status == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ isset($staff) && $staff->status == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                            <span class="text-danger error-text status_error"></span>
                        </div>

                        <div class="col-lg-6">
                            <label for="password" class="form-label">Password {!! isset($staff) ? '<small class="text-muted">(Leave blank to keep current)</small>' : '<span class="text-danger">*</span>' !!}</label>
                            <input type="password" class="form-control" id="password" name="password" {{ isset($staff) ? '' : 'required' }}>
                            <span class="text-danger error-text password_error"></span>
                        </div>
                        <div class="col-lg-6">
                            <label for="confirm_password" class="form-label">Confirm Password {!! isset($staff) ? '' : '<span class="text-danger">*</span>' !!}</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" {{ isset($staff) ? '' : 'required' }}>
                            <span class="text-danger error-text confirm_password_error"></span>
                        </div>

                        <div class="col-lg-6">
                            <label for="staff_image" class="form-label">Staff Image</label>
                            <input type="file" class="form-control" id="staff_image" name="staff_image" accept="image/*">
                            <span class="text-danger error-text staff_image_error"></span>
                            @if(isset($staff) && $staff->user_image_url)
                                <div class="mt-2">
                                    <img src="{{ $staff->user_image_url }}" alt="staff-image" class="avatar-lg rounded object-cover">
                                </div>
                            @endif
                        </div>

                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary w-md" id="submit-btn">Save</button>
                        <a href="{{ route('vendor.staff') }}" class="btn btn-secondary w-md">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script>
    $(document).ready(function() {
        $('#staff-form').on('submit', function(e) {
            e.preventDefault();
            var form = this;
            var formData = new FormData(form);
            $('#submit-btn').prop('disabled', true).text('Saving...');
            $('.error-text').text('');

            $.ajax({
                url: "{{ route('vendor.staff.store') }}",
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $('#submit-btn').prop('disabled', false).text('Save');
                    if (response.status === 'success') {
                        window.location.href = "{{ route('vendor.staff') }}";
                    } else {
                        alert(response.message);
                    }
                },
                error: function(xhr) {
                    $('#submit-btn').prop('disabled', false).text('Save');
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;
                        $.each(errors, function(key, val) {
                            $('.' + key + '_error').text(val[0]);
                        });
                    } else {
                        alert('Something went wrong. Please try again.');
                    }
                }
            });
        });
    });
</script>
@endsection
