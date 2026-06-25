@extends('admin.templates.layout')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">{{ $page_heading }}</h5>
            </div>
            <div class="card-body">
                <form id="notificationForm" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="title" name="title" required>
                            </div>
                            <input type="hidden" name="type" value="general">
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="title_fa" class="form-label">Title (Persian)</label>
                                <input type="text" class="form-control" dir="rtl" id="title_fa" name="title_fa" placeholder="عنوان را به فارسی وارد کنید">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="description_fa" class="form-label">Description (Persian)</label>
                                <textarea class="form-control" dir="rtl" id="description_fa" name="description_fa" rows="4" style="font-family:'Tahoma','Arial',sans-serif;" placeholder="توضیحات را به فارسی وارد کنید"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Image (Optional)</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        <small class="text-muted">Max size: 5MB. Formats: JPEG, PNG, JPG, GIF</small>
                    </div>

                    <hr class="my-4">

                    <h6 class="mb-3">Select Recipients</h6>

                    <div class="mb-3 d-none">
                        <label for="companies" class="form-label">Companies</label>
                        <select class="form-control select2-multiple" id="companies" name="company_ids[]" multiple="multiple">
                            <option value="all">All Companies</option>
                            @foreach($companies as $company)
                                <option value="{{ $company->id }}">{{ $company->name }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Select "All Companies" or specific companies</small>
                    </div>

                    <div class="mb-3 d-none">
                        <label for="managers" class="form-label">Managers</label>
                        <select class="form-control select2-multiple" id="managers" name="manager_ids[]" multiple="multiple" disabled>
                            <option value="">Select companies first</option>
                        </select>
                    </div>

                    <div class="mb-3 d-none">
                        <label for="employees" class="form-label">Employees</label>
                        <select class="form-control select2-multiple" id="employees" name="employee_ids[]" multiple="multiple" disabled>
                            <option value="">Select companies first</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="staff" class="form-label">Customers</label>
                        <select class="form-control select2-multiple" id="staff" name="staff_ids[]" multiple="multiple">
                            <option value="">Loading...</option>
                        </select>
                        <small class="text-muted">Select Customers</small>
                    </div>

                    <div class="text-end">
                        <a href="{{ route('admin.public_notifications') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Create Notification</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        // Initialize Select2
        $('.select2-multiple').select2({
            placeholder: 'Select options',
            allowClear: true,
            width: '100%'
        });

        // Load staff members on page load
        $.ajax({
            url: "{{ route('admin.public_notifications.get_staff') }}",
            type: 'GET',
            success: function(response) {
                var staffSelect = $('#staff');
                staffSelect.html('');
                
                // Add "All Staff" option
                staffSelect.append(new Option('All Staff', 'all_staff'));
                
                if (response.length > 0) {
                    response.forEach(function(staff) {
                        var roleLabel = staff.email;
                        staffSelect.append(new Option(staff.name + ' (' + roleLabel + ')', staff.id));
                    });
                } else {
                    staffSelect.append(new Option('No staff found', ''));
                }
                
                // Reinitialize Select2
                staffSelect.select2({
                    placeholder: 'Select Customers',
                    allowClear: true,
                    width: '100%'
                });
            }
        });

        // Handle company selection
        $('#companies').on('change', function() {
            var selectedCompanies = $(this).val();
            
            if (!selectedCompanies || selectedCompanies.length === 0) {
                $('#managers, #employees').prop('disabled', true).html('<option value="">Select companies first</option>');
                return;
            }

            // Check if "All Companies" is selected
            if (selectedCompanies.includes('all')) {
                // Disable manager and employee selects and show message
                $('#managers').html('<option value="">All managers will be notified</option>').prop('disabled', true);
                $('#employees').html('<option value="">All employees will be notified</option>').prop('disabled', true);
                return;
            }

            // Get actual company IDs
            var companyIds = selectedCompanies;

            // Load managers
            $.ajax({
                url: "{{ route('admin.public_notifications.get_managers') }}",
                type: 'GET',
                data: { company_ids: companyIds },
                success: function(response) {
                    var managerSelect = $('#managers');
                    managerSelect.html('');
                    
                    // Add "All Managers" option
                    managerSelect.append(new Option('All Managers', 'all_managers'));
                    
                    if (response.length > 0) {
                        response.forEach(function(manager) {
                            managerSelect.append(new Option(manager.name + ' (' + manager.email + ')', manager.id));
                        });
                        managerSelect.prop('disabled', false);
                    } else {
                        managerSelect.html('<option value="">No managers found</option>');
                    }
                    
                    // Destroy existing Select2 instance if it exists
                    if (managerSelect.hasClass("select2-hidden-accessible")) {
                        managerSelect.select2('destroy');
                    }
                    
                    // Reinitialize Select2
                    managerSelect.select2({
                        placeholder: 'Select managers',
                        allowClear: true,
                        width: '100%'
                    });
                }
            });

            // Load employees
            $.ajax({
                url: "{{ route('admin.public_notifications.get_employees') }}",
                type: 'GET',
                data: { company_ids: companyIds },
                success: function(response) {
                    var employeeSelect = $('#employees');
                    employeeSelect.html('');
                    
                    // Add "All Employees" option
                    employeeSelect.append(new Option('All Employees', 'all_employees'));
                    
                    if (response.length > 0) {
                        response.forEach(function(employee) {
                            employeeSelect.append(new Option(employee.name + ' (' + employee.email + ')', employee.id));
                        });
                        employeeSelect.prop('disabled', false);
                    } else {
                        employeeSelect.html('<option value="">No employees found</option>');
                    }
                    
                    // Destroy existing Select2 instance if it exists
                    if (employeeSelect.hasClass("select2-hidden-accessible")) {
                        employeeSelect.select2('destroy');
                    }
                    
                    // Reinitialize Select2
                    employeeSelect.select2({
                        placeholder: 'Select employees',
                        allowClear: true,
                        width: '100%'
                    });
                }
            });
        });

        // Handle "All Companies" selection - prevent mixing with individual companies
        $('#companies').on('select2:select', function(e) {
            var selectedData = e.params.data;
            var currentValues = $(this).val() || [];
            
            if (selectedData.id === 'all') {
                // If "All Companies" is selected, deselect everything else
                $(this).val(['all']).trigger('change');
            } else if (currentValues.includes('all')) {
                // If individual company is selected while "All" is selected, remove "All"
                var filtered = currentValues.filter(function(val) { return val !== 'all'; });
                $(this).val(filtered).trigger('change');
            }
        });

        // Handle "All Managers" selection - prevent mixing with individual managers
        $(document).on('select2:select', '#managers', function(e) {
            var selectedData = e.params.data;
            var currentValues = $(this).val() || [];
            
            if (selectedData.id === 'all_managers') {
                // If "All Managers" is selected, deselect everything else
                $(this).val(['all_managers']).trigger('change');
            } else if (currentValues.includes('all_managers')) {
                // If individual manager is selected while "All" is selected, remove "All"
                var filtered = currentValues.filter(function(val) { return val !== 'all_managers'; });
                $(this).val(filtered).trigger('change');
            }
        });

        // Handle "All Employees" selection - prevent mixing with individual employees
        $(document).on('select2:select', '#employees', function(e) {
            var selectedData = e.params.data;
            var currentValues = $(this).val() || [];
            
            if (selectedData.id === 'all_employees') {
                // If "All Employees" is selected, deselect everything else
                $(this).val(['all_employees']).trigger('change');
            } else if (currentValues.includes('all_employees')) {
                // If individual employee is selected while "All" is selected, remove "All"
                var filtered = currentValues.filter(function(val) { return val !== 'all_employees'; });
                $(this).val(filtered).trigger('change');
            }
        });

        // Handle "All Staff" selection - prevent mixing with individual staff
        $(document).on('select2:select', '#staff', function(e) {
            var selectedData = e.params.data;
            var currentValues = $(this).val() || [];
            
            if (selectedData.id === 'all_staff') {
                // If "All Staff" is selected, deselect everything else
                $(this).val(['all_staff']).trigger('change');
            } else if (currentValues.includes('all_staff')) {
                // If individual staff is selected while "All" is selected, remove "All"
                var filtered = currentValues.filter(function(val) { return val !== 'all_staff'; });
                $(this).val(filtered).trigger('change');
            }
        });

        // Handle form submission
        $('#notificationForm').on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData(this);

            $.ajax({
                url: "{{ route('admin.public_notifications.store') }}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message,
                            showConfirmButton: false,
                            timer: 1500
                        }).then(() => {
                            window.location.href = response.redirect;
                        });
                    } else {
                        Swal.fire('Error!', response.message, 'error');
                    }
                },
                error: function(xhr) {
                    var message = 'Failed to create notification';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }
                    Swal.fire('Error!', message, 'error');
                }
            });
        });
    });
</script>
@endsection
