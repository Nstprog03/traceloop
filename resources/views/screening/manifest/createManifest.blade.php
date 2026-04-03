@extends('layouts.app')
@section('title')
    {{ __('messages.screening.create_manifest') }}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="col-12">
            @include('layouts.errors')
            @include('flash::message')
            <div class="alert alert-danger d-none showerror"></div>
        </div>
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>Scan Samples</h1>
        </div>
        <div class="card mb-5">
            <div class="card-body">
                {{ Form::open(['files' => false]) }}
                @csrf
                    @include('screening.manifest.scanSampleFields')
                {{ Form::close() }}
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>Manifest Details</h1>
        </div>
        <div class="card mb-5">
            <div class="card-body">
                @include('screening.manifest.barcodeScannedDetails')
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>Create Manifest</h1>
            <img class="img-fluid" alt="img-fluid" height="300" width="300" src="{{ asset('assets/image/consecutive_scanning_mode.png') }}"/>
            <a href="{{route('screening.manifestList')}}" type="button" class="btn btn-primary">
                <!-- {{__('messages.manifest.view_manifest')}} -->
                View Manifests
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="mt-10">
                    {{ Form::open(['route' => 'screening.storeManifest', 'files' => false]) }}
                    @csrf
                        @include('screening.manifest.manifestFields')
                    {{ Form::close() }}
                </div>
                <div class="row mt-5 d-none">
                    <div class="col-md-6">
                        <div class="mb-5">Scan UCN number list: </div>
                        <span id="scanUcnNumberDiv" class="mb-5"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css-style')

<style>
    .input-group-text.disabled {
        pointer-events: none;
        opacity: 0.5;
    }

</style>

@endpush

