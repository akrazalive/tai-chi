@extends('admin.templates.layout')
@section('head')
    <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
@endsection
@section('content')
<form id="cmsPageForm" autocomplete="off" class="needs-validation" novalidate>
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
                        <!-- Title English + Persian side by side -->
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label" for="title">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="title" name="title"
                                    placeholder="Enter Page Title" required value="{{ $title }}">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label" for="title_fa">Title (Persian)</label>
                                <input type="text" class="form-control" dir="rtl" id="title_fa" name="title_fa"
                                    placeholder="عنوان صفحه را وارد کنید" value="{{ $title_fa }}">
                            </div>
                        </div>

                        <!-- Slug full width -->
                        <div class="col-xl-12">
                            <div class="mb-3">
                                <label class="form-label" for="slug">Slug</label>
                                <div class="input-group">
                                    <span class="input-group-text">/</span>
                                    <input type="text" class="form-control" id="slug" name="slug"
                                        placeholder="Auto-generated from title" value="{{ $slug }}">
                                </div>
                                <small class="text-muted">Leave empty to auto-generate from title</small>
                            </div>
                        </div>

                        <!-- Description (English) -->
                        <div class="col-xl-12">
                            <div class="mb-3">
                                <label class="form-label" for="description">Description <span class="text-danger">*</span></label>
                                <div id="quill-editor" style="height: 300px;">{!! $description !!}</div>
                                <input type="hidden" name="description" id="description">
                            </div>
                        </div>

                        <!-- Description (Persian) -->
                        <div class="col-xl-12">
                            <div class="mb-3">
                                <label class="form-label" for="description_fa">Description (Persian)</label>
                                <div id="quill-editor-fa" style="height: 300px; font-family:'Tahoma','Arial',sans-serif;">{!! $description_fa !!}</div>
                                <input type="hidden" name="description_fa" id="description_fa">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <button type="button" class="btn btn-dark w-sm" onclick="history.back()">Back</button>
                        <button type="submit" class="btn btn-primary w-sm" id="submitButton">Submit</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Options</h5>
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
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script>
    jQuery(document).ready(function () {
        var toolbarOptions = [
            [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ 'color': [] }, { 'background': [] }],
            [{ 'list': 'ordered' }, { 'list': 'bullet' }],
            [{ 'align': [] }],
            ['link'],
            ['clean']
        ];

        // English Quill editor
        var quill = new Quill('#quill-editor', {
            theme: 'snow',
            modules: { toolbar: toolbarOptions }
        });

        // Persian Quill editor (RTL)
        var quillFa = new Quill('#quill-editor-fa', {
            theme: 'snow',
            modules: {
                toolbar: toolbarOptions
            }
        });

        // Force RTL on the editable content area
        quillFa.root.setAttribute('dir', 'rtl');
        quillFa.root.style.direction = 'rtl';
        quillFa.root.style.textAlign = 'right';
        quillFa.root.style.fontFamily = "'Tahoma','Arial',sans-serif";

        // Also set RTL on the Quill container so toolbar aligns properly
        quillFa.format('direction', 'rtl');
        quillFa.format('align', 'right');

        // Auto-generate slug from title
        $('#title').on('blur', function () {
            if ($('#slug').val() === '' || $('#id').val() === '') {
                var title = $(this).val();
                var slug = title.toLowerCase()
                    .replace(/[^\w\s-]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-')
                    .trim();
                $('#slug').val(slug);
            }
        });

        $("#cmsPageForm").validate({
            rules: {
                title: { required: true, maxlength: 255 },
                slug: { maxlength: 255 },
                status: { required: true }
            },
            messages: {
                title: { required: "Title is required.", maxlength: "Maximum 255 characters" },
                status: { required: "Please select status." }
            },
            errorPlacement: function (error, element) { error.appendTo(element.parent()); },
            submitHandler: function (form) {
                // Get English Quill content
                var descriptionContent = quill.root.innerHTML;
                if (descriptionContent === '<p><br></p>') {
                    Swal.fire({ text: 'Description is required.', icon: 'error' });
                    return false;
                }
                $('#description').val(descriptionContent);

                // Get Persian Quill content (optional)
                var descriptionFaContent = quillFa.root.innerHTML;
                if (descriptionFaContent === '<p><br></p>') {
                    descriptionFaContent = '';
                }
                $('#description_fa').val(descriptionFaContent);

                let formData = new FormData(form);
                let $btn = $('#submitButton');
                if($btn.length === 0) $btn = $('button[type="submit"]');
                let originalText = $btn.html() || 'Submit';
                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Submitting...');
                $.ajax({
                    url: "{{ route('admin.cms_pages.store') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function (xhr) { xhr.setRequestHeader('X-CSRF-Token', $('meta[name="csrf-token"]').attr('content')); },
                    success: function (response) {
                        if (response.status == "success") {
                            Swal.fire({ text: response.message, iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/tick.svg" class="img-fluid">', confirmButtonText: "OK" }).then((result) => { if (result.isConfirmed) { window.location.href = "{{ route('admin.cms_pages') }}"; } });
                        } else {
                            Swal.fire({ text: response.message, iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">', icon: "error" });
                        }
                    },
                    error: function (xhr) {
                        $btn.prop('disabled', false).html(originalText);
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function (key, errorMessages) { $("input[name=" + key + "], select[name=" + key + "]").after('<label class="error">' + errorMessages[0] + '</label>'); });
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
