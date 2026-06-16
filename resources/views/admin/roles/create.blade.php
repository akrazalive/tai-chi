@extends('admin.templates.layout')
@section('content')
    <form id="RoleForm" autocomplete="off" class="needs-validation" novalidate enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="id" value="{{ $id }}">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Role Details</h5>
                    </div>
                    <div class="card-body">
                        <input type="hidden" id="id-field" />
                        <div class="row">

                            <div class="mb-3">
                                <label for="title" class="form-label">Role Name</label>
                                <input type="text" id="title" name="name" class="form-control no_special_chars" placeholder="Enter Role Name" required value="{{ $name }}" />
                            </div>
                        </div>
                        <div class="list-group nested-list nested-sortable">
                            <div class="list-group-item nested-1">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="select-all">
                                    <label class="form-check-label" for="main0">
                                        <i class="ri-dashboard-2-line fs-16 align-middle text-primary me-2"></i>
                                        Permissions
                                    </label>
                                </div>
                                <div class="list-group nested-list nested-sortable">
                                    @foreach($permissions as $permission)
                                        <div class="list-group-item nested-2">
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" id="formCheck{{ $permission->id }}" name="permissions[]" value="{{ $permission->id }}" {{ in_array($permission->id, $role_permissions) ? 'checked' : ''}}>
                                                <label class="form-check-label" for="formCheck{{ $permission->id }}">
                                                    {{ $permission->name }}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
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
        </div>

    </form>
@stop
@section('script')
    <script type='text/javascript' language="javasript">
        $(document).ready(function () {
            $("#RoleForm").validate({
                rules: {
                    name: {
                        required: true,
                        maxlength: 255
                    },
                    'permissions[]': {
                        required: false
                    },
                },
                messages: {
                    name: {
                        required: "Please enter the Role Name.",
                        maxlength: "The Role Name cannot exceed 255 characters."
                    },
                    'permissions[]': {
                        required: "Please select atleast one Permission."
                    }
                },
                errorPlacement: function (error, element) {
                    error.appendTo(element.parent());
                },
                submitHandler: function (form) {

                    let formData = new FormData(form);
                let $btn = $('#submitButton');
                if($btn.length === 0) $btn = $('button[type="submit"]');
                let originalText = $btn.html() || 'Submit';
                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Submitting...');
                $.ajax({
                        url: "{{ route('admin.roles.store') }}", // Change to your route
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
                                        window.location.href = "{{ route('admin.roles') }}";
                                    }
                                });
                            } else {
                                Swal.fire({
                                    text: response.message,
                                    iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">',
                                });
                            }

                        },
                        error: function (xhr) {
                        $btn.prop('disabled', false).html(originalText);
                            if (xhr.status === 422) {
                                let errors = xhr.responseJSON.errors;
                                // Clear previous error messages
                                $("#RoleForm").find('.error').remove();
                                // Loop through all errors and display them
                                $.each(errors, function (key, errorMessages) {
                                    if (key === 'permissions') {
                                        // For checkboxes array (permissions[])
                                        $("input[name='permissions[]']").closest('.form-check').first().after('<label class="error">' + errorMessages[0] + '</label>');
                                    } else {
                                        // For other fields like 'name'
                                        $("input[name=" + key + "], select[name=" + key + "]").after('<label class="error">' + errorMessages[0] + '</label>');
                                    }
                                });
                            } else if(xhr.status == 500){
                                Swal.fire({
                                    text:  xhr.response.message,
                                    iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">',

                                });
                            } else {
                                Swal.fire({
                                    text: "Something went wrong. Please try later",
                                    iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">',
                                });
                            }
                        }
                    });
                    return false;
                }
            });

            $('#select-all').on('change', function() {
                // Check if the primary checkbox is checked or unchecked
                var isChecked = $(this).prop('checked');

                // Set all other checkboxes to the same state
                $('.form-check-input').prop('checked', isChecked);
            });

            // If any child checkbox is unchecked, uncheck the "select all" checkbox
            $('.form-check-input').on('change', function() {
                // If any of the child checkboxes is unchecked, uncheck the "select all" checkbox
                if ($('.form-check-input:checked').length === $('.form-check-input').length) {
                    $('#select-all').prop('checked', true); // If all are checked, check the "select all"
                } else {
                    $('#select-all').prop('checked', false); // Otherwise, uncheck it
                }
            });


        @if($id)
            let initialFormData = getFormState();
            $('#submitButton').prop('disabled', true);

            // Function to get the current form state (including file inputs)
            function getFormState() {
                let formData = {};
                $('#RoleForm')
                    .find('input, select')
                    .each(function () {

                        let type = $(this).attr('type');
                        let name = $(this).attr('name');

                        if (!name) {
                            // Skip elements without a name attribute
                            return true; // Equivalent to 'continue' in jQuery's .each loop
                        }

                        if (type === 'file') {
                            // For file inputs, store whether a file is selected
                            formData[name] = this.files.length > 0 ? this.files[0].name : '';
                        } else if (type === 'checkbox') {
                            if (name.endsWith('[]')) {
                                // For checkboxes with array names, collect all checked values
                                formData[name] = formData[name] || [];
                                if ($(this).is(':checked')) {
                                    formData[name].push($(this).val());
                                }
                            } else {
                                // For single checkboxes, store whether it is checked
                                formData[name] = $(this).is(':checked');
                            }
                        } else {
                            // For other inputs and selects, store their values
                            formData[name] = $(this).val();
                        }
                    });
                return formData;
            }

            // Compare two objects to check if form data has changed
            function isFormChanged(initial, current) {
                return JSON.stringify(initial) !== JSON.stringify(current);
            }

            // Monitor form changes
            $('#RoleForm').on('input change', function () {
                let currentFormData = getFormState();
                if (isFormChanged(initialFormData, currentFormData)) {
                    $('#submitButton').prop('disabled', false);
                } else {
                    $('#submitButton').prop('disabled', true);
                }
            });
        @endif


        });
    </script>
@stop
