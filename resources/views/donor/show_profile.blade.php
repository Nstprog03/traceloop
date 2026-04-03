@extends('layouts.app')
@section('title')
    {{ __('messages.donor.show_donor') }}
@endsection
@push('css-style')
    <style>
        .left_image_wrap {text-align:center;}
        .left_image_wrap img {
            max-width: 80%;
            border-radius: 50%;
        }

        .main-div thead, .main-div tbody, .main-div tfoot, .main-div tr, .main-div td, .main-div th {
            border-style: none;
            border-color: #dadada !important;
        }
        span.is-valid {
            margin-top: 5px !important;
            width: 100%;
            float: left;
            margin-bottom: 5px !important;
        }
        .main-div .table > thead > tr > th {
            color: black;
            background-color: white;
            padding: 0 0;
            font-weight: 500;
        }
        div#medical_history .table > thead > tr > th {
            padding: 0.5rem 1.313rem ;
        }
        div#medical_history .table > tbody tr td {
            padding: 0.5rem 1.313rem ;
        }
        table#medicationsData thead > tr > th {
            padding: 0px 10px !important;
        }
        table#medicationsData tbody tr td {
            padding: 0px 10px !important;
        }
        .main-div .table > :not(caption) > * > * {
            padding: 0 0;
            color: black;
        }
        .col-md-4 top_first .deferrals {
            cursor: pointer;
            color: blue;
        }
        .identifications {
            cursor: pointer; /* Set the hand cursor for the element with class "identifications" */
        }
        .modal-lg {
            max-width: 80%;
        }

        .col-md-4 top_first .meditication {
            cursor: pointer;
            color: blue;
        }

        p,th,tr, .all_content_txt, .top_first, label, .application_text, .right_image_wrap{
            font-size:18px !important;
        }

        .table th, .table td{text-align:center}

        .sticky-bottom {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%; /* Optional: Ensures it stretches across the container */
        }

        @media (max-width:767px){
            .sticky-bottom {
                position: relative;
                margin-top:20px;
            }
        }
    </style>
