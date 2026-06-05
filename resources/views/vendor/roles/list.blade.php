@extends('vendor.templates.layout')
@section('head')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
@endsection
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card" id="orderList">
                <div class="card-header border-0">
                    <div class="row align-items-center gy-3">
                        <div class="col-sm">
                            <h5 class="card-title mb-0">Roles</h5>
                        </div>
                        <div class="col-sm-auto">
                            <div class="d-flex gap-1 flex-wrap">
                                @if(auth()->user()->can("roles-create"))
                                <a type="button" class="btn btn-primary add-btn" href="{{ route('vendor.roles.create') }}" ><i class="ri-add-line align-bottom me-1"></i>Create New Role</a>
                                <!-- <button type="button" class="btn btn-info"><i class="ri-file-download-line align-bottom me-1"></i> Export</button> -->
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body border border-dashed border-end-0 border-start-0">
                    <form>
                        <div class="row g-3">
                            <div class="col-xxl-5 col-sm-6">
                                <div class="search-box">
                                    <input type="text" class="form-control search" placeholder="Search for Role Name..." id="search_table">
                                    <i class="ri-search-line search-icon"></i>
                                </div>
                            </div>
                            <!--end col-->
                        </div>
                        <!--end row-->
                    </form>
                </div>
                <div class="card-body pt-0 mt-4">
                    <div>

                        <div class="table-responsive table-card mb-1" >
                            <table class="table table-nowrap align-middle" id="RolesTable">
                                <thead class="text-muted table-light">
                                <tr class="text-uppercase">
                                    <th>Sl No</th>
                                    <th>Name</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                            </table>
                        </div>
                    </div>

                </div>
            </div>

        </div>
        <!--end col-->
    </div>
@stop

@section('script')
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <script>
        jQuery(document).ready(function(){
            var table = $('#RolesTable').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                searching: false, // Disable the default search box
                ajax: {
                    url: "{{ route('vendor.roles.list') }}",
                    type:'GET',
                    data: function(d) {
                        // Add the external search value to the request
                        d.search.value = $('#search_table').val();
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center', orderable: false },
                    { data: 'name', name: 'name' , className: 'text-center'},
                    { data: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],
                columnDefs: [{
                    targets: 0,
                    searchable: false,
                    orderable: false,
                }],
                order: [[7, 'dsc']],
                pageLength: 10
            });
            $('#search_table').on('keyup', function() {
                // Trigger the search for DataTable using the external input value
                table.draw();
            });

            $("body").on("click", ".remove-item-btn", function () {
                let id = $(this).data("id");
                let href = $(this).attr('href');


                Swal.fire({
                    iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/trash.svg" class="img-fluid">',
                    text: "Do you want to delete role?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'No, keep it!',
                    reverseButtons: true,
                    customClass: {
                        confirmButton: 'custom-ok-button-class',
                        cancelButton: 'btn custom-cancel-button-class',
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: href,
                            type: 'delete',
                            dataType: 'json',
                            data: {
                                "_token": "{{ csrf_token() }}",
                            },
                            success: function(response) {
                                if (response.status == "success") {
                                    Swal.fire({
                                        iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/tick.svg" class="img-fluid">',
                                        text: response.message,
                                        timer: 3000,              // Duration in milliseconds (3 seconds here)
                                        timerProgressBar: true,   // Show a progress bar for the timer
                                        showConfirmButton: false  // Hide the confirm button
                                    }).then(() => {
                                        // Reload the page after the timer ends
                                        window.location.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        toast: true,
                                        position: 'top-end',
                                        iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">',
                                        text: response.message,
                                        showConfirmButton: false,
                                        timer: 3000,
                                        timerProgressBar: true
                                    });
                                }
                            },
                            error: function(xhr, textStatus, errorMessage) {
                                if (xhr.status === 404 || xhr.status === 500) {
                                    Swal.fire({
                                        text: xhr.responseJSON.message,
                                        iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">',
                                        confirmButtonText: "OK", // Optional: Change the text of the button
                                        customClass: {
                                            confirmButton: 'custom-ok-button-class w-sm' // Add your custom class here
                                        }
                                    });
                                } else {
                                    Swal.fire({
                                        text: "Something went wrong. Please try again later.",
                                        iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">',
                                        confirmButtonText: "OK", // Optional: Change the text of the button
                                        customClass: {
                                            confirmButton: 'custom-ok-button-class w-sm' // Add your custom class here
                                        }
                                    });
                                }
                            }
                        });

                    }
                });
            });

        });
    </script>
@stop
