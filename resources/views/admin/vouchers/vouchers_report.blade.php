@extends('admin.templates.layout')
@section('head')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
@endsection
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card" id="voucherList">
            <div class="card-header border-0 d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Vouchers</h5>
               
            </div>
            <div class="card-body border border-dashed border-end-0 border-start-0">
                <form>
                    <div class="row g-3">
                        <div class="col-xxl-3 col-sm-4">
                            <div class="search-box">
                                <input type="text" class="form-control search" placeholder="Search by title, vendor..."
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
                    
                    <div class="mb-3 col-sm-4">
                        <select class="form-control" name="vendor_detail_id" id="vendor_detail_id" >
                            <option value="" >Select Vendor</option>
                                @foreach($vendors as $vendor)
                                    <option value="{{ $vendor->id }}">
                                        {{ $vendor->business_name }} ({{$vendor->user->name ?? 'N/A' }})
                                    </option>
                               @endforeach
                            </select>
                    </div>
                        
                        
                        <div class="mb-3 col-xxl-3 col-sm-4">

                            <select name="user_status" class="form-control" id="user_status">
                                <option value="" selected>Status</option>
                                <option value="is_trending">Trending</option>
                                <option value="is_featured">Featured</option>
                                <option value="status">Active</option>

                            </select>
                        </div>
                        
                        <div class="mb-3 col-xxl-3 col-sm-4">

                            <select class="form-control" name="offer_type" id="offer_type">
                                <option value="">Select Offer Type</option>
                                <option value="percentage" >Percentage Discount</option>
                                <option value="fixed" >Fixed Amount Discount</option>
                                <option value="buy_one_get_one" >Buy One Get One</option>
                                <option value="buy_two_get_one">Buy Two Get One</option>
                            </select>
                        </div>
                        <div class="mb-3 col-xxl-3 col-sm-4">
                        <button type="button" id="exportBtn" class="btn btn-success mb-3">
    Export Excel
</button>
</div>
                    </div>
                </form>
            </div>
            <div class="card-body pt-0 mt-4">
                <div>
                    <div class="table-responsive table-card mb-1">
                        <table class="table table-nowrap align-middle" id="VouchersTable">
                            <thead class="text-muted table-light">
                                <tr class="text-uppercase">
                                    <th>Sl No</th>
                                    <th>Title</th>
                                    <th>Vendor</th>
                                    <th>Categories</th>
                                    <th>Offer Type</th>
                                    <th>Discount</th>
                                    <th>Usage</th>
                                    <th>Expiry</th>
                                    <th>Status</th>
                                    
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
        var table = $('#VouchersTable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            searching: false,
            ajax: {
                url: "{{ route('admin.vouchers.list') }}",
                type: 'GET',
                data: function (d) { 
                    d.search.value = $('#search_table').val(); 
                    d.date_from = $('#date_from').val();
                    d.date_to = $('#date_to').val();
                    d.category_id = $('#category_id').val();
                    d.user_status = $('#user_status').val();
                    d.vendor_detail_id = $('#vendor_detail_id').val();
                    d.offer_type = $('#offer_type').val();
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center', orderable: false, searchable: false },
                { data: 'title', name: 'title', className: 'text-start' },
                { data: 'vendor', name: 'vendorDetail.business_name', className: 'text-start' },
                { data: 'categories', name: 'categories', className: 'text-start', orderable: false },
                { data: 'offer_type', name: 'offer_type', className: 'text-center' },
                { data: 'discount', name: 'discount_value', className: 'text-center' },
                { data: 'usage', name: 'total_count', className: 'text-center' },
                { data: 'expiry', name: 'expiry_date', className: 'text-center' },
                { data: 'status', name: 'status', className: 'text-center', orderable: false },
            ],
            pageLength: 10
        });
        $('#search_table').on('keyup', function () { table.draw(); });

        $('#date_from, #date_to,#category_id,#user_status,#vendor_detail_id,#offer_type').on('change', function () {
            table.draw();
        });

        $('body').on('click', '.delete-btn', function () {
            let id = $(this).data('id');
            let url = "{{ route('admin.vouchers.destroy', ':id') }}".replace(':id', id);
            Swal.fire({
                iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/trash.svg" class="img-fluid">',
                text: 'Do you want to delete this voucher?',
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
<script>
    $('#exportBtn').click(function (e) {
    e.preventDefault(); // 🔥 STOP FORM SUBMIT

    let params = {
        search: $('#search_table').val(),
        date_from: $('#date_from').val(),
        date_to: $('#date_to').val(),
        category_id: $('#category_id').val(),
        vendor_detail_id: $('#vendor_detail_id').val(),
        offer_type: $('#offer_type').val(),
        user_status: $('#user_status').val(),
    };

    let query = $.param(params);

    let route = "{{ route('admin.vouchers.export') }}?" + query;

    window.location.href = route;
});
</script>

@stop
