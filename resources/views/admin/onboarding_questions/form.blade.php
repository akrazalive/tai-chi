@extends('admin.templates.layout')
@section('head')
    <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
@endsection
@section('content')
<form id="dataForm" autocomplete="off" class="needs-validation" novalidate enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ $id ?? '' }}">
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0">{{ $page_heading }}</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="mb-3">
                                <label class="form-label" for="question_text">Question Text / Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="question_text" name="question_text" placeholder="Enter question or title" required value="{{ $question_text }}">
                            </div>
                        </div>
                        
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label" for="question_type">Question Type <span class="text-danger">*</span></label>
                                <select class="form-select" id="question_type" name="question_type" required>
                                    <option value="single" {{ $question_type == 'single' ? 'selected' : '' }}>Single Choice</option>
                                    <option value="multiple" {{ $question_type == 'multiple' ? 'selected' : '' }}>Multiple Choice</option>
                                    <option value="info" {{ $question_type == 'info' ? 'selected' : '' }}>Static Info (No Options)</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label" for="sort_order">Sort Order <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="sort_order" name="sort_order" placeholder="Enter sort order" required value="{{ $sort_order }}">
                            </div>
                        </div>

                        <div class="col-xl-12">
                            <div class="mb-3">
                                <label class="form-label" for="description">Description (Optional)</label>
                                <div id="quill-editor" style="height: 200px;">{!! $description ?? '' !!}</div>
                                <input type="hidden" name="description" id="description">
                            </div>
                        </div>
                    </div>

                    <div id="options-section" style="{{ $question_type == 'info' ? 'display:none;' : '' }}">
                        <hr>
                        <h5>Options</h5>
                        <div id="options-container">
                            @if(isset($options) && count($options) > 0)
                                @foreach($options as $index => $option)
                                <div class="row align-items-end mb-3 option-row">
                                    <input type="hidden" name="options[{{$index}}][id]" value="{{$option->id}}">
                                    <div class="col-xl-5">
                                        <label class="form-label">Option Text</label>
                                        <input type="text" class="form-control" name="options[{{$index}}][option_text]" value="{{$option->option_text}}">
                                    </div>
                                    <div class="col-xl-3">
                                        <label class="form-label">Icon Image</label>
                                        <input type="file" class="form-control" name="options[{{$index}}][icon_image]" accept="image/*">
                                        @if($option->icon_image)
                                            <small class="text-muted"><a href="{{ asset('storage/onboarding_options/'.$option->icon_image) }}" target="_blank">View Current</a></small>
                                        @endif
                                    </div>
                                    <div class="col-xl-2">
                                        <label class="form-label">Sort Order</label>
                                        <input type="number" class="form-control" name="options[{{$index}}][sort_order]" value="{{$option->sort_order}}">
                                    </div>
                                    <div class="col-xl-2">
                                        <button type="button" class="btn btn-danger remove-option-btn w-100"><i class="ri-delete-bin-line"></i></button>
                                    </div>
                                </div>
                                @endforeach
                            @endif
                        </div>
                        <div class="mt-2">
                            <button type="button" class="btn btn-success btn-sm" id="add-option-btn"><i class="ri-add-line"></i> Add Option</button>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mb-3 mt-4">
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

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Main Image</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label" for="image">Upload Image (Optional)</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*" onchange="previewImage(this)">
                        <div class="mt-3 text-center">
                            @if(!empty($image))
                                <img id="icon_preview" src="{{ $image }}" alt="Preview" class="img-fluid rounded" style="max-height: 150px;">
                            @else
                                <img id="icon_preview" src="" alt="Preview" class="img-fluid rounded d-none" style="max-height: 150px;">
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
@section('script')
    <script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#icon_preview').attr('src', e.target.result).removeClass('d-none');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        $(document).ready(function() {
            var quill = new Quill('#quill-editor', {
                theme: 'snow',
                modules: {
                    toolbar: [
                        [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ 'color': [] }, { 'background': [] }],
                        [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                        [{ 'align': [] }],
                        ['link'],
                        ['clean']
                    ]
                }
            });

            $('#question_type').change(function() {
                if($(this).val() == 'info') {
                    $('#options-section').hide();
                } else {
                    $('#options-section').show();
                }
            });

            var optionIndex = {{ isset($options) ? count($options) : 0 }};

            $('#add-option-btn').click(function() {
                var html = `
                    <div class="row align-items-end mb-3 option-row">
                        <div class="col-xl-5">
                            <label class="form-label">Option Text</label>
                            <input type="text" class="form-control" name="options[${optionIndex}][option_text]">
                        </div>
                        <div class="col-xl-3">
                            <label class="form-label">Icon Image</label>
                            <input type="file" class="form-control" name="options[${optionIndex}][icon_image]" accept="image/*">
                        </div>
                        <div class="col-xl-2">
                            <label class="form-label">Sort Order</label>
                            <input type="number" class="form-control" name="options[${optionIndex}][sort_order]" value="0">
                        </div>
                        <div class="col-xl-2">
                            <button type="button" class="btn btn-danger remove-option-btn w-100"><i class="ri-delete-bin-line"></i></button>
                        </div>
                    </div>
                `;
                $('#options-container').append(html);
                optionIndex++;
            });

            $(document).on('click', '.remove-option-btn', function() {
                $(this).closest('.option-row').remove();
            });

            $('#dataForm').validate({
                rules: {
                    question_text: { required: true, maxlength: 255 },
                    question_type: { required: true },
                    sort_order: { required: true, digits: true },
                    status: { required: true }
                },
                errorPlacement: function (error, element) { error.appendTo(element.parent()); },
                submitHandler: function(form) {
                    var descriptionContent = quill.root.innerHTML;
                    if (descriptionContent === '<p><br></p>') descriptionContent = '';
                    $('#description').val(descriptionContent);

                    var formData = new FormData(form);
                let $btn = $('#submitButton');
                if($btn.length === 0) $btn = $('button[type="submit"]');
                let originalText = $btn.html() || 'Submit';
                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Submitting...');
                $.ajax({
                        url: "{{ route('admin.onboarding_questions.store') }}",
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        beforeSend: function (xhr) { xhr.setRequestHeader('X-CSRF-Token', $('meta[name="csrf-token"]').attr('content')); },
                        success: function(response) {
                            if (response.status === 'success') {
                                Swal.fire({ text: response.message, iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/tick.svg" class="img-fluid">', confirmButtonText: "OK" }).then((result) => { if (result.isConfirmed) { window.location.href = "{{ route('admin.onboarding_questions') }}"; } });
                            } else {
                                Swal.fire({ text: response.message, iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">', icon: "error" });
                            }
                        },
                        error: function(xhr) {
                        $btn.prop('disabled', false).html(originalText);
                            if (xhr.status === 422) {
                                let errors = xhr.responseJSON.errors;
                                $.each(errors, function (key, errorMessages) {
                                    key = key.replace(/\./g, '\\.');
                                    $("[name='" + key + "']").after('<label class="error">' + errorMessages[0] + '</label>');
                                });
                            } else {
                                Swal.fire({ text: 'Something went wrong. Please try later.', iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">', icon: "error" });
                            }
                        }
                    });
                }
            });
        });
    </script>
@endsection
