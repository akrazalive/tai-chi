@extends('admin.templates.layout')
@section('head')
@endsection
@section('content')
<form id="foodHygieneRatingForm" autocomplete="off" class="needs-validation" novalidate enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" value="{{ $id }}" id="id">
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ $page_heading }}</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="mb-3">
                                <label class="form-label" for="title">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="title" name="title"
                                    placeholder="Enter Title (e.g., 5 - Very Good)" required value="{{ $title }}">
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="mb-3">
                                <label class="form-label" for="rating_value">Rating Value</label>
                                <input type="number" class="form-control" id="rating_value" name="rating_value"
                                    placeholder="Enter numeric rating (e.g., 5, 4, 3)" value="{{ $rating_value }}">
                                <small class="text-muted">Optional numeric value for sorting/filtering</small>
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="mb-3">
                                <label class="form-label" for="description">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="4"
                                    placeholder="Enter description">{{ $description }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mb-3 mt-3">
                        <button type="button" class="btn btn-dark w-sm" onclick="history.back()">Back</button>
                        <button type="submit" class="btn btn-primary w-sm" id="submitButton">Submit</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Publish</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" class="form-select" id="status2">
                            <option value="1" @if($status == 1) selected @endif>Active</option>
                            <option value="0" @if($status == 0) selected @endif>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@stop

@section('script')
<script>
    jQuery(document).ready(function () {
        $("#foodHygieneRatingForm").validate({
            rules: {
                title: { required: true, maxlength: 255 },
                rating_value: { number: true },
                status: { required: true }
            },
            messages: {
                title: { required: "Title is required."},
                rating_value: { number: "Please enter a valid number." }
            },
            errorPlacement: function (error, element) { error.appendTo(element.parent()); },
            submitHandler: function (form) {
                let formData = new FormData(form);
                let $btn = $('#submitButton');
                if($btn.length === 0) $btn = $('button[type="submit"]');
                let originalText = $btn.html() || 'Submit';
                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Submitting...');
                $.ajax({
                    url: "{{ route('admin.food_hygiene_ratings.store') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function (xhr) { xhr.setRequestHeader('X-CSRF-Token', $('meta[name="csrf-token"]').attr('content')); },
                    success: function (response) {
                        if (response.status == "success") {
                            Swal.fire({ text: response.message, iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/tick.svg" class="img-fluid">', confirmButtonText: "OK" }).then((result) => { if (result.isConfirmed) { window.location.href = "{{ route('admin.food_hygiene_ratings') }}"; } });
                        } else {
                            Swal.fire({ text: response.message, iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">', icon: "error" });
                        }
                    },
                    error: function (xhr) {
                        $btn.prop('disabled', false).html(originalText);
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function (key, errorMessages) {
                                $("input[name=" + key + "], select[name=" + key + "], textarea[name=" + key + "]").after('<label class="error">' + errorMessages[0] + '</label>');
                            });
                        } else {
                            Swal.fire({ text: 'Something went wrong. Please try later.', iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">', icon: "error" });
                        }
                    }
                });
                return false;
            }
        });
    });
</script>
@stop
