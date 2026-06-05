@extends('vendor.templates.layout')
@section('head')
    <style>
        #map {
            height: 400px;
            width: 100%;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .pac-container {
            z-index: 9999 !important;
        }
    </style>
@endsection
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header border-0 d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">{{ $page_heading }}</h5>
            </div>
            <div class="card-body">
                <form id="branchForm" action="{{ route('vendor.vendors.branches.store') }}" method="POST" autocomplete="off">
                    @csrf
                    <input type="hidden" name="id" value="{{ $id }}">
                    <input type="hidden" name="vendor_detail_id" value="{{ $vendor_detail_id }}">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Branch Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ $branch->name ?? '' }}" placeholder="Enter branch name" required>
                            <div class="error" id="name_error"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status2" name="status">
                                <option value="1" {{ (!isset($branch) || $branch->status == 1) ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ (isset($branch) && $branch->status == 0) ? 'selected' : '' }}>Inactive</option>
                            </select>
                            <div class="error" id="status_error"></div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="address" class="form-label">Location Address <span class="text-danger">*</span></label>
                            <div class="search-box">
                                <input type="text" class="form-control" id="address" name="address" value="{{ $branch->address ?? '' }}" placeholder="Search location or enter address" required>
                                <i class="ri-map-pin-line search-icon"></i>
                            </div>
                            <div class="error" id="address_error"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="latitude" class="form-label">Latitude <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="latitude" name="latitude" value="{{ $branch->latitude ?? '' }}" readonly required>
                            <div class="error" id="latitude_error"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="longitude" class="form-label">Longitude <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="longitude" name="longitude" value="{{ $branch->longitude ?? '' }}" readonly required>
                            <div class="error" id="longitude_error"></div>
                        </div>

                        <div class="col-md-12 mb-4">
                            <div id="map"></div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mb-2">
                        <button type="button" class="btn btn-dark w-sm" onclick="history.back()">Back</button>
                        <button type="submit" class="btn btn-primary w-sm" id="saveButton">Save Branch</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@stop

@section('script')
<script>
    let branchMap, branchMarker, branchAutocomplete;
    // Default to Dubai if no coordinates
    const defaultLat = {{ (isset($branch) && $branch->latitude) ? $branch->latitude : 25.2048 }};
    const defaultLng = {{ (isset($branch) && $branch->longitude) ? $branch->longitude : 55.2708 }};

    function initMap() {
        const myLatlng = { lat: parseFloat(defaultLat), lng: parseFloat(defaultLng) };
        
        branchMap = new google.maps.Map(document.getElementById("map"), {
            zoom: 13,
            center: myLatlng,
            mapTypeControl: false,
            streetViewControl: false,
            fullscreenControl: false
        });

        branchMarker = new google.maps.Marker({
            position: myLatlng,
            map: branchMap,
            draggable: true,
            title: "Drag to select location",
            animation: google.maps.Animation.DROP
        });

        // Initialize lat/lng for new records
        if (!$('input[name="id"]').val() || !$('input[name="latitude"]').val()) {
             updateLatLng(defaultLat, defaultLng);
        }

        // Marker drag event
        google.maps.event.addListener(branchMarker, 'dragend', function() {
            const pos = branchMarker.getPosition();
            updateLatLng(pos.lat(), pos.lng());
            geocodePosition(pos);
        });

        // Click on map to move marker
        google.maps.event.addListener(branchMap, 'click', function(event) {
            branchMarker.setPosition(event.latLng);
            updateLatLng(event.latLng.lat(), event.latLng.lng());
            geocodePosition(event.latLng);
        });

        // Autocomplete
        const input = document.getElementById("address");
        branchAutocomplete = new google.maps.places.Autocomplete(input);
        branchAutocomplete.bindTo("bounds", branchMap);

        branchAutocomplete.addListener("place_changed", () => {
            const place = branchAutocomplete.getPlace();
            if (!place.geometry || !place.geometry.location) {
                // User entered the name of a Place that was not suggested and
                // pressed the Enter key, or the Place Details request failed.
                return;
            }

            if (place.geometry.viewport) {
                branchMap.fitBounds(place.geometry.viewport);
            } else {
                branchMap.setCenter(place.geometry.location);
                branchMap.setZoom(17);
            }

            branchMarker.setPosition(place.geometry.location);
            updateLatLng(place.geometry.location.lat(), place.geometry.location.lng());

            // Update name if it's empty
            if(!$('#name').val()) {
                $('#name').val(place.name);
            }
        });
    }

    function updateLatLng(lat, lng) {
        $('#latitude').val(lat.toFixed(8));
        $('#longitude').val(lng.toFixed(8));
    }

    function geocodePosition(pos) {
        const geocoder = new google.maps.Geocoder();
        geocoder.geocode({
            latLng: pos
        }, function(responses) {
            if (responses && responses.length > 0) {
                $('#address').val(responses[0].formatted_address);
            }
        });
    }

    // Initialize map when page is ready
    $(document).ready(function() {
        if (typeof google !== 'undefined' && typeof google.maps !== 'undefined') {
            initMap();
        } else {
            console.error("Google Maps API not loaded!");
            // Retry after a short delay if needed, or check if script is loading
            let retryCount = 0;
            const retryInterval = setInterval(() => {
                retryCount++;
                if (typeof google !== 'undefined' && typeof google.maps !== 'undefined') {
                    initMap();
                    clearInterval(retryInterval);
                }
                if (retryCount > 10) clearInterval(retryInterval);
            }, 500);
        }

        // Form Submission
        $('#branchForm').on('submit', function (e) {
            e.preventDefault();
            $('.error').html('');
            const saveBtn = $('#saveButton');
            const originalText = saveBtn.html();
            
            saveBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...');

            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: $(this).serialize(),
                success: function (response) {
                    if (response.status == 'success') {
                        toastr.success(response.message);
                        setTimeout(function() {
                          //  window.location.href = "{{ route('vendor.vendors.branches', $vendor_detail_id) }}";
                        }, 1000);
                    }
                },
                error: function (response) {
                    saveBtn.prop('disabled', false).html(originalText);
                    if (response.status === 422) {
                        let errors = response.responseJSON.errors;
                        $.each(errors, function (key, value) {
                            $('#' + key + '_error').html(value[0]);
                        });
                    } else {
                        toastr.error(response.responseJSON.message || 'Something went wrong.');
                    }
                }
            });
        });
    });
</script>
@stop
