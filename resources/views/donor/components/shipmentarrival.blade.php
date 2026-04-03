<div class="container-fluid">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>Shipment Arrival</h1>
            <div class="d-flex justify-content-between">
                <a class="btn btn-outline-primary float-end" style="    margin-right: 15px;"
                    href="{{ route('donor.case_logs') }}">Shipment Log
                </a>
                <a class="btn btn-outline-primary float-end"
                   href="{{ route('donor.inventory.createcase') }}">Plasma Reception
               </a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-2 mb-1">
                        {{ Form::text('Loosing units ucn', '',['class' => 'form-control', 'id' => 'scan_case', 'placeholder' => 'Scan Case']) }}
                    </div>
                    <!-- <div class="col-md-2 mb-1">
                        <select class="form-control" id="case">
                            @foreach($allcase as $singlecase)
                                <option value="{{$singlecase['id']}}" data-type="{{$singlecase['type']}}">{{ucfirst($singlecase['ucn'])}}</option>
                            @endforeach
                        </select>
                    </div> -->
                    <div class="col-md-2 mb-1">
                        {{ Form::button(__('Scan Case'),['class' => 'btn btn-primary me-2 addcaseclass', 'id' => 'searchLoosing']) }}
                        <!-- {{ Form::button(__('Remove from case'),['class' => 'btn btn-danger me-2 removecaseclass', 'id' => 'removeFromCase', 'style' => 'display:none;']) }} -->
                    </div>
                    <!-- <div class="col-md-6 mb-1 text-end">
                        {{ Form::button(__('Create new case'),['class' => 'btn btn-primary me-2', 'id' => 'openModal']) }}
                        <a href="{{url('admin/barcodes/loosing_units')}}" class="btn btn-primary">See Barcodes Of Loose Units</a>
                    </div> -->
                </div>
                <div class="row">
                    <!-- <div class="col-md-4">
                        <div class="row my-5">
                            <div class="col-md-6 create-case-click focus" style="text-align:center !important">
                                <div class="focus-div">
                                    <h2>Add To Case</h2>
                                    <?php
                                    echo DNS1D::getBarcodeSVG(random_int(1000000000, 9999999999), 'C128',1.43,100);
                                    ?>
                                    @php
                                    $filledTextBoxes = array_rand(range(0, 11), 6);
                                    @endphp
                                </div>
                            </div>
                            <div class="col-md-6 remove-case-click" style="text-align:center !important">
                                <div class="focus-div">
                                    <h2>Remove From Case</h2>
                                    <?php
                                    echo DNS1D::getBarcodeSVG(random_int(1000000000, 9999999999), 'C128',1.43,100);
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="newcomponent">
                            @include('donor.components.cases')
                        </div>
                    </div> -->
                    <div class="col-md-8">
                        <div class="packed_case_table">

                        </div>
                    </div>
                </div>
                <!-- <div class="row">
                    <div class="col-md-12 mb-1">
                        {{ Form::button(__('Pack Case'),['class' => 'btn btn-primary me-2', 'id' => 'packCase']) }}
                    </div>
                </div> -->
                <!-- <hr /> -->

                <!-- <div class="row">
                    <div class="col-md-3">
                        <h2 class="text-center">Plasma Reception & Quality Testing</h2>
                        <?php
                            //echo DNS1D::getBarcodeSVG(random_int(1000000000, 9999999999), 'C128',1.43,100);
                        ?>
                        <div class="col-md-12">
                            <form method="post">
                                <div class="row">
                                    <div class="col-md-12 mb-6">
                                        {{ Form::label('barcodeInput', 'Barcode:', ['class' => 'form-label required']) }}
                                        <div class="input-group">
                                            <input type="text" name="UCN" id="pheblotomy" placeholder="Barcode Input" class="form-control barcodeInput" />
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col">
                                        {{ Form::button(__('Scan'),['class' => 'btn btn-primary me-2', 'id' => 'btn_scan_phablotomy']) }}
                                        <input type="text" name="scan_sample" id="scansampleforinventory" placeholder="Eg. XXV, XXN, XX" class="scan_sample form-control d-none">
                                    </div>
                                    <div class="col text-end scan_sample d-none">
                                        <button type="button" class="btn btn-warning pendingsamples">Scan Samples</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-12">
                        <table class="table table-striped border pheblotomy mt-5">
                            <thead>
                                <tr>
                                    <th>Barcode</th>
                                    <th>Remaining Time</th>
                                    <?php /* <th>Sample Type</th> */ ?>
                                </tr>
                            </thead>
                            <tbody>
                            @if($pheblotomy->isEmpty())
                                <tr>
                                    <td class="text-center" colspan="3">No pheblotomy found</td>
                                </tr>
                            @else
                                @foreach($pheblotomy as $units)
                                    @if(!empty($units->ucn))
                                        @php
                                            $now = \Carbon\Carbon::now();
                                            $unitTime = \Carbon\Carbon::parse($units->created_at);
                                            $diffInSeconds = $now->diffInSeconds($unitTime);
                                            $remainingSeconds = 3600 - $diffInSeconds; // Total seconds remaining to reach 60 minutes
                                        @endphp

                                        <tr id="pheb{{$units->id}}">
                                            <td class="{{ $units->ucn }}-ucn">{{ $units->ucn }}({{ substr($units->unitStatus, 0, 1) }})</td>
                                            <td>
                                                @if($remainingSeconds <= 0)
                                                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Click Here To Check Deviation" href="{{ route('editDeviations', $units->deviation_id) }}">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                @else
                                                    <span class="countdownPhlebotomy" data-id="{{$units->id}}" data-remaining-seconds="{{ $remainingSeconds }}">
                                                        {{ floor($remainingSeconds / 60) }}m {{ $remainingSeconds % 60 }}s remaining
                                                    </span>
                                                @endif
                                                <?php
                                                $arr = [
                                                    '1' => 'VMT',
                                                    '2' => 'NAT',
                                                    '5' => 'BACKUP',
                                                ];
                                                ?>
                                                @if(!empty($units->fetchCollection))
                                                    <?php
                                                    // Convert the collection to a regular array
                                                    $foundTypes = [];
                                                    foreach ($units->fetchCollection as $collection) {
                                                        $foundTypes[$collection->type] = (int)$collection->status; // Collect all types from fetchCollection
                                                    }

                                                    // Find the missing types and extract only the first character
                                                    $missingSamples = [];
                                                    foreach ($arr as $key => $sampleName) {
                                                        if (!isset($foundTypes[$key]) && empty($foundTypes[$key])) {
                                                            // $missingSamples[] = '<span class="badge bg-primary">'.substr($sampleName, 0, 1).'</span>'; // Get the first character
                                                        }
                                                    }

                                                    // Display the missing samples
                                                    if (!empty($missingSamples)) {
                                                        echo implode(' ', $missingSamples);
                                                    }
                                                    ?>
                                                @endif
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            @endif
                            </tbody>
                        </table>
                        </div>
                    </div>

                    <div class="col-md-3" style="text-align:left !important">
                        <h2 class="text-center mb-5">Coring Units</h2>
                        <?php
                            //echo DNS1D::getBarcodeSVG(random_int(1000000000, 9999999999), 'C128',1.43,100);
                        ?>

                        <table class="table table-striped border text-center">
                            <thead>
                                <tr>
                                    <th>B. Code</th>
                                    <th>Add.</th>
                                    <th>Rem.</th>
                                    <th></th>
                                    <?php /* <th>Sample Type</th> */ ?>
                                </tr>
                            </thead>
                            <tbody class="coring_append text-center">
                            @if($coringUnits->isEmpty())
                                <tr>
                                    <td class="text-center" colspan="3">No coring units found</td>
                                </tr>
                            @else
                                @foreach($coringUnits as $units)
                                    <tr>
                                        <td>{{ $units->ucn }}({{substr($units->unitStatus, 0, 1);}})</td>
                                        <td>{{ (!empty($units->created_coring)) ? date('m/d/Y H:i', strtotime($units->created_coring)) : '' }}</td>
                                        <?php
                                        // Define the specific timestamp
                                        $specifiedTime = new DateTime($units->loose_time_move);

                                        // Get the current time
                                        $now = new DateTime();

                                        $initialDifferenceInSeconds = $specifiedTime->getTimestamp() - $now->getTimestamp();

                                        // Calculate the difference between now and the specified time
                                        $interval = $specifiedTime->diff($now);
                                        ?>
                                        <td><?php
                                            if ($specifiedTime < $now) {
                                            // The specified time is in the past
                                            echo $interval->format('%hh %im, %ss');
                                            } else {
                                            // The specified time is in the future
                                            
                                            }
                                            ?>
                                                <span class="countdown-timer" data-id="{{ $units->id }}" data-remaining-seconds="{{ $initialDifferenceInSeconds }}">
                                                    Loading...
                                                </span>
                                            </td>
                                        <td><button type="button" class="btn btn-primary btn-sm rounded-circle" onclick="removeCoringUnit('{{ $units->ucn }}',this)" data-bs-toggle="tooltip" data-bs-placement="top" title="Move to waste unit"><i class="fa fa-trash bg-transparent"></i></button></td>
                                        <?php /* <td>{{ $units->sampleType }}</td> */ ?>
                                    </tr>
                                @endforeach
                            @endif
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-3" style="text-align:center !important">
                        <h2 class="mb-5">Loose Units</h2>
                        <?php
                            //echo DNS1D::getBarcodeSVG(random_int(1000000000, 9999999999), 'C128',1.43,100);
                        ?>
                        <div class="row mb-5">
                            <div class="col-md-9 text-start">
                                <input type="text" name="remove_from_loose" id="remove_from_loose" class="form-control" placeholder="Loose UCN">
                                <strong style='color:#bbb;'>scan here to mark losing unit to waste</strong>
                            </div>
                            <div class="col-md-3">
                                <button type="button" class="btn btn-primary remove_from_loose_btn" data-bs-toggle="tooltip" data-bs-placement="top" title="Move to waste unit"><i class="fa fa-trash bg-transparent"></i></button>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <table class="table table-striped border table-responsive">
                                <thead>
                                    <tr>
                                        <th>Barcode</th>
                                        <th>Coll. time</th>
                                        <th>Add. time</th>
                                        <?php /* <th>Sample Type</th> */ ?>
                                    </tr>
                                </thead>
                                <tbody>
                                @if($loosingUnits->isEmpty())
                                    <tr>
                                        <td class="text-center" colspan="3">No loosing units found</td>
                                    </tr>
                                @else
                                    @foreach($loosingUnits as $units)
                                            <tr id="loose{{ $units->ucn }}" {{empty($units->packed_case_id) ? '' : 'style=display:none'}}>
                                                <td>{{ $units->ucn }}({{substr($units->unitStatus, 0, 1);}})</td>
                                                <td>{{ (!empty($units->collection_time_loose)) ? date('m/d/Y H:i', strtotime($units->collection_time_loose)) : '' }}</td>
                                                <td>{{ (!empty($units->created_loose_unit)) ? date('m/d/Y H:i', strtotime($units->created_loose_unit)) : '' }}</td>
                                                <?php /* <td>{{ $units->sampleType }}</td> */ ?>
                                            </tr>
                                    @endforeach
                                @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="col-md-3" style="text-align:center !important">
                        <h2 class="mb-5">Waste units</h2>

                        <div class="col-md-12">
                            <table class="table table-striped border table-responsive">
                                <thead>
                                    <tr>
                                        <th>Barcode</th>
                                        <th>Reason</th>
                                    </tr>
                                </thead>
                                <tbody class="waste_units">
                                @if($wasteUnits->isEmpty())
                                    <tr>
                                        <td class="text-center" colspan="3">No waste units found</td>
                                    </tr>
                                @else
                                    @foreach($wasteUnits as $units)
                                            <tr id="waste{{ $units->ucn }}" {{empty($units->packed_case_id) ? '' : 'style=display:none'}}>
                                                <td>{{ $units->ucn }}({{substr($units->releaseStatus, 0, 1);}})</td>
                                                <td>{{$units->reason_waste}}</td>
                                            </tr>
                                    @endforeach
                                @endif
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{--<div class="col-md-12">
                        <form  method="post" action="{{ route('donor.inventory.storecase') }}">
                            <div class="row">
                                <div class="col-md-3 mb-6">
                                    {{ Form::label('barcodeInput', 'Barcode:', ['class' => 'form-label required']) }}
                                    <div class="input-group">
                                        <input type="text" name="UCN" id="barcodeInputLoosing" placeholder="Barcode Input" class="form-control barcodeInput" />
                                    </div>
                                </div>
                                <div class="col-md-3 mb-1">
                                    {{ Form::label('sample_type', __('messages.sample.type').':', ['class' => 'form-label required']) }}
                                    <select class="form-control mb-2" name="sample_type" id="sample_typeLoosing">
                                    </select>
                                </div>
                                <div class="mb-3">Note: After the scan the barcode, press the tab key for loads the sample types.</div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 mb-1">
                                    {{ Form::button(__('Loose Units'),['class' => 'btn btn-primary me-2', 'id' => 'btn_add_loose_units']) }}
                                </div>
                            </div>
                        </form>
                    </div>--}}
                </div> -->
            </div>
        </div>
    </div>
    <div class="modal fade" id="openCaseModal" tabindex="-1" aria-labelledby="openCaseModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{url('admin/create_case_post')}}" id="create_case_form" method="post">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Create case</h5>
                    </div>
                    <div class="modal-body">
                        <select class="form-select" id="case_type" name="type" required>
                            <option value="">Select type</option>
                            <option value="Applicant">Applicant</option>
                            <option value="Qualified">Qualified</option>
                            <option value="Waste">Waste</option>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal for Visual Inspection and Received Temperature -->
