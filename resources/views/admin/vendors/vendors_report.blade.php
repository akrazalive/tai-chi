@extends('admin.templates.layout')
@section('head')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
@endsection
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card" id="vendorList">
            <div class="card-header border-0 d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Vendors</h5>
              
            </div>
            <div class="card-body border border-dashed border-end-0 border-start-0">

                 <form>
                    <div class="row g-3">
                        <div class="col-xxl-3 col-sm-4">
                            <div class="search-box">
                                <input type="text" class="form-control search" placeholder="Search by business name, username, email..."
                                    id="search_table">
                                <i class="ri-search-line search-icon"></i>
                            </div>
                        </div>
                        <div class="col-xxl-3 col-sm-4">
                            <div>
                                <input type="date" class="form-control" id="date_from" placeholder="Date From">
                            </div>
                        </div>
                        <div class="col-xxl-3 col-sm-4">
                            <div>
                                <input type="date" class="form-control" id="date_to" placeholder="Date To">
                            </div>
                        </div>

                         <div class="mb-3 col-sm-4">
                        <select class="form-control select2" name="category_id"  id="category_id">
                            <option value="" >Select Category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" >{{ $cat->title }}</option>
                            @endforeach
                        </select>
                    </div>
                        
                        
                        <div class="mb-3 col-xxl-3 col-sm-4">

                            <select name="user_status" class="form-control" id="user_status">
                                <option value="" selected>Status</option>
                                <option value="1">Active</option>
                                <option value="0">InActive</option>

                            </select>
                        </div>
                        <div class="mb-3 col-xxl-3 col-sm-4">
                        <button type="button" id="exportVendors" class="btn btn-success">
                        Export Excel
                    </button>
                    </div>
                    </div>
                </form>
                
            </div>
            <div class="card-body pt-0 mt-4">
                <div>
                    <div class="table-responsive table-card mb-1">
                        <table class="table table-nowrap align-middle" id="VendorsTable">
                            <thead class="text-muted table-light">
                                <tr class="text-uppercase">
                                    <th>Sl No</th>
                                    <th>Business Info</th>
                                    <th>Owner</th>
                                    <th>Username</th>
                                    <th>Status</th>
                                    <th>Approved</th>
                                    <th>Created At</th>
                                    
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('script')
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
    jQuery(document).ready(function () {
        var table = $('#VendorsTable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            searching: false,
            ajax: {
                url: "{{ route('admin.vendors.list') }}",
                type: 'GET',
                data: function (d) { 
                    d.search.value = $('#search_table').val(); 
                    d.date_from = $('#date_from').val();
                    d.date_to = $('#date_to').val();
                    d.category_id = $('#category_id').val();
                    d.user_status = $('#user_status').val();
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center', orderable: false, searchable: false },
                { data: 'business_info', name: 'business_name', className: 'text-start' },
                { data: 'owner_info', name: 'user.name', className: 'text-start' },
                { data: 'username', name: 'user.username', className: 'text-start' },
                { data: 'status', name: 'status', className: 'text-center', orderable: false },
                { data: 'approved', name: 'approved', className: 'text-center', orderable: false, searchable: false },
                { data: 'created_at', name: 'created_at', searchable: false, className: 'text-center' }
            ],
            order: [[6, 'desc']],
            pageLength: 10
        });
        $('#search_table').on('keyup', function () { table.draw(); });
         $('#date_from, #date_to,#category_id,#user_status').on('change', function () {
            table.draw();
        });

        $('body').on('click', '.remove-item-btn', function () {
            let href = $(this).attr('href');
            Swal.fire({
                iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/trash.svg" class="img-fluid">',
                text: 'Do you want to delete this vendor?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'No, keep it!',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({ url: href, type: 'delete', dataType: 'json', data: { "_token": "{{ csrf_token() }}" }, success: function (response) { if (response.status == 'success') { Swal.fire({ text: response.message, iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/tick.svg" class="img-fluid">', timer: 3000, timerProgressBar: true, showConfirmButton: false }).then(() => { window.location.reload(); }); } else { Swal.fire({ text: response.message, iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">', icon: 'error' }); } }, error: function () { Swal.fire({ text: 'Something went wrong. Please try later.', iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">', icon: 'error' }); } });
                }
            });
        });

        // Status Toggle
        $('body').on('click', '.toggle_status', function () {
            let id = $(this).data('id');
            let status = $(this).is(':checked') ? 1 : 0;
            // Additional check for approval if enabling
            let isApproval = $(this).data('approval'); 
            let confirmText = (status == 1 && isApproval == 1) ? 'Do you want to approve this vendor?' : 'Do you want to change the status?';
            
            // For simple toggle, maybe no confirm? User asked "give an option to approve vendor if need approval also add a toogle button to change status".
            // Let's do a direct ajax without confirm for status toggle for better UX, or confirm if critical.
            // Given "give an option to approve vendor if need approval", maybe the status toggle IS the approval mechanism if status moves from 0 to 1.
            
            $.ajax({
                url: "{{ route('admin.vendors.updateStatus') }}",
                type: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id,
                    status: status
                },
                success: function (response) {
                    if (response.status == 'success') {
                        Toastify({ text: response.message, duration: 3000, close: true, gravity: "top", position: "right", backgroundColor: "#4fbe87" }).showToast();
                        $('#VendorsTable').DataTable().ajax.reload();
                    } else {
                        Toastify({ text: response.message, duration: 3000, close: true, gravity: "top", position: "right", backgroundColor: "#f3616d" }).showToast();
                    }
                },
                error: function () {
                    Toastify({ text: "Something went wrong.", duration: 3000, close: true, gravity: "top", position: "right", backgroundColor: "#f3616d" }).showToast();
                }
            });
        });
        // Verify Vendor
        $('body').on('click', '.verify-btn', function() {
            let id = $(this).data('id');
            Swal.fire({
                title: 'Verify Vendor?',
                text: "This will approve and activate the vendor account.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, verify it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('admin.vendors.updateStatus') }}",
                        type: 'POST',
                        data: {
                            _token: "{{ csrf_token() }}",
                            id: id,
                            approve: 1 // Verify only
                        },
                        success: function (response) {
                            if (response.status == 'success') {
                                Swal.fire(
                                    'Verified!',
                                    response.message,
                                    'success'
                                ).then(() => {
                                    $('#VendorsTable').DataTable().ajax.reload();
                                });
                            } else {
                                Swal.fire('Error', response.message, 'error');
                            }
                        },
                        error: function () {
                            Swal.fire('Error', 'Something went wrong.', 'error');
                        }
                    });
                }
            });
        });
    });
</script>

<script>
$('#exportVendors').click(function () {

    let params = {
        "search[value]": $('#search_table').val(),
        date_from: $('#date_from').val(),
        date_to: $('#date_to').val(),
        category_id: $('#category_id').val(),
        user_status: $('#user_status').val()
    };

    let query = $.param(params);

    window.location.href = "{{ route('admin.vendors.export') }}?" + query;
});
</script>
@stop
