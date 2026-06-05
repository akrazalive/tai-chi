@extends('vendor.templates.layout')

@section('content')

<form id="customerForm" autocomplete="off">
    @csrf

    <input type="hidden" name="id" value="{{ $id }}" id="id">

    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">

                    <!-- USERNAME -->
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control"
                               name="username" id="username"
                               value="{{ $username }}" required>
                    </div>

                    <!-- NAME -->
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control"
                               name="name" id="name"
                               value="{{ $name }}" required>
                    </div>

                    <!-- EMAIL -->
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control"
                               name="email" id="email"
                               value="{{ $email }}" required>
                    </div>

                    <!-- PASSWORD -->
                    <div class="row">
                        <div class="col-md-6">
                            <input type="password" class="form-control"
                                   name="password" id="password"
                                   placeholder="Password">
                        </div>
                        <div class="col-md-6">
                            <input type="password" class="form-control"
                                   name="password_confirmation"
                                   placeholder="Confirm Password">
                        </div>
                        <div class="mb-3">
    <label class="form-label">Membership Plan</label>

    <select name="membership_plan_id" class="form-control" id="membership_plan_id">
        <option value="">Select Plan</option>

        @foreach($plans as $plan)
        @if($plan->id >= $membership_plan_id)
            <option value="{{ $plan->id }}"
                @if(isset($membership_plan_id) && $membership_plan_id == $plan->id) selected @endif>
                {{ $plan->title }} - AED {{ $plan->price }}
            </option>
             @endif
        @endforeach
       

    </select>
</div>
                    </div>
                    

                    <div class="mt-4 d-flex justify-content-between">
                        <button type="button" onclick="history.back()" class="btn btn-dark">Back</button>
                        <button type="submit" id="submitButton" class="btn btn-primary">Submit</button>
                    </div>

                </div>
            </div>

        </div>
    </div>
</form>

@stop


@section('script')

<script>
$(document).ready(function(){

    $("#customerForm").validate({

        rules: {
            username: {
                required: true,
                maxlength: 255
            },
            name: {
                required: true,
                maxlength: 255
            },
            email: {
                required: true,
                email: true
            },
            password: {
                required: ($("#id").val() == ""),
                minlength: 8
            },
            password_confirmation: {
                required: ($("#id").val() == ""),
                equalTo: "#password"
            }
        },

        submitHandler: function(form){

            let formData = new FormData(form);

            $.ajax({
                url: "{{ route('vendor.customers.store') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,

                success: function(res){
                    if(res.status === "success"){
                        Swal.fire("Success", res.message, "success")
                            .then(() => window.location.href = "{{ route('vendor.customers') }}");
                    } else {
                        Swal.fire("Error", res.message, "error");
                    }
                },

                error: function(xhr){
                    if(xhr.status === 422){
                        let errors = xhr.responseJSON.errors;
                        $(".error").remove();

                        $.each(errors, function(k,v){
                            $("[name="+k+"]").after('<label class="error">'+v[0]+'</label>');
                        });
                    }
                }
            });

            return false;
        }
    });

});
</script>

@stop