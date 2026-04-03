@extends('layouts.app')
@section('title')
    Shipments
@endsection

@push('css-style')
<style>
    table,
    td,
    th {
        border: 1px solid gainsboro;
        padding: 2px 7px;
    }

    table {
        width: 100%;
        border-collapse: collapse;

    }

    .tabs-container {
        padding-left: 20px;
        border-radius: 5px;
        width: 100%;
        float: left;
        margin-bottom: 10px;
    }

    .tab {
        cursor: pointer;
        padding: 10px 15px;
        background-color: #fff;
        margin-right: 0px;
        border-right: 1px solid gainsboro;
        width: auto;
        float: left;
        border-bottom: 1px solid gainsboro;
    }

    .tab.active {
        background-color: #515acc;
        color: #fff;
        border-top-left-radius: 0.313rem;
        /* border-top-right-radius: 0.313rem; */
        width: auto;
        float: left;
    }

    .tabs-container .tab:last-child {
        border-top-right-radius: 0.313rem;
    }

    .tab-content {
        display: none;
        padding: 0px 20px;

        border-top: none;
        border-radius: 0 0 5px 5px;
    }

    .d-flex.flex-column-fluid {
        display: unset !important;
    }

    .tab-content.active {
        display: block;
    }

    .stepper-wrapper {
        margin-top: auto;
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
    }
    .stepper-item {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        flex: 1;

        @media (max-width: 768px) {
            font-size: 12px;
        }
    }

    .stepper-item::before {
        position: absolute;
        content: "";
        border-bottom: 2px solid #ccc;
        width: 100%;
        top: 20px;
        left: -50%;
        z-index: 2;
    }

    .stepper-item::after {
        position: absolute;
        content: "";
        border-bottom: 2px solid #ccc;
        width: 100%;
        top: 20px;
        left: 50%;
        z-index: 2;
    }

    .stepper-item .step-counter {
        position: relative;
        z-index: 5;
        display: flex;
        justify-content: center;
        align-items: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #ccc;
        margin-bottom: 6px;
    }

    .stepper-item.active {
        font-weight: bold;
    }

    .stepper-item.completed .step-counter {
        background-color: #4bb543;
    }

    .stepper-item.completed::after {
        position: absolute;
        content: "";
        border-bottom: 2px solid #4bb543;
        width: 100%;
        top: 20px;
        left: 50%;
        z-index: 3;
    }

    .stepper-item:first-child::before {
        content: none;
    }
    .stepper-item:last-child::after {
        content: none;
    }

    .btn.btn-secondary{display:none;}

    #shipment_case_check label {
        display: flex; 
        align-items: center; 
        color: #9e9e9e;
        position: relative;
    }

    #shipment_case_check input[type="checkbox"] {
        width: 0;
        height: 0;
        opacity: 0;
    }

    #shipment_case_check label > span {
        width: 20px;
        height: 20px;
        display: flex;
        justify-content: center;
        border: 2px solid #9e9e9e;
        margin-right: 15px;
        border-radius: 3px;
        transition: all .3s;
    }

    #shipment_case_check input[type="checkbox"]:checked + label > span {
        border: 10px solid #F1C40F;
        animation: bounce 250ms;
    }

    #shipment_case_check input[type="checkbox"]:checked + label > span::before {
        content: '';
        position: absolute;
        top: 11px;
        left: 6.65px;
        border-right: 3px solid transparent;
        border-bottom: 3px solid transparent;
        transform: rotate(45deg);
        transform-origin: 0% 100%;
        animation: checked-box 125ms 250ms forwards;
    }

    @keyframes checked-box {
        0% {
            width: 0;
            height: 0;
            border-color: #212121;
            transform: translate(0,0) rotate(45deg);
        }
        33% {
            width: 4px;
            height: 0;
            border-color: #212121;
            transform: translate(0,0) rotate(45deg);
        }
        100% {
            width: 4px;
            height: 8px;
            border-color: #212121;
            transform: translate(0,-8px) rotate(45deg);
        }
    }

    @keyframes bounce {
        0% {
            transform: scale(1);
        }
        33% {
            transform: scale(.7);
        }
        100% {
            transform: scale(1);
        }
    }
</style>
@endpush

