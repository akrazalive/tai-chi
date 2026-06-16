@extends('admin.templates.layout')
@section('content')
    <form id="customerForm" autocomplete="off" class="needs-validation" novalidate enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="id" value="{{ $id }}" id="id">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="role">Role</label>
                                    <select class="form-select" id="role" data-choices data-choices-search-false name="role">
                                        @foreach($roles as $role)
                                            <option value="{{ $role }}" {{ in_array($role, $userRoles ?? []) ? 'selected' : '' }}>
                                                {{ $role }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="first_name"> name</label>
                                    <input type="text" class="form-control no_special_chars" id="name" name="name"  placeholder="Enter Name" required value="{{ $name }}">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">

                            
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="phone">Mobile number</label>
                                    <input type="text" id="phone" name="phone" class="form-control w-100 number-only" placeholder="Enter Mobile number" required value="{{ $phone }}" />

                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="email">Email address</label>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter email" required value="{{ $email }}">

                                </div>
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="password">Password</label>
                                    <input type="password" class="form-control" id="password"  placeholder="Password" name="password">

                                </div>

                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label class="form-label" for="password_confirmation">Confirm Password</label>
                                    <input type="password" class="form-control" id="password_confirmation"  placeholder="Confirm Password" name="password_confirmation">
                                </div>
                            </div>
                        </div>

                       




                        <div class="d-flex justify-content-between mb-3">
                            <button type="button" class="btn btn-dark w-sm" onclick="history.back()">Back</button>
                            <button type="submit" class="btn btn-primary w-sm" id="submitButton">Submit</button>
                        </div>
                    </div>
                </div>
                <!-- end card -->

            </div>
            <!-- end col -->

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Status</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="choices-publish-status-input" class="form-label">Status</label>

                            <select name="status" class="form-select" id="choices-publish-status-input" data-choices data-choices-search-false>
                                <option value="1" @if($status ==1) selected @endif>Active</option>
                                <option value="0" @if($status ==2 ) selected @endif>Inactive</option>
                            </select>
                        </div>


                    </div>
                    <!-- end card body -->
                </div>
                <!-- end card -->

            </div>
            <!-- end col -->
        </div>
        <!-- end row -->

    </form>
    @include('admin.templates.modals.preview')
@stop


@section('script')
    <script type='text/javascript' src="{{asset('/')}}admin_assets/assets/libs/flatpickr/flatpickr.min.js"></script>
    <script>
        jQuery(document).ready(function(){
            flatpickr("#dob", {
                enableTime: false, // Set to true if you need a time picker
                dateFormat: "Y-m-d", // Customize the format (e.g., YYYY-MM-DD)
                maxDate: "today",
            });

            $("#customerForm").validate({
                rules: {
                    dial_code:{
                        required : true,
                        digits:true
                    },
                    phone:{
                        required : true,
                        digits:true,
                        maxlength: 10
                    },
                    first_name: {
                        required: true,
                        maxlength: 255
                    },
                    last_name: {
                        required: true,
                        maxlength: 255
                    },

                    email: {
                        required: true,
                        email: true
                    },
                    password: {
                        required: (($("#id").val()!= "")?false:true),
                        minlength: 8,
                    },
                    password_confirmation: {
                        required: (($("#id").val()!= "")?false:true),
                        equalTo: "#password", // Must match the password field
                    },
                    dob: {
                        required: true,
                        date: true,
                        pastDate: true,
                    },
                    gender:{
                        required : true
                    },

                    status: {
                        required: true
                    },
                    role:{
                        required:true
                    }
                },
                messages: {
                    role:{
                        required:"Role is required."
                    },
                    dial_code:{
                        required: "Dial Code is required.",
                        pattern: "Dial code must start with a '+' followed by numbers."
                    },
                    phone:{
                        required:"Mobile Number is required.",
                        digits:"Mobile number should be number format.",
                        maxlength: "Mobile Number cannot exceed 10 characters."
                    },
                    first_name: {
                        required: "First Name is required.",
                        maxlength: "First Name cannot exceed 255 characters."
                    },
                    last_name: {
                        required: "Last Name is required.",
                        maxlength: "Last Name cannot exceed 255 characters."
                    },

                    email: {
                        required: "Email address is required",
                        email: "Please enter a valid email address."  // Error message for invalid email format
                    },

                    password: {
                        required: "Password is required",
                        minlength: "Password must be at least 8 characters long",
                    },
                    password_confirmation: {
                        required: "Please confirm your password",
                        equalTo: "Passwords do not match",
                    },
                    dob: {
                        required: "Date of birth is required.",
                        date: "Please enter a valid date.",
                        pastDate: "Date of Birth must be a past date.",
                        max: "Date of Birth must be a past date.",
                    },

                    gender: {
                        required:  "Gender is required."
                    },
                    status: {
                        required: "Please select the status."
                    },
                },
                errorPlacement: function (error, element) {
                    error.appendTo(element.parent());
                },
                submitHandler: function (form) {

                    // Use FormData to handle file uploads
                    let formData = new FormData(form);
                let $btn = $('#submitButton');
                if($btn.length === 0) $btn = $('button[type="submit"]');
                let originalText = $btn.html() || 'Submit';
                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Submitting...');
                $.ajax({
                        url: "{{ route('admin.users.store') }}", // Change to your route
                        type: "POST",
                        data: formData,
                        processData: false, // Required for file upload
                        contentType: false,
                        beforeSend: function (xhr) {
                            // Set the CSRF token in the AJAX request header
                            xhr.setRequestHeader('X-CSRF-Token', $('meta[name="csrf-token"]').attr('content'));
                        },
                        success: function (response) {
                            if(response.status == "success") {
                                Swal.fire({
                                    text: response.message,
                                    iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/tick.svg" class="img-fluid">',
                                    confirmButtonText: "OK", // Optional: Change the text of the button
                                    customClass: {
                                        confirmButton: 'custom-ok-button-class w-sm' // Add your custom class here
                                    }
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        // Redirect to the next page
                                        window.location.href = "{{ route('admin.users') }}";
                                    }
                                });
                            } else {
                                Swal.fire({
                                    text: response.message,
                                    iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">',
                                    icon: "error"
                                });
                            }

                        },
                        error: function (xhr) {
                        $btn.prop('disabled', false).html(originalText);
                            if (xhr.status === 422) {
                                let errors = xhr.responseJSON.errors;
                                $.each(errors, function (key, errorMessages) {
                                    $("input[name=" + key + "], select[name=" + key + "]").after('<label class="error">' + errorMessages[0] + '</label>');
                                });
                            } else {
                                Swal.fire({
                                    text:'Something went wrong. Please try later.',
                                    iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">',
                                    icon: "error"
                                });
                            }
                        }
                    });
                    return false; // Prevent the default form submission
                }
            });


            $.validator.addMethod("pastDate", function (value, element) {
                let inputDate = new Date(value);
                let today = new Date();
                return this.optional(element) || inputDate < today; // Date must be in the past
            }, "Date of Birth must be in the past.");
        });


        @if($id)
            let initialFormData = getFormState();
            $('#submitButton').prop('disabled', true);

            // Function to get the current form state (including file inputs)
            function getFormState() {
                let formState = {};
                $('#customerForm')
                    .find('input, select')
                    .each(function () {
                        if (this.type === 'file') {
                            formState[this.name] = this.files.length > 0 ? this.files[0].name : null;
                        } else {
                            formState[this.name] = $(this).val();
                        }
                    });
                return formState;
            }

            // Compare two objects to check if form data has changed
            function isFormChanged(initial, current) {
                return JSON.stringify(initial) !== JSON.stringify(current);
            }

            // Monitor form changes
            $('#customerForm').on('input change', function () {
                let currentFormData = getFormState();
                if (isFormChanged(initialFormData, currentFormData)) {
                    $('#submitButton').prop('disabled', false);
                } else {
                    $('#submitButton').prop('disabled', true);
                }
            });
        @endif

    </script>
@stop
