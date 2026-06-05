@extends('vendor.templates.layout')
@section('head')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
@endsection
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card" id="redemptionList">
            <div class="card-header border-0 d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">
                    Voucher Redemptions
                    @if(isset($user_id) && !empty($user_id))
                        <span class="badge bg-primary ms-2">Filtered by {{ $user_name ?? 'User #' . $user_id }}</span>
                        <a href="{{ route('vendor.redemptions') }}" class="btn btn-sm btn-light ms-2">Clear Filter</a>
                    @endif
                </h5>
            </div>
            <div class="card-body border border-dashed border-end-0 border-start-0">
                <form>
                    <div class="row g-3">
                        <div class="col-xxl-5 col-sm-6">
                            <div class="search-box">
                                <input type="text" class="form-control search" placeholder="Search by order, customer, vendor..."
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
                        <table class="table table-nowrap align-middle" id="RedemptionsTable">
                            <thead class="text-muted table-light">
                                <tr class="text-uppercase">
                                    <th>Sl No</th>
                                    <th>Order Info</th>
                                    <th>Customer</th>
                                    <th>Vendor</th>
                                    <th>Voucher Title</th>
                                    <th>Bill & Saved</th>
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
        var table = $('#RedemptionsTable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            searching: false,
            ajax: {
                url: "{{ route('vendor.redemptions.list') }}",
                type: 'GET',
                data: function (d) { 
                    d.search.value = $('#search_table').val(); 
                    @if(isset($user_id) && !empty($user_id))
                        d.user_id = "{{ $user_id }}";
                    @endif
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center', orderable: false, searchable: false },
                { data: 'order_info', name: 'order_number', className: 'text-start' },
                { data: 'customer', name: 'user.name', className: 'text-start' },
                { data: 'vendor', name: 'vendorUser.vendorDetail.business_name', className: 'text-start' },
                { data: 'voucher', name: 'voucher_title', className: 'text-start' },
                { data: 'amount', name: 'bill_amount', className: 'text-center' },
                { data: 'action', orderable: false, searchable: false, className: 'text-center' }
            ],
            pageLength: 20
        });
        $('#search_table').on('keyup', function () { table.draw(); });
    });
</script>
@stop