<div class="modal fade" id="scanCaseModal" tabindex="-1" aria-labelledby="scanCaseModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="scanCaseForm">
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Enter Case Details</h5>
        </div>
        <div class="modal-body">
          <input type="hidden" id="scan_ucn_hidden" name="ucn">

          <div class="mb-3">
            <label for="visual_inspection" class="form-label">Visual Inspection</label>
            <select class="form-control" name="visual_inspection" id="visual_inspection" required>
              <option value="">Select</option>
              <option value="Pass">Pass</option>
              <option value="Fail">Fail</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="received_temperature" class="form-label">Received Temperature (°C)</label>
            <input type="number" class="form-control" name="received_temperature" id="received_temperature" required step="0.1" min="-40" max="40">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Submit</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>


    <script>
        $('.create-case-click').click(function(){
        $('.addcaseclass').show();
        $(this).addClass('focus');
        $('.removecaseclass').hide();
        $('.remove-case-click').removeClass('focus');
    });

    $('.remove-case-click').click(function(){
        $('.addcaseclass').hide();
        $(this).addClass('focus');
        $('.removecaseclass').show();
        $('.create-case-click').removeClass('focus');
    });

    $('#case').change(function(){
        var case_id = $('#case').find(':selected').val();
        fetchCases(case_id);
    });

    $('#packCase').click(function(){
        var emptycheck = 'no';
        var pushcasearr = [];
        $.each($('.alltextsucn'), function(){
            if($(this).val() === ''){
                emptycheck = 'yes';
                pushcasearr.push('');
            }
            else{
                pushcasearr.push($(this).val());
            }
        });

        if(emptycheck === 'yes'){
            alert('you can not pack case until all boxes are fill up!');
            return false;
        }
        else{
            var case_id = $('#case').find(':selected').val();

            $.ajax({
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}",
                },
                dataType: 'json',
                cache: false,
                beforeSend: function(){
                    loaderShow()
                },
                url: route('pack_cases'),
                data: {
                    cases_loosing: pushcasearr,
                    case_id : case_id
                },
                success: function (response) {
                    if(response.statusCode === 200){
                        location.reload();
                    }
                    else{
                        alert(response.message);
                    }

                    loaderShow(1);
                    $('#loosing_unit').val('');
                },
                error: function(){loaderShow(1);$('#loosing_unit').val('');},
            });
        }
    });

    $('#create_case_auto').click(function(){
        $.ajax({
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}",
            },
            dataType: 'json',
            cache: false,
            beforeSend: function(){
                loaderShow()
            },
            url: route('create_case_auto'),
            success: function (response) {
                if(response.statusCode === 200){
                    location.reload();
                }
                else{
                    alert(response.message);
                }

                loaderShow(1);
            },
            error: function(){loaderShow(1);},
        });
    });

    $('.remove_from_loose_btn').click(function(){
        var get_loose_value = $('#remove_from_loose').val();

        Swal.fire({
            title: 'Think again!',
            text: 'Are you sure you want to add this ucn to waste unit?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes',
            cancelButtonText: 'No, Cancel',
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Reason for Adding to Waste Unit',
                    input: 'textarea',
                    inputPlaceholder: 'Enter your reason here...',
                    showCancelButton: true,
                    confirmButtonText: 'Submit',
                    cancelButtonText: 'Cancel'
                }).then((inputResult) => {
                    if (inputResult.isConfirmed && inputResult.value) {
                        var reason = inputResult.value;
                        // Process confirmation (e.g., update database, send confirmation email)
                        $.ajax({
                            type: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': "{{ csrf_token() }}",
                            },
                            dataType: 'json',
                            cache: false,
                            beforeSend: function(){
                                loaderShow();
                            },
                            url: route('remove_from_loose_unit_tbl'),
                            data: {
                                loose_unit: get_loose_value,
                                reason: reason,
                            },
                            success: function (response) {
                                if(response.statusCode === 200){
                                    var selectorloose = '#loose' + get_loose_value;
                                    var elementloose = $('body').find(selectorloose);
                                    elementloose.fadeOut();
                                }
                                else{
                                    alert(response.message);
                                }

                                $('#remove_from_loose').val('');

                                appendWaste();
                            },
                            error: function(){loaderShow(1);},
                        });
                        // Additional actions like redirecting to a confirmation page or making an API call
                    }
                });
            }
        });
    });

    function openModalQr(modalId) {
        var myModalEl = $('body').find(modalId);

        if (myModalEl) {
            var myModal = new bootstrap.Modal(myModalEl);
            myModal.show();
        } else {
            console.error('Modal element not found');
        }
    }

    function removeCoringUnit(get_coring_value, ele) {
        Swal.fire({
            title: 'Think again!',
            text: 'Are you sure you want to add this ucn to waste unit?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes',
            cancelButtonText: 'No, Cancel',
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Reason for Adding to Waste Unit',
                    input: 'textarea',
                    inputPlaceholder: 'Enter your reason here...',
                    showCancelButton: true,
                    confirmButtonText: 'Submit',
                    cancelButtonText: 'Cancel'
                }).then((inputResult) => {
                    if (inputResult.isConfirmed && inputResult.value) {
                        var reason = inputResult.value;
                        // Process confirmation (e.g., update database, send confirmation email)
                        $.ajax({
                            type: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': "{{ csrf_token() }}",
                            },
                            dataType: 'json',
                            cache: false,
                            beforeSend: function(){
                                loaderShow();
                            },
                            url: route('remove_from_coring_unit_tbl'),
                            data: {
                                coring_unit: get_coring_value,
                                reason: reason,
                            },
                            success: function (response) {
                                if(response.statusCode === 200){
                                    $(ele).closest("tr").remove();
                                }
                                else{
                                    alert(response.message);
                                }

                                appendWaste();
                            },
                            error: function(){loaderShow(1);},
                        });
                        // Additional actions like redirecting to a confirmation page or making an API call
                    }
                });
            }
        });
    }