@endpush
@section('content')
    <div class="container-fluid">
        <div class="row main-div">
            <div class="col-md-4 position-relative">
                    <input type="hidden" name="donorId" id="donorId" value="{{$id}}">
                    <div class="left_wrap" style="border: 0 !important;background-color: {{ $donor && $donor->deferral_permanent == 1 ? '#e55959' : 'initial' }}">

                    <div class="left_wrap_top" style="background-color: {{(isset($deferralData->deferral_end) && $donor &&  $donor->deferral_temporary == 1 && strtotime($deferralData->deferral_end) >= strtotime(date('Y-m-d'))) ? '#e55959' : 'initial' }}" >
                        <div class="image_wrap">
                            <div class="right_image_wrap w-50">
                                @if(isset($donor))
                                <h3 style="font-size:40px;">{{ $donor->getFullNameAttribute() ?? '-' }}</h3>
                                <p class="mt-15">
                                    {{ $donor->donorID ?? '-' }} &nbsp|&nbsp {{ $donor->gender == 1 ? __('messages.staff.male') : __('messages.staff.female')  }}
                                </p>

                                <label>Date of Birth</label>:
                                {{ date('d-M-Y', strtotime($donor->date_of_birth)) ?? '-'}}
                                <p>

                                    <span>
                                        <!-- {{ $donor->gender == 1 ? __('messages.staff.male') : __('messages.staff.female')  }} -->
                                    </span>
                                </p>
                                @endif
                                <label>SSN</label>: XXX-XX-{{ substr( $donor->ssn_passport_number, -4) }}
                                <p>
                                    @if($donor->donor_status == "Applicant")
                                        {{ $donor->donor_status }}
                                    @endif
                                </p>
                                <p class="ssn"></p>
                            </div>
                            <div class="left_image_wrap w-50">
                                @if($donor && $donor->image)
                                    <img src="{{ url('donor/' . basename($donor->image)) }}" alt="Donor Image">
                                @else
                                    <img src="{{ asset('web/media/avatars/male.png') }}" alt="Default Image">
                                @endif
                                <!-- <img src= "{{ ($donor && $donor->image) ? ($donor && $donor->image): asset('web/media/avatars/male.png') }}"> -->
                            </div>
                        </div>
                        <div class="application_wrap">
                            <div class="application_text">
                                <!-- <p>
                                    @if($donor->donor_status == "Applicant")
                                        {{ $donor->donor_status }}
                                    @endif
                                </p> -->
                                <p>Deferral Code</p>
                                <label>Deferral End Date</label>: {{ isset($deferralData->deferral_end) && $deferralData ? date('d-M-Y', strtotime($deferralData->deferral_end)) : '-' }}
                                <p></p>
                                <!-- <p>Donor Suitability Form</p> -->

                                @if(!empty($donor->screening_visitors[0]->visitId))
                                <!-- <div class="donor-image">
                                    <a href="{{ route('screening.get-donor-suitability-form',$donor &&  $donor->screening_visitors[0]->visitId) }}" target="_blank">
                                        @if(isset($imgName))
                                        @if ($imgName->file_name)
                                            @php
                                                $folderName = $imgName->id; // Assuming donor ID is used for the folder name
                                                $imagePath = 'uploads/' . $folderName . '/' . $imgName->file_name;
                                            @endphp
                                        @endif
                                        <img src="{{ asset($imagePath) }}" style="/* height: 102px; */width: 100%;" alt="Donor Image">
                                        @endif
                                    </a>
                                </div> -->
                                @endif

                                <div class="donor-image">
                                    @if(isset($imgName) && $imgName->file_name)
                                        @php
                                            $folderName = $imgName->id; // Assuming donor ID is used for the folder name
                                            $imagePath = 'uploads/' . $folderName . '/' . $imgName->file_name;
                                        @endphp
                                        <img src="{{ asset($imagePath) }}" style="width: 100%; cursor: pointer;" alt="Donor Image" onclick="openImageModal('{{ asset($imagePath) }}')">
                                        <a href="{{ route('screening.get-donor-suitability-form', $donor && $donor->screening_visitors[0]->visitId) }}" class="btn btn-primary mt-2" target="_blank">Go to Screening Form</a>
                                    @endif
                                </div>

                                <!-- Collection Type -->
                                @if($donor && $donor->donor_collection != null)
                                    @if($donor && $donor->donor_collection->type == 1)
                                        <p>SPE</p>
                                    @elseif($donor && $donor->donor_collection->type == 2)
                                        <p>ATYA</p>
                                    @else
                                        <p>SPE and ATYA</p>
                                    @endif
                                @else
                                    <p>-</p>
                                @endif
                                <!-- <p>(nsp)</p> -->
                            </div>
                            <div class="application_text">
                                <!-- Program -->
                                <p style="text-decoration: underline;">
                                    Product Type:
                                </p>
                                <p>
                                    {{ $donor->donorprogram->name ?? '-' }}: Normal Source
                                </p>
                                <!-- <p>Normal Source</p> -->
                            </div>
                            <div class="application_text">
                                <div class="row">
                                    <div class="col-md-6 mb-6">
                                        <p style="text-decoration: underline;">Active Notes:</p>
                                        <p>#(1) {{ $donor->note ?? '-' }}</p>
                                    </div>
                                    @if($donor && ($donor->deferral_permanent || $donor->deferral_temporary))
                                        <?php /* <div class="col-md-6 mb-6">
                                            <a class="btn btn-primary" id="changeDeferralBtn">Expire Deferral</a>
                                        </div> */ ?>
                                    @endif
                                </div>
                            </div>
                            <!-- <div class="application_text">
                                <div class="row">
                                    <div class="col-md-6 mb-6">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="acknowledgement_required" name="acknowledgement_required">
                                            <label class="form-check-label" for="acknowledgement_required">Acknowledgement Required</label>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                            <div class="application_text">
                                <div class="row">
                                    <div class="col-md-12 mb-12">
                                        <div class="">
                                            <!-- <input type="checkbox" class="form-check-input" id="acknowledgement_required" name="acknowledgement_required" {{$donor && $donor->acknowledgement_required ? 'checked' : '' }}> -->
                                            <label class="form-check-label" for="acknowledgement_required">
                                                Acknowledgement Required:
                                                    {{ implode(', ', $donorNotes->where('acknowledgment', 1)->pluck('description')->toArray()) }}
                                            </label>

                                        </div>
                                        <p>
                                            @if($impairmentsNotes->isNotEmpty())
                                                @php
                                                    $descriptions = [];
                                                    $count = 0;
                                                @endphp

                                                @foreach($impairmentsNotes as $note)
                                                    @php
                                                        $descriptions[] = $note->description;
                                                        $count++;
                                                    @endphp

                                                    @if($count >= 5)
                                                        @break
                                                    @endif
                                                @endforeach

                                                {{ implode(', ', array_reverse($descriptions)) }}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- <div class="all_wrap" >
                        <div class="all_title">
                            Current Visit
                        </div>
                        <div class="all_content" style="background-color: {{ $donor && $donor->deferral_permanent == 1 ? '#e55959' : 'initial' }}">
                            @if ($checkIns->count() > 0)
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Visit Type</th>
                                            <th>Note</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($checkIns as $checkIn)
                                            <tr>
                                                <td>{{ $checkIn->fieldsListTypeName }}</td>
                                                <td>{{ $checkIn->note }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                No Current Visit Found
                            @endif
                        </div>
                    </div> -->
                    
                </div>
                <div class="sticky-bottom" style="border: 3px solid #080808 !important;margin-top:15px;">
                    <div class="all_wrap">
                        <div class="all_title" style="background-color:#ADD8E6;color:#000;padding-top:10px;">
                            <h1 class="mb-0">Compensation</h1>
                        </div>
                        <div class="all_content" style="background-color: {{ $donor && $donor->deferral_permanent == 1 ? '#e55959' : 'initial' }}">
                            <div class="all_content_txt_wrap">
                                <div class="all_content_txt">
                                    Account
                                </div>
                                <div class="all_content_txt">
                                    Payment
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="all_wrap" style="padding-bottom:16px;">
                        <div class="all_title" style="background-color:#ADD8E6;color:#000;">
                            <h1 class="mb-0">Actions</h1>
                        </div>
                        <div class="all_content" style="background-color: {{ $donor && $donor->deferral_permanent == 1 ? '#e55959' : 'initial' }}">
                            <div class="all_content_txt_wrap">
                                <div class="all_content_txt">
                                    Reclass Donor
                                </div>
                                <div class="all_content_txt">
                                    Capture Photo
                                </div>
                                <div class="all_content_txt">
                                    Donor Transfer
                                </div>
                                <div class="all_content_txt">
                                    Upload Photo
                                </div>
                            </div>
                            <div class="all_content_txt_wrap">
                                <div class="all_content_txt">
                                    Report Library
                                </div>
                                <!-- <div class="all_content_txt">
                                    Donor<br> Transfer
                                </div> -->
                                <div class="all_content_txt">
                                    Questionnaires
                                </div>
                                <div class="all_content_txt">
                                    Donor issues
                                </div>
                                <div class="all_content_txt">
                                    Donor log
                                </div>
                            </div>
                            <!-- <div class="all_content_txt_wrap">
                                <div class="all_content_txt">
                                    Donor<br>
                                    Questionires
                                </div>
                                <div class="all_content_txt">
                                    View Donor<br>
                                    issues
                                </div>
                                <div class="all_content_txt">
                                    View Donor<br>
                                    log
                                </div>
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                @if(isset($donor))

                @if(Auth::user()->id != 20)
                <div class="top_addrtess ps-0" style="background-color: {{ $donor && $donor->deferral_permanent == 1 ? '#e55959' : 'initial' }}">
                    <table class="table">
                        <thead class="mt-4">
                            <tr>
                                <?php
                                $canCheckIn = false;
                                if(!empty($getPhysical->results_sent_at) && empty($getPhysical->results_received_at)){
                                    $donationDate = isset($getPhysical->results_sent_at) ? $getPhysical->results_sent_at : ''; // Assuming this is the first donation date
                                    $daysSinceDonation = now()->diffInDays($donationDate);
                                    
                                    $canCheckIn = 14 < $daysSinceDonation;
                                }
                                ?>
                                <td style="width:40%;">
                                @if($donor->deferral_permanent == 1)
                                    <button type="button" class="btn btn-secondary" disabled style="background-color: gray !important; border-color:gray !important; width: 200px !important;font-size:18px !important">Check-in Unavailable</button>
                                    <p style="color: red;font-size:25px !important;line-height:1.3;">Check-in is unavailable due to a permanent deferral.</p>
                                @elseif($donor->deferral_temporary == 1 && isset($deferralData) && strtotime($deferralData->deferral_end) >= strtotime(date('Y-m-d')))
                                    <button type="button" class="btn btn-secondary" disabled style="background-color: gray !important; border-color:gray !important; width: 200px !important;font-size:18px !important">Check-in Unavailable</button>
                                    <p style="color: red;font-size:25px !important;line-height:1.3;">Check-in is unavailable until {{ date('d-M-Y', strtotime($deferralData->deferral_end)) }}.</p>
                                @elseif($canCheckIn == false)
                                    <button type="button" class="btn btn-primary" id="openCheckInModalClick" style="  width: 200px !important;font-size:18px !important">Check-in Donor</button>
                                @else
                                    <button type="button" class="btn btn-secondary" disabled style="background-color: gray !important; border-color:gray !important; width: 200px !important;font-size:18px !important">Check-in Unavailable</button>
                                    <p style="color: red;font-size:25px !important;line-height:1.3;">Check-in is unavailable. The 14-day window has passed.</p>
                                @endif
                                <input type="hidden" name="spe_sample" id="spe_sample" value="{{ $donor->spe_sample }}">
                                </td>
                                @if($donor && $donor->screening_visitors->first() && $donor->screening_visitors->first()->status != 4)
                                <td>&nbsp;</td>
                                <td style="width:38%"><a class="btn btn-primary"  style="width: 175px !important;font-size:18px !important;" onclick="showModal('#notesModal')">Add Notes</a></td>
                                <td>&nbsp;</td>
                                <td><a href="{{ route('screening.get-donor-suitability-form', ['visitId' => $visitId]) }}" class="btn btn-primary" style=" width: 200px !important;font-size:18px !important">Add Suitability</a></td>
                                @endif
                                <!-- <th>Communication Type</th>
                                <th>Note Physician Response</th>
                                <th>Donor Suitability</th> -->
                            </tr>
                        </thead>
                    </table>
                </div>

                <div class="top_addrtess ps-0" style="background-color: {{ $donor && $donor->deferral_permanent == 1 ? '#e55959' : 'initial' }}">
                    <table class="table">
                        <thead class="mt-4">
                            <tr>
                                <?php
                                $canCheckIn = false;
                                if(!empty($getPhysical->results_sent_at) && empty($getPhysical->results_received_at)){
                                    $donationDate = isset($getPhysical->results_sent_at) ? $getPhysical->results_sent_at : ''; // Assuming this is the first donation date
                                    $daysSinceDonation = now()->diffInDays($donationDate);
                                    
                                    $canCheckIn = 14 < $daysSinceDonation;
                                }
                                ?>
                                @if(!empty($visitId))
                                <td style="width:40%;">
                                    <a href="{{ route('donor.donorcloseform', ['visitId' => $visitId]) }}" class="btn btn-primary" style=" width: 200px !important;font-size:18px !important">Check-out Donor </a>
                                </td>
                                @endif
                                @if($donor && $donor->screening_visitors->first() && $donor->screening_visitors->first()->status != 4)
                                <td>&nbsp;</td>
                                <td style="width:38%"><button type="button" style="width: 175px !important;font-size:18px !important;" class="btn btn-primary" onclick="showModal('#issueModal')">Add Issue</button></td>
                                <td>&nbsp;</td>
                                <td><button type="button" style=" width: 200px !important;font-size:18px !important" class="btn btn-primary" id="openDonorProfileLogs">CommLog</button></td>
                                @endif
                                <!-- <th>Communication Type</th>
                                <th>Note Physician Response</th>
                                <th>Donor Suitability</th> -->
                            </tr>
                        </thead>
                    </table>
                </div>
                
                @endif
                @endif
                <div class="" style="border: 3px solid #080808 !important;">
                    <div class="row p-0 top_addrtess m-0" style="background-color: {{ $donor && $donor->deferral_permanent == 1 ? '#e55959' : 'initial' }}">
                        <!-- <div class="col-md-4 top_first"> -->
                            <!-- Current Address -->
                            <!-- <p>{{ $donor && $donor->address ?? '-' }}, {{ $donor && $donor->address1 ?? '-' }}, {{ $donor && $donor->street ?? '-' }}, {{ $donor && $donor->country ?? '-' }}, {{ $donor && $donor->state ?? '-' }}, {{ $donor && $donor->city ?? '-' }} {{ $donor && $donor->zip ?? '-' }}.</p> -->
                        <!-- </div> -->
                        <div class="all_title" style="background-color:#ADD8E6;color:#000;">
                            <h1 class="mb-0">Serum Expiring</h1>
                        </div>
                        <p>
                            <?php
                            if (isset($collection->type)) {
                                $collectionDate = new DateTime($collection->collection_date);
                                $currentDate = new DateTime(); // today's date
                                $targetDate = (clone $collectionDate)->modify('+180 days');
                                $daysRemaining = $targetDate > $currentDate ? $currentDate->diff($targetDate)->days : 0;

                                echo "Collection Date: " . $collectionDate->format('m/d/Y') . "<br>";
                                echo "Days remaining until ".$daysRemaining." days ";
                            } else {
                                echo "-";
                            }
                            ?>
                        </p>
                        <!-- <div class="col-md-4 top_first"> -->
                           <!--  @if(isset($lastvisit->visitId))
                                <p>
                                    {{$lastvisit->visitId}}
                                </p>
                            @endif  -->

                         <!-- @if(isset($lastvisit->visit_datetime))
                                <p>
                                <?php echo date('m/d/Y h:i A', strtotime($lastvisit->visit_datetime)); ?>
                                </p>
                            @endif  -->

                            <!-- <p>visit Number</p>
                            <p>date</p> -->
                        <!-- </div> -->
                        <!-- <div class="col-md-4 top_first">
                            <p>Flag Sample?</p>
                            <p>yes or no</p>
                        </div> -->
                    </div>
                    <div class="all_title" style="background-color:#ADD8E6;color:#000;">
                        <h1 class="mb-0">Important Notes</h1>
                    </div>
                    <!-- <div class="top_addrtess row" style="background-color: {{ $donor && $donor->deferral_permanent == 1 ? '#e55959' : 'initial' }}">
                        <div class="col-md-4 top_first">
                            <p>Communication Type</p>
                        </div>
                        <div class="ps-0 col-md-4 top_first">
                            <p>Note Physician Response</p>
                        </div>
                        <div class="col-md-4 top_first">
                            <p>Donor Suitability</p>
                        </div>
                    </div> -->
                    <div class="top_addrtess" style="background-color: {{ $donor && $donor->deferral_permanent == 1 ? '#e55959' : 'initial' }}">
                        <table class="table">
                            <thead class="mt-4">
                                <tr>
                                    <th style="width:38%;" class="text-decoration-underline">
                                    Note Type
                                    </th>
                                    <td>&nbsp;</td>
                                    <td style="width:38%" class="text-decoration-underline">Note Description</td>
                                    <td>&nbsp;</td>
                                    <td class="text-decoration-underline">Actions</td>
                                    <!-- <th>Communication Type</th>
                                    <th>Note Physician Response</th>
                                    <th>Donor Suitability</th> -->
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
                                            <td>&nbsp;</td>
                                            <td style="padding-top: 2px;" class="note_description">{{ $note->description }}</td>
                                            <td>&nbsp;</td>
                                            <td style="padding-top: 2px;">
                                                <a href="javascript:void(0);" class="btn btn-primary btn-sm delete-note" data-note-id="{{ $note->id }}">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty

                                    @endforelse

                                @else

                                @endif

                            </tbody>
                        </table>
                    </div>
                    <div class="all_title" style="background-color:#ADD8E6;color:#000;">
                        <h1 class="mb-0">Demographics</h1>
                    </div>
                    <div class="top_addrtess" style="background-color: {{ $donor && $donor->deferral_permanent == 1 ? '#e55959' : 'initial' }}">
                        <table class="table">
                            <thead class="mt-4">
                                <tr>
                                    <td style="width:38%;vertical-align:middle">
                                        <a href="{{ route('donor.edit', ['donor' => $donor->id]) }}">Addresses</a>
                                    </td>
                                    <td>&nbsp;</td>
                                    <td style="width:38%"><span class="identifications">Identifications:<br>{{$donor->ssn_passport_number}}</span></td>
                                    <td>&nbsp;</td>
                                    <td><p>Notes</p></td>
                                    <!-- <th>Communication Type</th>
                                    <th>Note Physician Response</th>
                                    <th>Donor Suitability</th> -->
                                </tr>
                                <tr>
                                    <td style="width:38%;">
                                    <a href="{{ route('donor.edit', ['donor' => $donor->id]) }}" class="mt-2">Contacts</a>
                                    </td>
                                    <td>&nbsp;</td>
                                    <td style="width:38%;verical-align:middle"><p class="mb-0 mt-2">Communications</p></t>
                                    <td>&nbsp;</td>
                                    <td></td>
                                    <!-- <th>Communication Type</th>
                                    <th>Note Physician Response</th>
                                    <th>Donor Suitability</th> -->
                                </tr>
                            </thead>
                        </table>
                        <!-- <div class="col-md-4 top_first">
                            <p>
                                <a href="{{ route('donor.edit', ['donor' => $donor->id]) }}">Addresses</a>
                            </p>
                            <p>
                                <a href="{{ route('donor.edit', ['donor' => $donor->id]) }}">Contacts</a>
                            </p>
                        </div>
                        <div class="col-md-4 top_first">
                            <p>Communications</p>
                            <p class="identifications">Identifications: {{$donor->ssn_passport_number}}</p>
                        </div>
                        <div class="col-md-4 top_first">
                            <p>Names</p>
                            <br>
                        </div> -->
                    </div>
                    <div class="all_title" style="background-color:#ADD8E6;color:#000;">
                        <h1 class="mb-0">Charts</h1>
                    </div>
                    <div class="top_addrtess" style="background-color: {{ $donor && $donor->deferral_permanent == 1 ? '#e55959' : 'initial' }}">
                        <table class="table">
                            <tbody>
                                <tr>
                                    <td style="width:40%">
                                        <!-- <p>Body Map,</p> -->
                                        <p class="cursor-pointer" onclick="showModal('#collectionModal')">Collections</p>
                                        <p>Consents</p>
                                        <p class="cursor-pointer" onclick="showModal('#cdcsModal')">CDCS checks</p>
                                        <!-- <p>Cross donations checks</p> -->
                                        <!-- <p>Deferrals</p> -->
                                        <p class="deferrals cursor-pointer" onclick="loadDeferralsList()">Deferrals</p>
                                        <p>Immunizations</p>
                                        <p class="cursor-pointer" onclick="showModal('#reactionmodal')">Reactions</p>
                                        <!-- <p>Immuzations</p> -->
                                    </td>
                                    <td style="width:38%">
                                        <!-- <p>Meditication,</p> -->
                                        <p class="meditication cursor-pointer" onclick="mediticationModelshow()">Medications</p>
                                        <!-- <p onclick="loadMedicationData()" style="color: blue;">Medication</p> -->

                                        <p class="cursor-pointer" onclick="showModal('#historicalNotesModal')">Notes</p>
                                        <p class="cursor-pointer" onclick="showModal('#physicalModal')">Physicals</p>
                                        <!-- <p>program?</p> -->
                                        <!-- <p>Questionsires</p> -->
                                        <p class="meditication cursor-pointer" onclick="questionsiresModelshow()">Questionnaires</p>
                                        <p class="cursor-pointer" onclick="showModal('#rbclosesmodal')">RBC Loses</p>
                                    </td>
                                    <td>
                                        <p>Reviews</p>
                                        <p class="cursor-pointer" onclick="showModal('#samplesModal')">Samples</p>
                                        <p class="cursor-pointer" onclick="showModal('#screeningtestresultmodal')">Screening test<br>results</p>
                                        <p class="cursor-pointer" onclick="showModal('#vendorTestResultsModal')">Vendor test<br>results</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="all_title" style="background-color:#ADD8E6;color:#000;">
                        <h1 class="mb-0">Donor Issues</h1>
                    </div>
                    <div class="top_addrtess" style="background-color: {{$donor && $donor->deferral_permanent == 1 ? '#e55959' : 'initial' }}">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th style="width: 20%;text-decoration: underline;">UCN No.</th>
                                    <th style="width: 20%;text-decoration: underline;">Issue Type</th>
                                    <th style="width: 20%;text-decoration: underline;">Issue Description</th>
                                    <th style="width: 10%;text-decoration: underline;">Date</th>
                                    <th style="width: 20%;text-decoration: underline;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($donorIssue) && !empty($donorIssue))
                                    @foreach($donorIssue as $issue)
                                        <tr>
                                            <td class="ucn_number">{{ $issue->ucn_id }}</td>
                                            <td class="issue_type">
                                                @foreach ($issuetypes as $issuetype)
                                                    @if ($issuetype->id == $issue->issue_type)
                                                        {{ $issuetype->name }}
                                                        @php $foundMatch = true; @endphp
                                                        @break
                                                    @endif
                                                @endforeach

                                                @if (!isset($foundMatch))
                                                    --
                                                @endif
                                            </td>
                                            <td class="issue_description">{{ $issue->note }}</td>
                                            <td class="created_at">{{ \Carbon\Carbon::parse($issue->created_at)->format('m/d/Y H:i') }}</td>
                                            <td>
                                                <a href="javascript:void(0);" class="delete-issue" data-issue-id="{{ $issue->id }}">
                                                    <i class="fa fa-trash text-danger"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else

                                @endif
                            </tbody>
                        </table>
                    </div>

                    <div class="all_title" style="background-color:#ADD8E6;color:#000;">
                        <h1 class="mb-0">Donor Visits</h1>
                    </div>
                    <div class="top_addrtess" style="background-color: {{$donor && $donor->deferral_permanent == 1 ? '#e55959' : 'initial' }}">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th style="width: 20%;text-decoration: underline;">UCN No.</th>
                                    <th style="width: 20%;text-decoration: underline;">Visit ID</th>
                                    <th style="width: 20%;text-decoration: underline;">Status</th>
                                    <th style="width: 10%;text-decoration: underline;">Date</th>
                                    <th style="width: 20%;text-decoration: underline;">Queue Stage</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($allvisit) && !empty($allvisit))
                                    @foreach($allvisit as $visit)
                                        <tr>
                                            <td>
                                                <a href="{{ route('screening.screeningresult', $visit->visitId) }}" style="">
                                                    {{ $visit->ucn }}
                                                </a>
                                            </td>
                                            <td>{{ $visit->visitId }}</td>
                                            <td>
                                                {{ $visit->donation_status }}
                                            </td>
                                            <td>
                                                {{ date('m/d/Y', strtotime($visit->visit_datetime)) }}
                                            </td>
                                            <td>
                                                @switch($visit->queue_statuses)
                                                    @case('1')
                                                        Pending kiosk stage
                                                        @break
                                                    @case('2')
                                                        Inprogress kiosk stage
                                                        @break
                                                    @case('3')
                                                        Completed kiosk stage
                                                        @break
                                                    @case('4')
                                                        Pending medical screening stage
                                                        @break
                                                    @case('5')
                                                        Inprogress medical screening stage
                                                        @break
                                                    @case('6')
                                                        Completed medical screening stage
                                                        @break
                                                    @case('7')
                                                        Pending physical stage
                                                        @break
                                                    @case('8')
                                                        Inprogress physical stage
                                                        @break
                                                    @case('9')
                                                        Completed physical stage
                                                        @break
                                                    @case('10')
                                                        Pending phlebotomy stage
                                                        @break
                                                    @case('11')
                                                        Inprogress phlebotomy stage
                                                        @break
                                                    @case('12')
                                                        Completed phlebotomy stage
                                                        @break
                                                    @case('13')
                                                        Payment collection
                                                        @break
                                                    @default
                                                        -
                                                @endswitch
                                            </td>

                                        </tr>
                                    @endforeach
                                @else

                                @endif
                            </tbody>
                        </table>
                    </div>

                    <!-- <div class="all_title" style="font-weight: bold;font-size: medium;background-color:#ADD8E6;color:#000;">
                        Donor Forms
                    </div>
                    <div class="row top_addrtess" style="background-color: {{$donor && $donor->deferral_permanent == 1 ? '#e55959' : 'initial' }}">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Forms Name</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Form DS</td>
                                    <td>
                                        <button class="btn {{ isset($activeForm) && $activeForm->form_id == 435 ? 'btn-success' : 'btn-primary' }} activeForm" onclick="activeForm(this, '435', 'formDs')" id="formDs">Active for Donor</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">&nbsp;</td>
                                </tr>
                                <tr>
                                    <td>FORM Y</td>
                                    <td>
                                        <button class="btn {{ isset($activeForm) && $activeForm->form_id == 465 ? 'btn-success' : 'btn-primary' }}  activeForm" onclick="activeForm(this, '465', 'formY')" id="formY">Active for Donor</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">&nbsp;</td>
                                </tr>
                                <tr>
                                    <td>Form DM</td>
                                    <td>
                                        <button class="btn {{ isset($activeForm) && $activeForm->form_id == 454 ? 'btn-success' : 'btn-primary' }} activeForm" onclick="activeForm(this, '454', 'formDm')" id="formDm">Active for Donor</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">&nbsp;</td>
                                </tr>
                                <tr>
                                    <td>Form DQ</td>
                                    <td>
                                        <button class="btn {{ isset($activeForm) && $activeForm->form_id == 433 ? 'btn-success' : 'btn-primary' }} activeForm" onclick="activeForm(this, '433', 'formDq')" id="formDq">Active for Donor</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div> -->
                </div>
            </div>
        </div>

        @if(!empty($deviationdetails))
            <div class="mt-5 p-5" style="border: 3px solid #080808 !important;">
                <div class="d-flex justify-content-between align-items-end mb-5">
                    <h1 class="mb-0">Deviation Details</h1>
                </div>
                <div id="success-message" class="alert alert-success" style="display: none;">
                    Record successfully updated.
                </div>

                <div id="error-message" class="alert alert-danger" style="display: none;">
                    Failed to update record.
                </div>

                <div id="validation-error-message" class="alert alert-danger" style="display: none;">
                    Immediate Action Taken is required.
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <h1 style="font-size: xx-large;">Deviation - 000{{ $id }}</h1>
                        </div>
                        <input type="hidden" name="id" id="id" value="{{$id}}">
                        <div class="row mb-3">
                            <div class="col-md-2">
                                <strong>Creation Date</strong>
                            </div>
                            <div class="col-md-10">
                                {{ date('m/d/Y', strtotime($deviationdetails->created_at)) }}
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-2">
                                <strong>Creation User</strong>
                            </div>
                            <div class="col-md-10">
                                {{ $deviationdetails->first_name }} {{ $deviationdetails->last_name }}
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-2">
                                <strong>Issue Type</strong>
                            </div>
                            <div class="col-md-10">
                                XXXXXXXXXXXX <!-- Replace with actual content -->
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-2">
                                <strong>Immediate Action Taken</strong>
                            </div>
                            <div class="col-md-8">
                                <div class="form-control">{{$deviationdetail->immediateActionTaken}} </div>
                            </div>
                        </div>


                        <div class="row mb-3">
                            <div class="col-md-2">
                                <strong>Resolution and Validation</strong>
                            </div>
                            <div class="col-md-8">
                                <div class="form-control">{{$deviationdetail->resolutionValidation}}</div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-2">
                                <strong>Comments</strong>
                            </div>
                            <div class="col-md-8">
                                <div class="form-control">{{$deviationdetail->comments}}</div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-2">
                                <strong>QA Review</strong>
                            </div>
                            <div class="col-md-8">
                                <div class="form-control">{{$deviationdetail->qaReview}}</div>
                            </div>
                        </div>
                        <br>
                        <div class="row mb-3">
                            <div class="col-md-2">
                                <strong>QA</strong>
                            </div>
                            <div class="col-md-8">
                                @if($deviationdetail->status == '1')
                                    <div class="text-success">Deviation Is Closed</div>
                                @elseif($deviationdetail->status == '0')
                                    <div class="text-warning">Deviation Is Reopened</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <br><br>
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-12" style="text-align: center;font-size: x-large;">
                            <strong>Historical Log Of Information Saved on Deviation</strong>
                        </div>
                        <table class="table table-stripped table-responsive">
                            <thead>
                                <tr>
                                    <!-- <th>Sr.</th> -->
                                    <th>Created Date</th>
                                    <th>Log Information</th>
                                    <th>Created By</th>
                                    <!-- Add additional columns based on your data structure -->
                                    <!-- For example: <th>Date</th> -->
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $srno = 0;
                                @endphp
                                @foreach ($collectionissuelogs as $collectionissuelog)
                                    <tr>
                                        <!-- <td style="text-align:left;">{{ ++$srno }}</td> -->
                                        <td style="text-align:left;"> {{ date('m/d/Y h:m A', strtotime($collectionissuelog->created_at)) }}</td>
                                        <td style="text-align:left;">{{ $collectionissuelog->note }}</td>
                                        <td style="text-align:left;">{{ $collectionissuelog->first_name }} {{ $collectionissuelog->last_name }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        @endif
    </div>

    @php
        if (isset($modelId)) {
            echo view('donor.components.donor_profile_modals', compact('donor', 'notes','modelId','imgName','donorNotes',
                'impairmentsNotes','donorIssue','id','fieldsListsall','issuetypes','fieldsLists',
                'checkIns','deferralData','visitId','lastvisit', 'deferral_codes','allvisit','activeForm',
                'deviationdetails', 'collectionissuelogs', 'deviationdetail', 'getPhysical', 'fetchAllCollectionExceptionEvents',
                'fetchPhysicalScreenData', 'fetchCdcsData', 'fetchSamples', 'groupedData', 'fetchPhlebotomyData', 'noteType'
            ));
        }else{
            if($donor != ""){
                echo view('donor.components.donor_profile_modals', compact('donor','id','fieldsLists','checkIns',
                    'fieldsListsall','issuetypes','donorNotes','impairmentsNotes','donorIssue','deferralData',
                    'visitId','lastvisit', 'deferral_codes','allvisit','activeForm',
                    'deviationdetails', 'collectionissuelogs', 'deviationdetail', 'getPhysical', 'fetchAllCollectionExceptionEvents',
                    'fetchPhysicalScreenData', 'fetchCdcsData', 'fetchSamples', 'groupedData', 'fetchPhlebotomyData', 'noteType'
                ));
            }
            else{
                echo view('donor.components.donor_profile_modals', compact('donor','id','fieldsLists','checkIns',
                    'fieldsListsall','issuetypes','donorNotes','impairmentsNotes','donorIssue','deferralData',
                    'lastvisit', 'deferral_codes','allvisit','activeForm',
                    'deviationdetails', 'collectionissuelogs', 'deviationdetail', 'getPhysical', 'fetchAllCollectionExceptionEvents',
                    'fetchPhysicalScreenData', 'fetchCdcsData', 'fetchSamples', 'groupedData', 'fetchPhlebotomyData', 'noteType'
                ));
            }
        }
    @endphp

    <!-- <div class="modal" tabindex="-1" role="dialog" id="medicationModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="width: 200% !important;">
                <div class="modal-header">
                    <h5 class="modal-title">Medication Data</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="medicationModalBody">
                    Content will be dynamically added here
                </div>
            </div>
        </div>
    </div> -->
@endsection
@push('js-scripts')
    @php
        if (isset($modelId)) {
            echo view('donor.components.show_profile_js', ['donor' => $donor, 'id' => $id, 'visitId' => $visitId]);
        } else {
            if ($donor != "") {
                echo view('donor.components.show_profile_js', ['donor' => $donor, 'id' => $id, 'visitId' => $visitId]);
            } else {
                echo view('donor.components.show_profile_js', ['donor' => $donor, 'id' => $id, 'visitId' => $visitId]);
            }
        }
    @endphp
@endpush