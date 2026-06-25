@extends('admin.templates.layout')
@section('head')
    <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        /* Persian field styling */
        input[dir="rtl"],
        textarea[dir="rtl"] {
            font-size: 0.75rem;
            font-family: 'Tahoma', 'Arial', sans-serif;
            letter-spacing: 0;
            line-height: 1.6;
        }
        #quill-editor-fa .ql-editor {
            font-size: 0.75rem;
            font-family: 'Tahoma', 'Arial', sans-serif;
            line-height: 1.7;
            direction: rtl;
            text-align: right;
        }
    </style>
@endsection
@section('content')
<form id="planForm" autocomplete="off" class="needs-validation" novalidate enctype="multipart/form-data">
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
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label" for="title">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="title" name="title"
                                    placeholder="Enter Plan Title" required value="{{ $title }}">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label" for="title_fa">Title (Persian)</label>
                                <input type="text" class="form-control" dir="rtl" id="title_fa" name="title_fa"
                                    placeholder="عنوان طرح را وارد کنید" value="{{ $title_fa }}">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label" for="subtitle">Subtitle</label>
                                <input type="text" class="form-control" id="subtitle" name="subtitle"
                                    placeholder="Enter Plan Subtitle" value="{{ $subtitle }}">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label" for="subtitle_fa">Subtitle (Persian)</label>
                                <input type="text" class="form-control" dir="rtl" id="subtitle_fa" name="subtitle_fa"
                                    placeholder="زیرنویس را وارد کنید" value="{{ $subtitle_fa }}">
                            </div>
                        </div>

                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label" for="price">Price ({{ config('global.default_currency_code') }}) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control" id="price" name="price"
                                    placeholder="Enter Price" required value="{{ $price }}">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label" for="price_fa">Price (Persian)</label>
                                <input type="text" class="form-control" dir="rtl" id="price_fa" name="price_fa"
                                    placeholder="مثلاً: ۳۹۹۹" value="{{ $price_fa }}">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label" for="no_of_days">Duration (Days) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="no_of_days" name="no_of_days"
                                    placeholder="Enter number of days" required value="{{ $no_of_days }}">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label" for="no_of_days_fa">Duration (Persian)</label>
                                <input type="text" class="form-control" dir="rtl" id="no_of_days_fa" name="no_of_days_fa"
                                    placeholder="مثلاً: ۳۶۵" value="{{ $no_of_days_fa }}">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label" for="trial_days">Trial Days</label>
                                <input type="number" class="form-control" id="trial_days" name="trial_days"
                                    placeholder="Enter trial days (0 or empty for none)" value="{{ $trial_days }}">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label" for="trial_days_fa">Trial Days (Persian)</label>
                                <input type="text" class="form-control" dir="rtl" id="trial_days_fa" name="trial_days_fa"
                                    placeholder="مثلاً: ۱۴" value="{{ $trial_days_fa }}">
                            </div>
                        </div>

                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label" for="discount_badge_text">Discount Badge Text</label>
                                <input type="text" class="form-control" id="discount_badge_text" name="discount_badge_text"
                                    placeholder="e.g. SAVE 83%" value="{{ $discount_badge_text }}">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label" for="discount_badge_text_fa">Discount Badge Text (Persian)</label>
                                <input type="text" class="form-control" dir="rtl" id="discount_badge_text_fa" name="discount_badge_text_fa"
                                    placeholder="مثلاً: ٨٣٪ صرفه‌جویی" value="{{ $discount_badge_text_fa }}">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label" for="monthly_price">Monthly Price Breakdown ({{ config('global.default_currency_code') }})</label>
                                <input type="number" step="0.01" class="form-control" id="monthly_price" name="monthly_price"
                                    placeholder="Calculated monthly equivalent" value="{{ $monthly_price }}">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label" for="monthly_price_fa">Monthly Price Breakdown (Persian)</label>
                                <input type="text" class="form-control" dir="rtl" id="monthly_price_fa" name="monthly_price_fa"
                                    placeholder="مثلاً: ۳۳۳.۲۵" value="{{ $monthly_price_fa }}">
                            </div>
                        </div>
                        <div class="col-xl-6 d-none">
                            <div class="mb-3">
                                <label class="form-label" for="offer_end_date">Offer Countdown End Date</label>
                                <input type="datetime-local" class="form-control" id="offer_end_date" name="offer_end_date"
                                    value="{{ $offer_end_date }}">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label" for="is_newcomer_gift">Is Newcomer Gift Banner?</label>
                                <select name="is_newcomer_gift" class="form-select" id="is_newcomer_gift">
                                    <option value="0" @if($is_newcomer_gift == 0) selected @endif>No</option>
                                    <option value="1" @if($is_newcomer_gift == 1) selected @endif>Yes</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label" for="gift_banner_text">Gift Banner Text</label>
                                <input type="text" class="form-control" id="gift_banner_text" name="gift_banner_text"
                                    placeholder="e.g. Only AED 3,999.00/Year" value="{{ $gift_banner_text }}">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label" for="gift_banner_text_fa">Gift Banner Text (Persian)</label>
                                <input type="text" class="form-control" dir="rtl" id="gift_banner_text_fa" name="gift_banner_text_fa"
                                    placeholder="مثلاً: فقط ۳۹۹۹ درهم در سال" value="{{ $gift_banner_text_fa }}">
                            </div>
                        </div>

                        <div class="col-xl-12 d-none">
                             <div class="mb-3">
                                <label class="form-label" for="categories">Categories</label>
                                <select class="form-control" name="categories[]" id="categories" multiple="multiple">
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ in_array($category->id, $selected_categories) ? 'selected' : '' }}>
                                            {{ $category->title }}
                                        </option>
                                    @endforeach
                                </select>
                             </div>
                        </div>

                        <div class="col-xl-12">
                            <div class="mb-3">
                                <label class="form-label" for="description">Description <span
                                        class="text-danger">*</span></label>
                                <div id="quill-editor" style="height: 300px;">{!! $description !!}</div>
                                <input type="hidden" name="description" id="description">
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="mb-3">
                                <label class="form-label" for="description_fa">Description (Persian)</label>
                                <div id="quill-editor-fa" dir="rtl" style="height: 300px;">{!! $description_fa !!}</div>
                                <input type="hidden" name="description_fa" id="description_fa">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mb-3 mt-3">
                        <button type="button" class="btn btn-dark w-sm" onclick="history.back()">Back</button>
                        <div>
                            <button type="button" class="btn btn-info w-sm me-2" onclick="autoFillTestData()" title="Auto-fill form with test data">Auto-fill Test Data</button>
                            <button type="submit" class="btn btn-primary w-sm" id="submitButton">Submit</button>
                        </div>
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
                    <h5 class="card-title mb-0">Icon Image</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label" for="icon_image">Upload Icon</label>
                        <input type="file" class="form-control" id="icon_image" name="icon_image" accept="image/*" onchange="previewImage(this)">
                        <div class="mt-3 text-center">
                            @if(!empty($icon_image_url))
                                <img id="icon_preview" src="{{ $icon_image_url }}" alt="Preview" class="img-fluid rounded" style="max-height: 150px;">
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
@stop