</script>
<script>
    
    // Select all countdown elements
    var countdownElements = document.querySelectorAll('.countdownPhlebotomy');
    console.log(countdownElements);

    countdownElements.forEach(function(element) {
        var remainingSeconds = parseInt(element.getAttribute('data-remaining-seconds'));

        function updateCountdown() {
            if (remainingSeconds <= 1 && !hasCalledNewCases) {
                checkNewCases();
                hasCalledNewCases = true; // Set the flag to true after calling
                // Hide the countdown element when time reaches 0
                document.getElementById('pheb' + element.getAttribute('data-id')).style.display = 'none';
            } else {
                var minutes = Math.floor(remainingSeconds / 60);
                var seconds = remainingSeconds % 60;
                element.textContent = `${minutes} minutes ${seconds} seconds remaining`;
                remainingSeconds--;
            }
        }

        // Initialize countdown
        updateCountdown();

        // Update every second
        var interval = setInterval(function() {
            updateCountdown();
            if (remainingSeconds <= 0) {
                clearInterval(interval);
            }
        }, 1000);
    });

    function updateCountdowns() {
        const countdownTimers = document.querySelectorAll('.countdown-timer');

        countdownTimers.forEach(timer => {
            var remainingSeconds = parseInt(timer.getAttribute('data-remaining-seconds'));

            if (remainingSeconds <= 1 && !hasCalledNewCases) {
                checkNewCases();
                hasCalledNewCases = true; // Set the flag to true after calling
                timer.innerHTML = "00h 00m 00s";
                return;
            }

            // Calculate hours, minutes, and seconds
            const hours = Math.floor(remainingSeconds / 3600);
            const minutes = Math.floor((remainingSeconds % 3600) / 60);
            const seconds = remainingSeconds % 60;

            // Update the display
            timer.innerHTML = (hours < 10 ? "0" : "") + hours + "h " +
                (minutes < 10 ? "0" : "") + minutes + "m " +
                (seconds < 10 ? "0" : "") + seconds + "s";

            // Decrement remaining seconds
            timer.setAttribute('data-remaining-seconds', remainingSeconds - 1);
        });
    }

    // Initialize the countdown and update every second
    updateCountdowns();
    setInterval(updateCountdowns, 1000);

    $('#btn_scan_phablotomy').click(function(){
        var getucn = $('#pheblotomy').val();
        var samplename = $('#pheblotomy').val();

        if (/[VNB]$/.test(getucn)) {
            getucn = getucn.slice(0, -1);
        }
        // var samplename = $('#scansampleforinventory').val();

        $.ajax({
            url : '{{url('admin/cases/scansample')}}',
            method : "POST",
            data : {'ucn' : getucn, 'sample' : samplename, '_token' : '{{csrf_token()}}'},
            beforeSend : function(){
            },
            success : function(){
                // var pheblotomy = $('#pheblotomy').val();
                checkNewCases();
                setTimeout(function(){
                    fetchPackedCaseTable();
                    fetchCases();
                }, 1000);
                setTimeout(function(){
                    var pheblotomyTable = $('.'+getucn+'-ucn').text();
                    if(pheblotomyTable){
                        // $('.scan_sample').removeClass('d-none');
                        // $('#btn_scan_phablotomy').addClass('d-none');
                        // $('#btn_scan_phablotomy').prop('disabled', true);
                        needtoscansamples();
                        // $('#scansampleforinventory').val(pheblotomy);
                        $('#pheblotomy').val(samplename);
                        $('#btn_scan_phablotomy').prop('disabled', false);
                    }
                }, 2000);
            }
        });
    });

    // $('#searchLoosing').click(function(){
    //     var getucn = $('#scan_case').val();
    //     var samplename = $('#scan_case').val();
    //     if (/[VNB]$/.test(getucn)) {
    //         getucn = getucn.slice(0, -1);
    //     }
    //     // var samplename = $('#scansampleforinventory').val();

    //     $.ajax({
    //         url : '{{url('admin/cases/scancase')}}',
    //         method : "POST",
    //         data : {'ucn' : getucn, 'sample' : samplename, '_token' : '{{csrf_token()}}'},
    //         beforeSend : function(){
    //         },
    //         success : function(){
    //             // var pheblotomy = $('#pheblotomy').val();
    //             // checkNewCases();
    //             // setTimeout(function(){
    //             //     fetchPackedCaseTable();
    //             //     fetchCases();
    //             // }, 1000);
    //             location.reload();
    //             setTimeout(function(){
    //                 // var pheblotomyTable = $('.'+getucn+'-ucn').text();
    //                 // if(pheblotomyTable){
    //                 //     // $('.scan_sample').removeClass('d-none');
    //                 //     // $('#btn_scan_phablotomy').addClass('d-none');
    //                 //     // $('#btn_scan_phablotomy').prop('disabled', true);
    //                 //     needtoscansamples();
    //                 //     // $('#scansampleforinventory').val(pheblotomy);
    //                 //     $('#pheblotomy').val(samplename);
    //                 //     $('#btn_scan_phablotomy').prop('disabled', false);
    //                 // }
    //             }, 2000);
    //         }
    //     });
    // });
    $('#searchLoosing').click(function () {
        const ucn = $('#scan_case').val();
        if (!ucn) {
            alert('Please scan a case first.');
            return;
        }

        let cleanUCN = ucn;
        if (/[VNB]$/.test(cleanUCN)) {
            cleanUCN = cleanUCN.slice(0, -1);
        }

        // Set UCN in hidden input
        $('#scan_ucn_hidden').val(cleanUCN);

        // Reset the form fields
        $('#visual_inspection').val('');
        $('#received_temperature').val('');

        // Show modal
        var modal = new bootstrap.Modal(document.getElementById('scanCaseModal'));
        modal.show();
    });

    $('#scanCaseForm').submit(function (e) {
        e.preventDefault();

        const data = {
            ucn: $('#scan_ucn_hidden').val(),
            visual_inspection: $('#visual_inspection').val(),
            received_temperature: $('#received_temperature').val(),
            sample: $('#scan_case').val(),
            _token: '{{ csrf_token() }}'
        };

        $.ajax({
            url: '{{ url('admin/cases/scancase') }}',
            method: "POST",
            data: data,
            beforeSend: function () {
                // Optionally add loading indicator
            },
            success: function (response) {
                // Close modal
                $('#scanCaseModal').modal('hide');
                // Optionally reset the scan input
                $('#scan_case').val('');
                // Reload page or parts of the UI
                location.reload();
            },
            error: function () {
                alert("An error occurred while processing the case.");
            }
        });
    });


    </script>