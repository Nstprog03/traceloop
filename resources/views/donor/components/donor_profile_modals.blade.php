<div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document"> <!-- Add 'modal-lg' class for large modal -->
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Donor Image</h5>
                <button type="button" class="close btn btn-default" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <img id="modalImage" style="width: 100%;" alt="Donor Image">
            </div>
        </div>
    </div>
</div>

<div class="modal fade" tabindex="-1" role="dialog" id="notesModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Notes</h5>
                <button type="button" class="close btn btn-default" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="">
                <div class="card">
                    <div class="card-body">
                        <form method="post" action="{{ route('donor.storenote') }}" id="noteForm">
                        @csrf
                            <div class="mb-3">
                                <label for="type" class="form-label">Note Type:</label>
                                <select class="form-select" id="type" name="type">
                                    <option value="">Select Note Type</option>
                                    @if(isset($noteType) && !empty($noteType))
                                        @foreach ($noteType as $noteTypes)
                                            <option value="{{ $noteTypes->id }}">{{ $noteTypes->name }}</option>
                                        @endforeach
                                    @else
                                    @endif
                                </select>
                            </div>
                            <div class="mb-3" id="additionalDropdown" style="display: none;">
                                <label for="additionalType" class="form-label">Additional Type:</label>
                                <!-- <select class="form-select" id="additionalType" name="additionalType">
                                    <option value="">Select Additional Type</option>
                                    <option value="1">Permanent</option>
                                    <option value="2">Temporary: # of Days</option>
                                    <option value="3">Temporary: Open Ended</option>
                                </select> -->
                                @php
                                $deferralCodeMatrix = App\Models\DeferralCodeMatrix::all();
                                @endphp
                                <select class="form-select" id="additionalType" name="additionalType">
                                    <option value="">Select Additional Type</option>
                                    @foreach($deferralCodeMatrix as $matrix)
                                        <option value="{{$matrix->id}}">{{$matrix->deferral_code_name}}</option>
                                    @endforeach
                                    <!-- <option value="1">Permanent</option>
                                    <option value="2">Temporary: # of Days</option>
                                    <option value="3">Temporary: Open Ended</option> -->
                                </select>
                            </div>
                            <?php /* <div class="mb-3" id="deferralCodeId">
                                <label for="deferral_code_matrix_id" class="form-label">Deferral Code:</label>
                                <select class="form-select" id="deferral_code_matrix_id" name="deferral_code_matrix_id">
                                    <option value="">Select Additional Type</option>
                                    @foreach($deferral_codes as $code)
                                        <option value="{{ $code->id }}">{{ $code->deferral_code_name }}</option>
                                    @endforeach
                                </select>
                            </div> */ ?>
                            <div class="mb-3" id="deferralDaysContainer" style="display: none;">
                                <label for="deferralDays" class="form-label">Deferral Days:</label>
                                <input type="number" class="form-control" id="deferralDays" name="deferralDays" placeholder="Enter number of days" pattern="\d*" title="Please enter a number">
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description:</label>
                                <input type="text" class="form-control" id="description" name="description" placeholder="Enter your description here">
                            </div>

                            <div class="mb-3">
                                <input type="checkbox" class="form-check-input" id="known_occurance_date" name="known_occurance_date">
                                <label class="form-check-label" for="known_occurance_date">KNOWN OCCURANCE DATE</label>
                            </div>

                            <div class="mb-3 d-none" id="occurrence_date_div">
                                <label for="occurrence_date" class="form-label">Occurrence Date:</label>
                                <input type="date" class="form-control" id="occurrence_date" name="occurrence_date" placeholder="Occurrence Date" value="{{ date('Y-m-d') }}">
                            </div>

                            <?php /* <div class="mb-3">
                                <input type="checkbox" id="deferral" name="deferral">
                                <label for="deferral" class="form-check-label">: Deferral</label>
                            </div> */ ?>
                            <div class="mb-3">
                                <input type="checkbox" class="form-check-input" id="acknowledgement_required_note" name="acknowledgement_required_note" {{$donor && $donor->acknowledgement_required ? 'checked' : '' }}>
                                <label class="form-check-label" for="acknowledgement_required_note">Acknowledgement Required</label>
                            </div>
                            <input type="hidden" name="donorId" id="donorId" value="{{ $id }}">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" tabindex="-1" role="dialog" id="issueModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Issue</h5>
                <button type="button" class="close btn btn-default" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Include your form inside the modal -->
                <form method="post" action="{{ route('donor.storeissue') }}" id="issueForm">
                    @csrf
                    <div class="mb-3">
                        <label for="ucn" class="form-label">UCN No:</label>
                        <input type="text" class="form-control" id="ucn" name="ucn" placeholder="Write UCN here">
                    </div>
                    <div class="mb-3">
                        <label for="note" class="form-label">Issue:</label>
                        <input type="text" class="form-control" id="note" name="note" placeholder="Write your issue here">
                    </div>
                    <div class="mb-3">
                        <label for="issue_type" class="form-label">Issue Type:</label>
                        <select class="form-select" id="issue_type" name="issue_type">
                            <option value="">Select Issue Type</option>
                            @if(isset($issuetypes) && !empty($issuetypes))
                                @foreach ($issuetypes as $issuetype)
                                    <option value="{{ $issuetype->id }}">{{ $issuetype->name }}</option>
                                @endforeach
                            @else

                            @endif
                        </select>
                    </div>
                    <input type="hidden" name="donorId" id="donorId" value="{{$id}}">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" tabindex="-1" role="dialog" id="openDonorProfileModal">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Physical Communication Logs</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="fillDonorProfileLogData">
            </div>
        </div>
    </div>
