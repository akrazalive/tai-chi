@extends('vendor.templates.layout')

@section('head')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card" id="contactList">
            <div class="card-header border-0 d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Contact Submissions</h5>
            </div>
            <div class="card-body border border-dashed border-end-0 border-start-0">
                <form>
                    <div class="row g-3">
                        <div class="col-xxl-5 col-sm-6">
                            <div class="search-box">
                                <input type="text" class="form-control search" placeholder="Search submissions..."
                                    id="search_table">
                                <i class="ri-search-line search-icon"></i>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="card-body pt-0 mt-4">
                <div>
                    <div class="table-responsive table-card mb-1">
                        <table class="table table-nowrap align-middle" id="ContactTable">
                            <thead class="text-muted table-light">
                                <tr class="text-uppercase">
                                    <th>No</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Subject & Message</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
    jQuery(document).ready(function () {
        var table = $('#ContactTable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            searching: false,
            ajax: {
                url: "{{ route('vendor.contact_us.list') }}",
                type: 'GET',
                data: function (d) { d.search.value = $('#search_table').val(); }
            },
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                {data: 'name', name: 'name'},
                {data: 'email', name: 'email'},
                {data: 'subject_message', name: 'subject'},
                {data: 'timestamps', name: 'created_at'},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ],
            pageLength: 10
        });

        $('#search_table').on('keyup', function () { table.draw(); });

        $('body').on('click', '.delete-btn', function () {
            let id = $(this).data('id');
            let url = "{{ route('vendor.contact_us.destroy', ':id') }}".replace(':id', id);
            Swal.fire({
                iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/trash.svg" class="img-fluid">',
                text: 'Do you want to delete this submission?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'No, keep it!',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({ 
                        url: url, 
                        type: 'delete', 
                        dataType: 'json', 
                        data: { "_token": "{{ csrf_token() }}" }, 
                        success: function (response) { 
                            if (response.status == 'success') { 
                                Swal.fire({ 
                                    text: response.message, 
                                    iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/tick.svg" class="img-fluid">', 
                                    timer: 3000, 
                                    timerProgressBar: true, 
                                    showConfirmButton: false 
                                }).then(() => { 
                                    table.draw(); 
                                }); 
                            } else { 
                                Swal.fire({ 
                                    text: response.message, 
                                    iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">', 
                                    icon: 'error' 
                                }); 
                            } 
                        }, 
                        error: function () { 
                            Swal.fire({ 
                                text: 'Something went wrong. Please try later.', 
                                iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">', 
                                icon: 'error' 
                            }); 
                        } 
                    });
                }
            });
        });
    });
</script>
@endsection
