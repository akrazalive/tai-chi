@extends('admin.templates.layout')
@section('head')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
@endsection
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card" id="orderList">
            <div class="card-header border-0 d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Sleep Hours</h5>
                <div>
                    <a class="btn btn-success" href="{{ route('admin.sleep_hours.create') }}">+ Add New</a>
                </div>
            </div>
            <div class="card-body border border-dashed border-end-0 border-start-0">
                <form>
                    <div class="row g-3">
                        <div class="col-xxl-5 col-sm-6">
                            <div class="search-box">
                                <input type="text" class="form-control search" placeholder="Search..."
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
                        <table class="table table-nowrap align-middle" id="SleepHoursTable">
                            <thead class="text-muted table-light">
                                <tr class="text-uppercase">
                                    <th>Sl No</th>
                                    <th>Title</th>
                                    <th>Min Hours</th>
                                    <th>Max Hours</th>
                                    <th>Sort Order</th>
                                    <th>Status</th>
                                    <th>Timestamps</th>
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
        var table = $('#SleepHoursTable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            searching: false,
            ajax: {
                url: "{{ route('admin.sleep_hours.list') }}",
                type: 'GET',
                data: function (d) { d.search.value = $('#search_table').val(); }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center', orderable: false, searchable: false },
                { data: 'title_info', name: 'title', className: 'text-start' },
                { data: 'min_hours', name: 'min_hours', className: 'text-center' },
                { data: 'max_hours', name: 'max_hours', className: 'text-center' },
                { data: 'sort_order', name: 'sort_order', className: 'text-center' },
                { data: 'status', name: 'status', className: 'text-center', orderable: false },
                { data: 'timestamps', name: 'created_at', searchable: false, className: 'text-start' },
                { data: 'action', orderable: false, searchable: false, className: 'text-center' }
            ],
            order: [[6, 'desc']],
            pageLength: 10
        });
        $('#search_table').on('keyup', function () { table.draw(); });

        $('body').on('click', '.remove-item-btn', function (e) {
            e.preventDefault();
            let href = $(this).attr('href');
            Swal.fire({
                iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/trash.svg" class="img-fluid">',
                text: 'Do you want to delete this sleep hour?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'No, keep it!',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({ 
                        url: href, 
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
                                }).then(() => { table.draw(); }); 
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