</div>

<!--check in modal  -->
<div class="modal fade" tabindex="-1" role="dialog" id="openCheckInModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Check-In</h5>
                <button type="button" class="close btn btn-default" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="">
                <div class="card">
                    <div class="card-body">
                        <form method="post" id="checkInForm" data-url="{{ route('donor.storeCheckIn') }}">
                        @csrf
                            <!-- <div class="mb-3">
                                <label for="type" class="form-label">Visit Types:</label>
                                <select class="form-select" id="visit_type" name="visit_type">
                                    <option value="">Select Visit Type</option>
                                    <option value="Donation">Donation</option>
                                    <option value="Donation and Physical">Donation and Physical</option>
                                    <option value="Sample Only">Sample Only</option>
                                    <option value="Compensation">Compensation</option>
                                </select>
                            </div> -->
                            <div class="mb-3">
                                <label for="type" class="form-label">Visit Types:</label>
                                <select class="form-select" id="visit_type" name="visit_type">
                                    <option value="">Select Visit Type</option>
                                    @foreach($fieldsLists as $fieldsList)
                                        <option value="{{$fieldsList->id}}">{{$fieldsList->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Notes:</label>
                                <input type="text" class="form-control" id="note_description" name="note_description" placeholder="Enter your Notes here">
                            </div>

                            <input type="hidden" name="donorId" id="donorId" value="{{$id}}">
                            <button type="button" id="submitCheckIn" class="btn btn-primary">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" tabindex="-1" role="dialog" id="speReviewPendingModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Donor SPE Review Pending</h5>
                <button type="button" class="close btn btn-default" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Donor SPE Review is pending. Please wait for the review to be completed.</p>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" tabindex="-1" role="dialog" id="deferralsModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Deferrals List</h5>
                <button type="button" class="close btn btn-default" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="deferralsModalBody">
                <!-- Content will be dynamically added here -->
                <button class="btn btn-primary" id="changeDeferralBtn">Expire Deferral</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" tabindex="-1" role="dialog" id="reactionmodal">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reactions</h5>
                <button type="button" class="close btn btn-default" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                @if(!empty($fetchAllCollectionExceptionEvents))
                    <table class="table table-stripped table-responsive">
                        <thead>
                            <tr>
                                <th>Visit Id</th>
                                <th>Collection Event</th>
                                <th>Collection Exception</th>
                                <th>Created By</th>
                                <th>Creation Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($fetchAllCollectionExceptionEvents as $collectionEvents)
                                @if(isset($collectionEvents->collectionEvent->name))
                                <tr>
                                    <td><a href="{{ route('donor.screening', ['slug' => 'phlebotomy', 'visitId' => $collectionEvents->visitId]) }}">{{$collectionEvents->visitId}}</a></td>
                                    <td>{{isset($collectionEvents->collectionEvent->name) ? $collectionEvents->collectionEvent->name : ''}}</td>
                                    <td>{{isset($collectionEvents->collectionExceptions->collection_exception_name) ? $collectionEvents->collectionExceptions->collection_exception_name : ''}}</td>
                                    <td>{{isset($collectionEvents->createdBy->first_name) ? $collectionEvents->createdBy->first_name.' '.$collectionEvents->createdBy->last_name : ''}}</td>
                                    <td>{{\Carbon\Carbon::parse($collectionEvents->created_at)->format('m/d/Y H:i')}}</td>
                                </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="modal fade" tabindex="-1" role="dialog" id="screeningtestresultmodal">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&nbsp;</h5>
                <button type="button" class="close btn btn-default btn-md" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <h2 class="mb-4 text-center">Results</h2>

                <table class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>Visit ID</th>
                            <th>Screening</th>
                            <th>Physical</th>
                            <th>Phlebotomy</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($groupedData as $visitId => $screeningTypes)
                        <tr>
                            <td>{{ $visitId }}</td>
                            <td>
                                @if (!empty($screeningTypes['medical']))
                                    <ul class="list-unstyled mb-0">
                                        @foreach ($screeningTypes['medical'] as $data)
                                        <li>
                                            <a href="{{ route('donor.screening', ['slug' => 'medical-screening', 'visitId' => $data->visitId]) }}">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="text-muted">No data available</span>
                                @endif
                            </td>
                            <td>
                                @if (!empty($screeningTypes['physical']))
                                    <ul class="list-unstyled mb-0">
                                        @foreach ($screeningTypes['physical'] as $data)
                                        <li>
                                            <a href="{{ route('donor.screening', ['slug' => 'physical', 'visitId' => $data->visitId]) }}">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="text-muted">No data available</span>
                                @endif
                            </td>
                            <td>
                                @if (!empty($screeningTypes['phlebotomy']))
                                    <ul class="list-unstyled mb-0">
                                        @foreach ($screeningTypes['phlebotomy'] as $data)
                                        <li>
                                            <a href="{{ route('donor.screening', ['slug' => 'phlebotomy', 'visitId' => $data->visitId]) }}">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="text-muted">No data available</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" tabindex="-1" role="dialog" id="questionsiresModel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Questionsires</h5>
                <button type="button" class="close btn btn-default" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="questionsiresModalBody">
                <!-- Content will be dynamically added here -->
                <!-- <button class="btn btn-primary" id="changeDeferralBtn">Expire Deferral</button> -->
            </div>
        </div>
    </div>
</div>

<div class="modal fade" tabindex="-1" role="dialog" id="physicalModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Physical</h5>
                <button type="button" class="close btn btn-default" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                @if(!$fetchPhysicalScreenData->isEmpty())
                <table class="table table-responsive table-stripped">
                    <thead>
                        <th>Id</th>
                        <th>Visit Id</th>
                    </thead>
                    <tbody>
                        @foreach($fetchPhysicalScreenData as $key => $singlePhysical)
                        <tr>
                            <td>{{$key + 1}}</td>
                            <td><a href="{{route('donor.screening', ['slug' => 'physical', 'visitId' => $singlePhysical['visitId']])}}">{{$singlePhysical['visitId']}}</a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <h1>No data found!</h1>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="modal fade" tabindex="-1" role="dialog" id="cdcsModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">CDCS Checks</h5>
                <button type="button" class="close btn btn-default" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                @if(!$fetchCdcsData->isEmpty())
                <table class="table table-responsive table-stripped">
                    <thead>
                        <th>Visit Id</th>
                        <th>CDCS result</th>
                    </thead>
                    <tbody>
                        @foreach($fetchCdcsData as $key => $singlePhysical)
                        <tr>
                            <td><a href="{{route('donor.screening', ['slug' => 'medical-screening', 'visitId' => $singlePhysical['visitId']])}}">{{$singlePhysical['visitId']}}</a></td>
                            <td>{{$singlePhysical['CDCS_result']}}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <h1>No data found!</h1>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="modal fade" tabindex="-1" role="dialog" id="cdcsModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">CDCS Checks</h5>
                <button type="button" class="close btn btn-default" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                @if(!$fetchCdcsData->isEmpty())
                <table class="table table-responsive table-stripped">
                    <thead>
                        <th>Visit Id</th>
                        <th>CDCS result</th>
                    </thead>
                    <tbody>
                        @foreach($fetchCdcsData as $key => $singlePhysical)
                        <tr>
                            <td><a href="{{route('donor.screening', ['slug' => 'medical-screening', 'visitId' => $singlePhysical['visitId']])}}">{{$singlePhysical['visitId']}}</a></td>
                            <td>{{$singlePhysical['CDCS_result']}}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <h1>No data found!</h1>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="modal fade" tabindex="-1" role="dialog" id="vendorTestResultsModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Vendor test results</h5>
                <button type="button" class="close btn btn-default" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                
            </div>
        </div>
    </div>
</div>

<div class="modal fade" tabindex="-1" role="dialog" id="rbclosesmodal">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">RBC Loses</h5>
                <button type="button" class="close btn btn-default" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
            @if(!empty($fetchAllCollectionExceptionEvents))
                    <table class="table table-stripped table-responsive w-100">
                        <thead>
                            <tr>
                                <th>Visit Id</th>
                                <th>Collection Event</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($fetchAllCollectionExceptionEvents as $collectionEvents)
                                @if(isset($collectionEvents->collectionEvent->name))
                                <tr>
                                    <td><a href="{{ route('donor.screening', ['slug' => 'phlebotomy', 'visitId' => $collectionEvents->visitId]) }}">{{$collectionEvents->visitId}}</a></td>
                                    <td>{{isset($collectionEvents->collectionEvent->name) ? $collectionEvents->collectionEvent->name : ''}}</td>
                                </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="modal fade" tabindex="-1" role="dialog" id="historicalNotesModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Notes</h5>
                <button type="button" class="close btn btn-default" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table">
                    <thead class="mt-4">
                        <tr>
                            <th>Type</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($donorNotes) && !empty($donorNotes))
                            @forelse($donorNotes as $note)
                                <tr>
                                    @php $foundMatch = false; @endphp
                                    <td style="padding-top: 2px;" class="note_type">
                                        @foreach ($noteType as $noteTypesingle)
                                            @if ($noteTypesingle->id == $note->type)
                                                {{ $noteTypesingle->name }}
                                                @php $foundMatch = true; @endphp
                                                @break
                                            @endif
                                        @endforeach
                                        @if($foundMatch == false)
                                            @foreach ($fieldsListsall as $fieldlisttype)
                                                @if ($fieldlisttype->id == $note->type)
                                                    {{ $fieldlisttype->name }}
                                                    @php $foundMatch = true; @endphp
                                                    @break
                                                @endif
                                            @endforeach
                                        @endif
                                    </td>
                                    <td style="padding-top: 2px;" class="note_description">{{ $note->description }}</td>
                                </tr>
                            @empty

                            @endforelse

                        @else

                        @endif

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" tabindex="-1" role="dialog" id="collectionModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Collections</h5>
                <button type="button" class="close btn btn-default" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                @if(!$fetchPhysicalScreenData->isEmpty())
                    <table class="table table-responsive table-stripped">
                        <thead>
                            <th>Id</th>
                            <th>Visit Id</th>
                        </thead>
                        <tbody>
                            @foreach($fetchPhysicalScreenData as $key => $singlePhysical)
                            <tr>
                                <td>{{$key + 1}}</td>
                                <td><a href="{{route('screening.screeningresult', ['visitId' => $singlePhysical['visitId']])}}">{{$singlePhysical['visitId']}}</a></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <h1>No data found!</h1>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="modal fade" tabindex="-1" role="dialog" id="samplesModal">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Samples</h5>
                <button type="button" class="close btn btn-default" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                @if(!$fetchSamples->isEmpty())
                <table class="table table-responsive table-stripped">
                    <thead>
                        <th>Visit Id</th>
                        <th>UCN</th>
                        <th>Sample Type</th>
                        <th>Collection Date</th>
                        <th>Sample Status</th>
                    </thead>
                    <tbody>
                    <?php
                    $arr = [
                        '1' => 'VMT',
                        '2' => 'NAT',
                        '3' => 'ATYA',
                        '4' => 'SPE',
                        '5' => 'BACKUP',
                        '6' => 'BLANK',
                        '7' => 'BLANK',
                        '8' => 'BLANK'
                    ]; 

                    $colors = [
                        '1' => 'bg-success',    // Green
                        '2' => 'bg-primary',    // Blue
                        '3' => 'bg-warning',    // Yellow
                        '4' => 'bg-info',       // Light Blue
                        '5' => 'bg-danger',     // Red
                        '6' => 'bg-secondary',  // Grey
                        '7' => 'bg-dark',       // Dark Grey
                        '8' => 'bg-light'       // Light Grey
                    ];
                    ?>
                        @foreach($fetchSamples as $key => $singleCollection)
                        <tr>
                            <td><a href="{{route('donor.screening', ['slug' => 'medical-screening', 'visitId' => $singleCollection['visitId']])}}">{{$singleCollection['visitId']}}</a></td>
                            <td>{{$singleCollection['ucn']}}</td>
                            <td><span class="badge my-1 me-1 {{ $colors[$singleCollection->type] ?? 'bg-secondary' }}">{{ $arr[$singleCollection->type] ?? '-' }}</span></td>
                            <td>{{\Carbon\Carbon::parse($singleCollection->collection_date)->format('m/d/Y H:i')}}</td>
                            <td><div class="d-flex justify-content-left">
                                <span class="badge my-1 me-1 {{ getSampleStatusType($singleCollection->status) }}">
                                    <?php $status = ['1'=>'Pending','2'=>'Confirmed','3'=>'In Manifest', '4'=>'Pending Shippment','5'=>'In Manifest Shipped','6'=>'Inventory'] ?>
                                    {{ $status[$singleCollection->status] ?? '-' }}
                                </span>
                            </div></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <h1>No data found!</h1>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="modal fade" tabindex="-1" role="dialog" id="mediticationModel">
    <div class="modal-dialog" role="document" style="max-width:1120px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Meditication Model</h5>
                <button type="button" class="close btn btn-default" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="">
                <div class="card">
                    <form id="medicationForm">
                        @csrf
                        <div class="card-body">
                            {{ Form::label('medications','Presription or daily over the counter medications in the past 60 days '.':', ['class' => 'form-label']) }}
                            <div class="row " id="medical_history" style="margin:0px; overflow-x: auto;">

                            </div>
                            <span class="is-valid">
                                <div class="mt-2">
                                    <input class="form-check-input" type="radio" name="medication_status" value="1" required>
                                    <label class="form-label">Approved</label>&nbsp;&nbsp;
                                    <input class="form-check-input" type="radio" name="medication_status" value="2" required>
                                    <label class="form-label">Doctor Approval</label>&nbsp;&nbsp;
                                    <input class="form-check-input" type="radio" name="medication_status" value="3"required checked>
                                    <label class="form-label">History</label>
                                </div>
                            </span>

                            <div class="row" id="medical_history">
                                <!-- <div id="medicationsData" style="display: none;"></div> -->
                                <table id="medicationsData" class="table mt-2" style="overflow-x: auto;">
                                    <thead>
                                        <tr>
                                            <th>Medication</th>
                                            <th>Dosage</th>
                                            <th>Deferral Type</th>
                                            <th>Comments</th>
                                            <th>Start Date</th>
                                            <th>End Date</th>
                                            <th>Follow-up Date</th>
                                            <th>Frequency</th>
                                            <!-- <th>Action</th> -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><input type="text" class="form-control" name="medication"></td>
                                            <td><input type="text" class="form-control" name="dosage"></td>
                                            <td><input type="text" class="form-control" name="deferral_type"></td>
                                            <td><input type="text" class="form-control" name="comments"></td>
                                            <td><input type="date" class="form-control" name="start_date"></td>
                                            <td><input type="date" class="form-control" name="end_date"></td>
                                            <td><input type="date" class="form-control" name="followup_date"></td>
                                            <td>
                                                <select class="form-control form-select" name="frequency">
                                                    <option value="daily">Daily</option>
                                                    <option value="weekly">Weekly</option>
                                                    <option value="monthly">Monthly</option>
                                                    <option value="yearly">Yearly</option>
                                                    <option value="every_three_month">Quarterly</option>
                                                    <option value="twice_a_year">Bi Annual</option>
                                                    <option value="every_two_years">Semi Annual</option>
                                                </select>
                                            </td>
                                            <!-- <td><button class="btn btn-success" onclick="removeRow(this)">Remove</button></td> -->
                                        </tr>
                                    </tbody>
                                </table>
                                <!-- <button class="btn btn-primary" onclick="addRow()">Add</button> -->
                                <button class="btn btn-primary" type="button" onclick="submitMedication()">Add</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>