@section('script')
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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

    // AUTO-FILL TEST DATA FUNCTION (remove/comment out after testing)
    function autoFillTestData() {
        $('#title').val('Premium Annual Plan');
        $('#title_fa').val('طرح سالانه ممتاز');
        $('#subtitle').val('Best value for committed users');
        $('#subtitle_fa').val('بهترین ارزش برای کاربران متعهد');
        $('#price').val('3999');
        $('#price_fa').val('۳۹۹۹');
        $('#no_of_days').val('365');
        $('#no_of_days_fa').val('۳۶۵');
        $('#trial_days').val('14');
        $('#trial_days_fa').val('۱۴');
        $('#discount_badge_text').val('SAVE 83%');
        $('#discount_badge_text_fa').val('٨٣٪ صرفه‌جویی');
        $('#monthly_price').val('333.25');
        $('#monthly_price_fa').val('۳۳۳.۲۵');
        $('#gift_banner_text').val('Only AED 3,999.00/Year');
        $('#gift_banner_text_fa').val('فقط ۳۹۹۹ درهم در سال');
        $('#is_newcomer_gift').val('0');
        $('#status2').val('1');
        
        // Set rich text editor content
        quill.root.innerHTML = '<p>This is a <strong>premium annual membership plan</strong> with full access to all features.</p><ul><li>Unlimited workouts</li><li>Personalized training plans</li><li>Priority support</li></ul>';
        quillFa.root.innerHTML = '<p>این یک <strong>طرح عضویت سالانه ممتاز</strong> با دسترسی کامل به همه ویژگی‌ها است.</p><ul><li>تمرینات نامحدود</li><li>برنامه‌های تمرینی شخصی‌سازی شده</li><li>پشتیبانی اولویت‌دار</li></ul>';
        
        alert('Test data filled! You can now submit the form.');
    }
    // END AUTO-FILL FUNCTION

    jQuery(document).ready(function () {
        // Initialize Select2
        $('#categories').select2();

        // Initialize Quill editor (English)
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

        // Initialize Quill editor (Persian) with RTL
        var quillFa = new Quill('#quill-editor-fa', {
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
        
        // Force RTL direction on Persian Quill editor
        quillFa.root.setAttribute('dir', 'rtl');
        quillFa.root.style.textAlign = 'right';

        $("#planForm").validate({
            rules: {
                title: { required: true, maxlength: 255 },
                price: { required: true, number: true },
                no_of_days: { required: true, digits: true },
                trial_days: { digits: true },
                status: { required: true }
            },
            messages: {
                title: { required: "Title is required."},
                price: { required: "Price is required."},
                no_of_days: { required: "Duration is required."}
            },
            errorPlacement: function (error, element) { error.appendTo(element.parent()); },
            submitHandler: function (form) {
                // Get Quill content (English)
                var descriptionContent = quill.root.innerHTML;
                if (descriptionContent === '<p><br></p>') {
                    descriptionContent = '';
                }
                $('#description').val(descriptionContent);

                // Get Quill content (Persian)
                var descriptionContentFa = quillFa.root.innerHTML;
                if (descriptionContentFa === '<p><br></p>') {
                    descriptionContentFa = '';
                }
                $('#description_fa').val(descriptionContentFa);

                let formData = new FormData(form);
                let $btn = $('#submitButton');
                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Submitting...');

                $.ajax({
                    url: "{{ route('admin.membership_plans.store') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function (xhr) { xhr.setRequestHeader('X-CSRF-Token', $('meta[name="csrf-token"]').attr('content')); },
                    success: function (response) {
                        if (response.status == "success") {
                            Swal.fire({ text: response.message, iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/tick.svg" class="img-fluid">', confirmButtonText: "OK" }).then((result) => { if (result.isConfirmed) { window.location.href = "{{ route('admin.membership_plans') }}"; } });
                        } else {
                            $btn.prop('disabled', false).html('Submit');
                            Swal.fire({ text: response.message, iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">', icon: "error" });
                        }
                    },
                    error: function (xhr) {
                        $btn.prop('disabled', false).html('Submit');
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function (key, errorMessages) {
                                // For file input error placement
                                if(key == 'icon_image') {
                                     $("input[name=" + key + "]").closest('.mb-3').append('<label class="error">' + errorMessages[0] + '</label>');
                                } else {
                                     $("input[name=" + key + "], select[name=" + key + "]").after('<label class="error">' + errorMessages[0] + '</label>');
                                }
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
