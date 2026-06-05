@extends('vendor.templates.layout')
@section('head')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
@endsection
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card" id="bannerList">
            <div class="card-header border-0 d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Banners</h5>
                <div>
                    <a class="btn btn-success" href="{{ route('vendor.banners.create') }}">+ New Banner</a>
                </div>
            </div>
            <div class="card-body border border-dashed border-end-0 border-start-0">
                <form>
                    <div class="row g-3">
                        <div class="col-xxl-5 col-sm-6">
                            <div class="search-box">
                                <input type="text" class="form-control search" placeholder="Search banners..."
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
                        <table class="table table-nowrap align-middle" id="BannersTable">
                            <thead class="text-muted table-light">
                                <tr class="text-uppercase">
                                    <th>Sl No</th>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Link</th>
                                    <th>Order</th>
                                    <th>Status</th>
                                    <th>Actions</th>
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
        var table = $('#BannersTable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            searching: false,
            ajax: {
                url: "{{ route('vendor.banners.list') }}",
                type: 'GET',
                data: function (d) { d.search.value = $('#search_table').val(); }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center', orderable: false, searchable: false },
                { data: 'image', name: 'image', className: 'text-center', orderable: false },
                { data: 'title', name: 'title', className: 'text-start' },
                { data: 'link', name: 'link', className: 'text-start', orderable: false },
                { data: 'sort_order', name: 'sort_order', className: 'text-center' },
                { data: 'status', name: 'status', className: 'text-center', orderable: false },
                { data: 'action', orderable: false, searchable: false, className: 'text-center' }
            ],
            pageLength: 10
        });
        $('#search_table').on('keyup', function () { table.draw(); });

        $('body').on('click', '.delete-btn', function () {
            let id = $(this).data('id');
            let url = "{{ route('vendor.banners.destroy', ':id') }}".replace(':id', id);
            Swal.fire({
                iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/trash.svg" class="img-fluid">',
                text: 'Do you want to delete this banner?',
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
@stop