@section('content')
<?php $packed_case_ids = !empty($getLog[0]->packed_case_ids) ? explode(',', $getLog[0]->packed_case_ids) : []; ?>
    <div class="container">
        <div class="stepper-wrapper">
            <div class="stepper-item completed">
                <div class="step-counter">1</div>
                <div class="step-name">Shipment created</div>
            </div>
            <?php $string = ''; ?>
            @foreach($fetchPackedCases as $cases)
                @if(in_array($cases->id, $packed_case_ids))
                    <?php
                        $string .= isset($shipmentCheckLog[$cases->id]) ? '(<strong>Shipment was checked on '.$cases->created_at->format('m/d/Y H:i').' by '.'</strong>)' : '';
                    ?>
                @endif
            @endforeach
            <div class="stepper-item {{(empty($string)) ? 'active' : ''}} {{(!empty($string)) ? 'completed' : ''}}">
                <div class="step-counter">2</div>
                <div class="step-name">Daily Checks</div>
            </div>

            <?php $shipmentCheckLogFinalShow = ''; ?>
            @foreach($fetchPackedCases as $cases)
                @if(in_array($cases->id, $packed_case_ids) && isset($shipmentCheckLog[$cases->id]))
                    <?php $shipmentCheckLogFinalShow = isset($shipmentCheckLogFinal[$cases->id]) ? 'disabled' : ''; ?>
                    @break
                @endif
            @endforeach

            <div class="stepper-item {{(!empty($string) && empty($shipmentCheckLogFinalShow)) ? 'active' : ''}} {{!empty($shipmentCheckLogFinalShow) ? 'completed' : ''}}">
                <div class="step-counter">3</div>
                <div class="step-name">Final Case Check</div>
            </div>
            <div class="stepper-item {{(!empty($string) && !empty($shipmentCheckLogFinalShow) && $getLog[0]->is_shipment_release_done == 0) ? 'active' : ''}} {{(!empty($shipmentCheckLogFinalShow) && !empty($string) && ($getLog[0]->is_shipment_release_done == 2 || $getLog[0]->is_shipment_release_done == 1)) ? 'completed' : ''}}">
                <div class="step-counter">4</div>
                <div class="step-name">Final Release</div>
            </div>
            <div class="stepper-item {{(!empty($string) && !empty($shipmentCheckLogFinalShow) && $getLog[0]->is_shipment_release_done == 1) ? 'active' : ''}} {{(!empty($shipmentCheckLogFinalShow) && !empty($string) && $getLog[0]->is_shipment_release_done == 2) ? 'completed' : ''}}">
                <div class="step-counter">5</div>
                <div class="step-name">QA approved</div>
            </div>
            <div class="stepper-item {{(!empty($string) && !empty($shipmentCheckLogFinalShow) && $getLog[0]->is_shipment_release_done == 1) ? 'active' : ''}} {{(!empty($shipmentCheckLogFinalShow) && !empty($string) && $getLog[0]->is_shipment_release_done == 2) ? 'completed' : ''}}">
                <div class="step-counter">6</div>
                <div class="step-name">Shipped</div>
            </div>
        </div>
        <div class="row mb-5 justify-content-around align-items-end">
            <div class="col mb-3">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-target="#addCase">Add or remove cases</button>
            </div>
            <div class="col mb-3">
                <button type="button" class="btn btn-primary" data-target="#shipment_case_check">Shipment Case Check</button>
            </div>
            <div class="col mb-3">
                <button type="button" class="btn btn-primary" data-target="#final_case_check">Final Case Check</button>
            </div>
            <div class="col mb-3" @if($getLog[0]->is_shipment_release_done == 2) data-bs-toggle="tooltip" title="This shipment is already approved" @endif @if($getLog[0]->is_shipment_release_done == 1) data-bs-toggle="tooltip" title="Please wait until QA approves this shipment" @endif>
                <button type="button" class="btn btn-primary" {{($getLog[0]->is_shipment_release_done == 1 || $getLog[0]->is_shipment_release_done == 2) ? 'disabled' : ''}} @if(!empty($shipmentCheckLogFinalShow)) ? onclick="shipmentStepDone()" @endif>Shipment Final Release</button>
            </div>
            <div class="col mb-3">
                <button type="button" class="btn btn-primary">Shipping Document</button>
            </div>
            <!-- <div class="col mb-3">
                <button type="button" class="btn btn-primary" data-target="#cases_list">Case List</button>
            </div> -->
            <div class="col mb-3">
                <a href="{{url('admin/shipments/packing_list/'.$getLog[0]->id)}}" class="btn btn-primary">Packing List</a>
            </div>
        </div>
    </div>
    @if((Auth::user()->type == 8 || Auth::user()->type == 11) && $getLog[0]->is_shipment_release_done == 1)
        <a class="ms-4 mb-4 btn btn-success text-white" href="{{url('admin/shipments/approve_shipment/'.$getLog[0]->id)}}">Approve this shipment</a>
    @endif
    <table>
        <thead>
        <tr>
            <th colspan="2">
                <h2 style="margin-top: 10px">Shipment Info</h2>
            </th>
        </tr>
        </thead>
        @foreach($getLog as $logs)
            <tbody>
                <tr>
                    <td style="width: 25%">Shipment type</td>
                    <td style="width: 25%">{{ $logs->shipment_type}}</td>
                </tr>
                <tr>
                    <td style="width: 25%">Target Ship Date</td>
                    <td style="width: 25%">{{ date('m/d/Y', strtotime($logs->tagret_ship_date))}}</td>
                </tr>
                <tr>
                    <td style="width: 25%">Carrier</td>
                    <td style="width: 25%">{{ $logs->carrier}}</td>
                </tr>
                <tr>
                    <td style="width: 25%">Destination</td>
                    <td style="width: 25%">{{ $logs->destination}}</td>
                </tr>
                <tr>
                    <td style="width: 25%">Bol Number</td>
                    <td style="width: 25%">{{ $logs->bol_number}}</td>
                </tr>
                <tr>
                    <td style="width: 25%">Creation Date</td>
                    <td style="width: 25%">{{ date('m/d/Y H:i:s', strtotime($logs->created_at)) }}</td>
                </tr>
                <tr>
                    <th colspan="2">
                        <h2 style="margin-top: 10px">Packed cases</h2>
                    </th>
                </tr>
                <?php $finalCases = []; ?>
                @foreach($fetchPackedCases as $cases)
                    @if(in_array($cases->id, $packed_case_ids))
                            <?php $finalCases[] = $cases->ucn; ?>
                    @endif
                @endforeach
                <tr>
                    <td style="width: 25%">{{implode(', ', $finalCases)}} <br>total cases({{count($finalCases)}})</td>
                </tr>

                <tr>
                    <th colspan="2">
                        <h2 style="margin-top: 10px">Activity Logs</h2>
                    </th>
                </tr>
                @foreach($allShipmentActivities as $activities)
                    <?php $record = \App\Models\User::where('id', $activities->user_id)->first(); ?>
                <tr>
                    <td>
                        {{$activities->text}} by {{$record->first_name.' '.$record->last_name}} on ({{$activities->created_at->format('m/d/Y H:i:s');}})
                    </td>
                </tr>
                @endforeach
            </tbody>
        @endforeach
    </table>
    <div class="modal fade" id="addCase" tabindex="-1" aria-labelledby="addCaseLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{route('shipments/list/shipment_save')}}" method="post">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Add case</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <select class="form-select" id="select_case" name="packed_case_ids[]" data-control="select2" multiple data-placeholder="Select cases" data-select2-id="packedcase">
                            <?php $packed_case_ids = explode(',',$logs->packed_case_ids) ?>
                            @foreach($fetchPackedCases as $cases)
                                <?php $selected = ''; ?>
                                @if(in_array($cases->id, $packed_case_ids))
                                        <?php $selected = 'selected'; ?>
                                @endif
                                <option value="{{$cases->id}}" {{$selected}}>{{$cases->ucn}}</option>
                            @endforeach
                        </select>
                        <input type="hidden" name="case_id" value="{{$logs->id}}">
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="shipment_case_check" tabindex="-1" aria-labelledby="addCaseLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Check cases</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="row">
                        @foreach($fetchPackedCases as $cases)
                            @if(in_array($cases->id, $packed_case_ids))
                            <?php $checkedbox = ''; ?>
                                <?php $ucn_json = json_decode($cases->ucn_json, true); ?>
                                @if(!empty($ucn_json))
                                <div class="col-12">
                                    <?php
                                        $string = '';
                                        if(isset($shipmentCheckLog[$cases->id])){
                                            $user = \App\Models\User::where('id', $shipmentCheckLog[$cases->id])->first();

                                            $checkedbox = 'checked';

                                            $created_at = '';

                                            $created_at = Carbon\Carbon::parse($shipmentCheckLog[$cases->id]['created_at']);

                                            $string = isset($shipmentCheckLog[$cases->id]) ? '(<strong>Shipment was checked on '.$created_at->format('m/d/Y H:i').' by '.$user->first_name.' '.$user->last_name.'</strong>)' : '';
                                        }
                                    ?>
                                    <input type="checkbox" onchange="$('#check_cases').click()" class="cases_daily_check" id="dailycasebox{{$cases->id}}" name="cases[]" value="{{$cases->id}}" {{ $checkedbox }}>
                                    <label for="dailycasebox{{$cases->id}}">
                                        <span></span> {{$cases->ucn}} {!! $string !!}
                                    </label>
                                    
                                    <div class="ucn_list mt-5 mb-5" style="display:{{(!empty($checkedbox)) ? '' : 'none'}}" id="dailycase{{$cases->id}}">
                                        <div class="row">
                                            <div class="col-md-5 mb-4">
                                                {{ Form::text('Loosing units ucn', '',['class' => 'form-control ucn_daily_check', 'data-case-id' => $cases->id, 'data-id' => 'case'.$cases->id]) }}
                                            </div>
                                            <div class="col-md-3 mb-4">
                                                {{ Form::button(__('Scan ucn'),['class' => 'btn btn-primary me-2 scan_ucn', 'id' => 'scan_ucn'.$cases->id]) }}
                                            </div>
                                            <div class="col-md-3 mb-4">
                                                <a href="{{url('admin/shipments/get_pdf_case/'.$cases->id)}}" class="btn btn-info text-white">Generate pdf</a>
                                            </div>
                                        </div>
                                        
                                        <div class="row justify-content-start" id="case{{$cases->id}}">
                                            @foreach($ucn_json as $ucns)
                                                @if(!empty($ucns))
                                                    <div class="col-md-3 text-center mb-3"><button id="{{$ucns}}" class="btn btn-default border" {{(isset($checkedUcn[$ucns])) ? 'disabled' : ''}}>{{$ucns}}</button></div>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                @endif
                            @endif
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="button" id="check_cases" value="Check case" class="btn btn-success d-none">
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="final_case_check" tabindex="-1" aria-labelledby="final_case_checkLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Final case check</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="row">
                        <div class="col">
                            <input type="text" name="fina_check" id="final_check" class="form-control" placeholder="Enter case ucn">
                        </div>
                        <div class="col">
                            <button type="button" id="final_check_btn" class="btn btn-primary">Final shipment check</button>
                        </div>
                    </div>
                    <div class="row mt-5">
                        @foreach($fetchPackedCases as $cases)
                            @if(in_array($cases->id, $packed_case_ids) && isset($shipmentCheckLog[$cases->id]))
                                <div class="col">
                                    <button class="btn btn-default border" type="button" id="cases{{$cases->ucn}}" class="mb-0" {{isset($shipmentCheckLogFinal[$cases->id]) ? 'disabled' : ''}}>{{$cases->ucn}}</button>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="cases_list" tabindex="-1" aria-labelledby="cases_listLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Cases list</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="row">
                        @foreach($fetchPackedCases as $cases)
                            @if(in_array($cases->id, $packed_case_ids) && isset($shipmentCheckLog[$cases->id]))
                                <div class="col">
                                    {!! DNS1D::getBarcodeSVG($cases->ucn, 'C128',1.43,100) !!}
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('js-scripts')
    <script>
        $('.btn').click(function(){
            var toggle = $(this).data('target');
            $(toggle).modal('show');
        });

        $('#check_cases').click(function(){

            var cases = $('input[name="cases[]"]');

            var checkedValues = [];
            $.each(cases, function(index, value){
                if($(value).is(':checked')){
                    checkedValues.push($(value).val());
                }
            });

            $.ajax({
                url : "{{url('admin/shipments/list/case_check')}}",
                type : 'POST',
                data : {'_token' : '{{csrf_token()}}', case_id : checkedValues, shipment_id : '{{$logs->id}}'},
                success : function(){
                    //location.reload();
                }
            });
        });

        $('#final_check_btn').click(function(){
            var final_check = $('#final_check').val();

            $.ajax({
                url : "{{url('admin/shipments/list/final_case_check')}}",
                type : 'POST',
                data : {'_token' : '{{csrf_token()}}', case_name : final_check, shipment_id : '{{$logs->id}}'},
                beforeSend : function(){
                    loaderShow();
                },
                success : function(response){
                    //location.reload();
                    if(response.type === 'error'){
                        alert(response.message);
                    }
                    else{
                        final_check = final_check.replace(" ", "_");
                        $('#final_case_check').find('#cases'+final_check).prop('disabled', true);
                        $('#final_check').val('');
                        //location.reload();
                    }
                    loaderShow(1);
                },
                error : function(){
                    loaderShow(1);
                }
            });
        });

        var currentStep = 1;
        var updateProgressBar;

        function displayStep(stepNumber) {
        if (stepNumber >= 1 && stepNumber <= 3) {
            $(".step-" + currentStep).hide();
            $(".step-" + stepNumber).show();
            currentStep = stepNumber;
            updateProgressBar();
        }
        }

        $(document).ready(function() {
            $('#multi-step-form').find('.step').slice(1).hide();
        
            $(".next-step").click(function() {
            if (currentStep < 3) {
                $(".step-" + currentStep).addClass("animate__animated animate__fadeOutLeft");
                currentStep++;
                setTimeout(function() {
                $(".step").removeClass("animate__animated animate__fadeOutLeft").hide();
                $(".step-" + currentStep).show().addClass("animate__animated animate__fadeInRight");
                updateProgressBar();
                }, 500);
            }
            });

            $(".prev-step").click(function() {
            if (currentStep > 1) {
                $(".step-" + currentStep).addClass("animate__animated animate__fadeOutRight");
                currentStep--;
                setTimeout(function() {
                $(".step").removeClass("animate__animated animate__fadeOutRight").hide();
                $(".step-" + currentStep).show().addClass("animate__animated animate__fadeInLeft");
                updateProgressBar();
                }, 500);
            }
            });

            updateProgressBar = function() {
            var progressPercentage = ((currentStep - 1) / 2) * 100;
            $(".progress-bar").css("width", progressPercentage + "%");
            }
        });

        function shipmentStepDone(){
            $.ajax({
                url : "{{route('shipment.shipmentStepDone')}}",
                type : 'POST',
                data : {shipment_id : '{{$getLog[0]->id}}'},
                success : function(response){
                    location.reload();
                }
            });
        }

        $('.cases_daily_check').click(function(){
            var case_list = $(this).val();
            if($(this).is(':checked')){
                $('#dailycase'+case_list).show();
            }
            else{
                $('#dailycase'+case_list).hide();
            }
        });

        // Debounce function to delay the execution of a function
        function debounce(func, wait) {
            let timeout;
            return function() {
                const context = this, args = arguments;
                clearTimeout(timeout);
                timeout = setTimeout(function() {
                    func.apply(context, args);
                }, wait);
            };
        }

        // Attach the debounced keyup event to elements with the class 'ucn_daily_check'
        $('.ucn_daily_check').keyup(debounce(function() {
            var value = $(this).val().trim();
            if (value !== '') {
                searchLosingUnit($(this));
            }
        }, 1500));

        // Function to perform the AJAX call
        function searchLosingUnit(data) {
            var ucn_val = data.val();
            var case_id = data.data('case-id');

            $.ajax({
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}", // Include CSRF token for security
                },
                dataType: 'json',
                cache: false,
                beforeSend: function() {
                    loaderShow(); // Show loader before sending the request
                },
                url: route('scan_ucn_daily'), // URL to send the request to
                data: {
                    ucn_val: ucn_val,
                    case_id: case_id,
                    shipment_id : '{{$getLog[0]->id}}'
                },
                success: function(response) {
                    if (response.statusCode === 200) {
                        $('#' + ucn_val).prop('disabled', true); // Disable the input if successful
                    } else {
                        alert(response.message);
                    }
                    loaderShow(1); // Hide loader
                    data.val(''); // Clear the input field
                },
                error: function() {
                    loaderShow(1); // Hide loader in case of error
                    data.val(''); // Clear the input field in case of error
                },
            });
        }
    </script>
@endpush