@push('js-scripts')
    <script>
        $(document).ready(function(){
            $('#barcodeInput').focus();

            $.ajax({
                type: 'GET',
                dataType: 'json',
                cache: false,
                url: route('screening.openManifest'),
                success: function (response) {
                    if(response && response.success) {
                        if(response.data) {
                            $('#total_donors_count').val(response?.data?.manifest?.total_donors_count);
                            $('#status').val(response?.data?.manifest?.status);
                            $('#manifest_details').val(JSON.stringify(response?.data?.manifest?.manifest_details));
                            $('#destination').val(response?.data?.manifest?.destination);
                            $('#destination').trigger('change');
                            $('#manifest').val(response?.data?.manifest?.manifest_number);
                            if ($('#manifest').val() !== '') {
                                $('.input-group-text').addClass('disabled');
                            } else {
                                $('.input-group-text').removeClass('disabled');
                            }
                            $('#target_ship_date').val(response?.data?.manifest?.target_shipped_date);
                            $('#bill_of_lading').val(response?.data?.manifest?.bill_of_lading);
                            if(response?.data?.dataArray) {
                                response?.data?.dataArray.forEach(function(element) {
                                    var color = (element?.remaining == 0) ? 'green' : 'red';
                                    $data = "<tr style='color:" + color + ";'><th scope='row'>" + element?.donorName + "</th><td>" + element?.code + "</td><td>" + element?.totalSuccessCount + "</td><td>" + element?.remaining + "</td>";

                                    // Add the remove form HTML to the variable
                                    $data += "<td><button class='remove-button btn btn-danger btn-sm' data-ucn='" + element?.code + "'>Remove</button></td>"

                                    // Close the table row
                                    $data += "</tr>";

                                    $("#countDetails").append($data);
                                });
                            } else {
                                $("#countDetails").html('');
                            }
                        }
                    }
                },
                error: function(){},
            })
        });

        let barcodeInput = document.getElementById('barcodeInput');
        barcodeInput.addEventListener('keydown', function(event) {

            $('#barcodeInput').focus();

            if (event.target.tagName !== "INPUT") {
                var input = document.querySelector("#barcodeInput");
                input.focus();
            }

            const code = event.code || event.which || event.keyCode;
            const key = event.key || String.fromCharCode(code);

            // Check if the key event corresponds to a barcode scanner input
            // For example, you can check if the key event is 'Enter' or 'Tab'
            if (key === 'Enter' || key === 'Tab') {

                let barcodeCode = event.target.value;

                if(barcodeCode && barcodeCode != 'undefined') {
                    getSampleType(barcodeCode);
                    processScannedBarcode(barcodeCode); // Process the scanned barcode code
                }
            }
        });

        function getSampleType(barcodeCode) {
            $.ajax({
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                dataType: 'json',
                cache: false,
                beforeSend: function(){
                    loaderShow()
                },
                url: route('screening.get-sample-type'),
                data: {
                    ucn: barcodeCode,
                },
                success: function (response) {
                    if(response && response.success) {
                        if(response.data) {
                            loaderShow(1);
                            updateSampleTypeDropdown(response.data);
                        } else {
                            $('#sample_type').empty();
                        }
                    } else {
                        $('#sample_type').empty();
                    }
                },
                error: function(){},
            })
        }

        function updateSampleTypeDropdown(options) {
            var selectDropdown = $('#sample_type');
            selectDropdown.empty();
            selectDropdown.append('<option value="">Select Sample Type</option>');
            options.forEach(function(option) {
                selectDropdown.append('<option value="' + option + '">' + option + '</option>');
            });
        }

        function processScannedBarcode(barcodeCode) {
            // Display the scanned barcode code in the div
            let div = document.getElementById('scanUcnNumberDiv');
            div.innerHTML += barcodeCode + ',<br>';

            // Perform the sample status update completed after scanning each code using the AJAX call
            // getScannedRemainCount(barcodeCode);
        }

        listenClick('#btn_add_sample', function () {
            let UCN = $('#barcodeInput').val();
            let sampleType = $('#sample_type').val();

            getScannedRemainCount(UCN, sampleType);
        });

        function getScannedRemainCount(barcodeCode, sampleType) {
            $.ajax({
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                dataType: 'json',
                cache: false,
                beforeSend: function(){
                    loaderShow()
                },
                url: route('screening.sampleStatusUpdate'),
                data: {
                    scanCode: barcodeCode,
                    sampleType: sampleType
                },
                success: function (response) {
                    $("#countDetails").text('');
                    if(response && response.success) {
                        loaderShow(1);
                        if(response.data) {
                            $('#total_donors_count').val(response.data.length);

                            var flag = false;
                            var manifestDetailsData = [];

                            response.data.forEach(function(element) {
                                var color = (element.remaining == 0) ? 'green' : 'red';
                                if(element.remaining != 0){
                                    flag = true;
                                }
                                if(element.remaining == 0) {
                                    var msg = 'The barcode is scanned for this donor: ' + element.donorName;
                                    displaySuccessMessage(msg);
                                }

                                $data = "<tr style='color:" + color + ";'><th scope='row'>" + element.donorName + "</th><td>" + element.code + "</td><td>" + element.totalSuccessCount + "</td><td>" + element.remaining + "</td>";

                                // Add the remove form HTML to the variable
                                $data += "<td><button class='remove-button btn btn-danger btn-sm' data-ucn='" + element?.code + "'>Remove</button></td>"

                                // Close the table row
                                $data += "</tr>";

                                $("#countDetails").append($data);
                                $('#barcodeInput').val('');
                                $('#sample_type').val('');
                                $('#barcodeInput').focus();

                                manifestDetailsData.push({
                                    ucn: element.code,
                                    donor_name: element.donorName,
                                    visitId: element.visitId,
                                    scanned_count: element.totalSuccessCount,
                                    remain_count: element.remaining
                                });
                            });

                            var status = (flag == true) ? '1' : '2';
                            $('#status').val(status);

                            $('#manifest_details').val(JSON.stringify(manifestDetailsData));

                        } else {
                            $("#countDetails").html('No Data Available');
                        }
                    } else {
                        loaderShow(1);
                        if(response.message){
                            $('.showerror').removeClass('d-none');
                            $('.showerror').html(response.message);
                        }
                        else{
                            $("#countDetails").html('No Data Available');
                        }
                    }
                },
                error: function(){},
            })
        }

        listenClick('.remove-button', function (event) {
            let ucn = $(this).data('ucn');

            $.ajax({
                type: 'POST',
                dataType: 'json',
                cache: false,
                url: route('screening.remove-manifest-detail'),
                data: { ucn: ucn, _token: '{{ csrf_token() }}' },
                success: function (response) {
                    $("#countDetails").text('');
                    if(response && response.success) {
                        displaySuccessMessage(response.message);

                        if(response.data && response.data.dataArray) {

                            var flag = false;
                            var manifestDetailsData = [];

                            $('#total_donors_count').val(response.data.dataArray.length);

                            response.data.dataArray.forEach(function(element) {

                                var color = (element.remaining == 0) ? 'green' : 'red';
                                if(element.remaining != 0){
                                    flag = true;
                                }
                                if(element.remaining == 0) {
                                    var msg = 'The barcode is scanned for this donor: ' + element.donorName;
                                    displaySuccessMessage(msg);
                                }

                                $data = "<tr style='color:" + color + ";'><th scope='row'>" + element.donorName + "</th><td>" + element.code + "</td><td>" + element.totalSuccessCount + "</td><td>" + element.remaining + "</td>";

                                $data += "<td><button class='remove-button btn btn-danger btn-sm' data-ucn='" + element?.code + "'>Remove</button></td>"

                                $data += "</tr>";

                                $("#countDetails").append($data);
                                $('#barcodeInput').val('');
                                $('#sample_type').val('');
                                $('#barcodeInput').focus();

                                manifestDetailsData.push({
                                    ucn: element.code,
                                    donor_name: element.donorName,
                                    visitId: element.visitId,
                                    scanned_count: element.totalSuccessCount,
                                    remain_count: element.remaining
                                });
                            });

                            var status = (flag == true) ? '1' : '2';
                            $('#status').val(status);

                            $('#manifest_details').val(JSON.stringify(manifestDetailsData));
                        }
                    }
                },
                error: function(error){
                    console.error("error===>", error);
                },
            })
        })
    </script>
@endpush

