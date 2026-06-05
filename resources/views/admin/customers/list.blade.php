@extends('admin.templates.layout')
@section('head')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
@endsection
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card" id="customerList">
            <div class="card-header border-0">
                <div class="d-flex align-items-center">
                    <h5 class="card-title mb-0 flex-grow-1">Customers</h5>
                </div>
            </div>
            <div class="card-body border border-dashed border-end-0 border-start-0">
                <form>
                    <div class="row g-3">
                        <div class="col-xxl-3 col-sm-4">
                            <div class="search-box">
                                <input type="text" class="form-control search" placeholder="Search for customer..." id="search_table">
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
                         <div class="mb-3 col-xxl-3 col-sm-4">

                            <select name="membership_plan_id" class="form-control" id="membership_plan_id">
                                <option value="">Membership Plan</option>

                                @foreach($plans as $plan)
                               
                                    <option value="{{ $plan->id }}">
                                        {{ $plan->title }} - {{ config('global.default_currency_code') }} {{ $plan->price }}
                                    </option>
                                   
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
                    </div>
                </form>
               
            </div>
            <div class="card-body pt-0 mt-3">
                
                        <form id="importForm" enctype="multipart/form-data">
                @csrf
                            <div class="row">
                                <div class="col-lg-4 mb-3">
                                    <input type="file" name="file" id="file" class="form-control" required>
                                </div>
                                <div class="col-lg-5 mb-3">
                                    <div class="d-flex gap-2 flex-wrap">
                                        <button type="submit" class="btn btn-success">Import Users</button>
                                        <a href="{{ asset('imports/ExampleExportSheet.xlsx') }}" class="btn btn-success" target="_blank">Download Excel</a>
                                    </div>
                                </div>
                            </div>
                        </form>
                
                 
                <div>
                    <div class="table-responsive table-card mb-1">
                        <table class="table table-nowrap align-middle" id="customerTable">
                            <thead class="text-muted table-light">
                                <tr class="text-uppercase">
                                    <th class="sort" data-sort="id" style="width: 50px;">Sl No</th>
                                    <th class="sort" data-sort="name">Customer</th>
                                    <th class="sort" data-sort="email">Email</th>
                                    <th class="sort" data-sort="email">Membership Plan</th>
                                    <th class="sort" data-sort="email">Membership Plan Expiry</th>
                                    <th class="sort" data-sort="created_date">Joined Date</th>
                                    <th class="sort" data-sort="status">Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="list form-check-all">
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
    $(document).ready(function () {
        var table = $('#customerTable').DataTable({
            processing: true,
            serverSide: true,
            searching: false, // Custom search input used
            ajax: {
                url: "{{ route('admin.customers.list') }}",
                data: function (d) {
                    d.search.value = $('#search_table').val();
                    d.date_from = $('#date_from').val();
                    d.date_to = $('#date_to').val();
                    d.membership_plan_id = $('#membership_plan_id').val();
                    d.user_status = $('#user_status').val();
                }
            },
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                {data: 'name', name: 'name'},
                {data: 'email', name: 'email'},
                 {data: 'plan', name: 'plan', orderable: false, searchable: false},
                 {data: 'membership_expiry_date', name: 'membership_expiry_date', orderable: false, searchable: false},
                {data: 'created_at', name: 'created_at'},
                {data: 'status', name: 'status'},
                {data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center'}
            ],
            language: {
                searchPlaceholder: "Search records"
            }
        });

        $('#search_table').on('keyup', function () {
            table.draw();
        });

        $('#date_from, #date_to,#membership_plan_id,#user_status').on('change', function () {
            table.draw();
        });
    });
    $("#importForm").submit(function(e){
    e.preventDefault();

    let formData = new FormData(this);

    $.ajax({
        url: "{{ route('admin.customers.import') }}",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,

        success: function(res){
            if(res.status === "success"){
                Swal.fire("Success", res.message, "success")
                    .then(() => location.reload());
            } else {
                Swal.fire("Error", res.message, "error");
            }
        },

        error: function(){
            Swal.fire("Error", "Import failed", "error");
        }
    });
});
</script>
@endsection
