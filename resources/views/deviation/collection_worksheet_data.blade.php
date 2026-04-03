Donor:

Donor Name: {{ $medicalScreeningData->first_name }} {{ $medicalScreeningData->last_name }}
Date: {{ date('m/d/Y H:ia', strtotime($medicalScreeningData->created_at)) }}
Processed By: {{ $medicalScreeningData->userFirstName }} {{ $medicalScreeningData->userLastName }}
Visit Details:

Visit Date: {{ $medicalScreeningData->visit_datetime }}
Visit ID: {{ $visitId }}
Alias ID: {{ $donorCollection->plasma_container ?? "" }}
Phlebotomist Information:

ID: {{ $phlebotomyData->phebotomist_number ?? "" }}
Name: {{ $phlebotomyData->phebotomist_name ?? "" }}
Arm Used: @if(isset($phlebotomyData)) {{ $phlebotomyData->arm_used == 1 ? 'Left' : 'Right' }} @endif
Procedure Times:

Start Time: {{ \Carbon\Carbon::parse($phlebotomyData->start_time)->format('m/d/Y H:i') }}
Stop Time: {{ \Carbon\Carbon::parse($phlebotomyData->end_time)->format('m/d/Y H:i') }}
Disconnect Name: {{ $phlebotomyData->disconnect_name ?? "" }}
Volumes:

Programmed Volume: {{ $phlebotomyData->program_volume }}
Collected Volume: {{ $phlebotomyData->collected_volume }}
Actual Volume: {{ $phlebotomyData->actual_volume }}
Samples Collected:

@if($phlebotomyData->aty)
    @php $aty = json_decode($phlebotomyData->aty, true);
    $getUser = App\Models\User::where('id', $aty['added_by'])->first(); @endphp
    ATY: Added at {{ $aty['added_at'] }} by {{ $getUser->first_name }} {{ $getUser->last_name }}
@endif
@if(!empty($phlebotomyData->spe))
    @php $spe = json_decode($phlebotomyData->spe, true);
    $getUser = App\Models\User::where('id', $spe['added_by'])->first(); @endphp
    SPE: Added at {{ $spe['added_at'] }} by {{ $getUser->first_name }} {{ $getUser->last_name }}
@endif
@if(!empty($phlebotomyData->vmt))
    @php
        $vmt = json_decode($phlebotomyData->vmt, true);
        $getUser = App\Models\User::where('id', $vmt['added_by'])->first();
    @endphp
    VMT: Added at {{ $vmt['added_at'] }} by {{ $getUser->first_name }} {{ $getUser->last_name }}
@endif
@if(!empty($phlebotomyData->nat))
    @php $nat = json_decode($phlebotomyData->nat, true);
    $getUser = App\Models\User::where('id', $nat['added_by'])->first(); @endphp
    NAT: Added at {{ $nat['added_at'] }} by {{ $getUser->first_name }} {{ $getUser->last_name }}
@endif
ReStick Information:

ReStick Start Time: {{ $phlebotomyData->restrict_start_time }}
ReStick Arm Check: {{ $phlebotomyData->restrict_arm_check }}
ReStick Needle Lot: {{ $phlebotomyData->restrict_needle_lot }}
Soft Goods Used:

Bottle: {{ $donorCollection->bottle ?? "" }}
Kit: {{ $donorCollection->fenwal_kit ?? "" }}
Ac: {{ $donorCollection->ac ?? "" }}
Saline Lot Number: {{ $donorCollection->saline_lot_number ?? "" }}
17G Needle Lot Number: {{ $phlebotomyData->needle_lot_number ?? "" }}
Collection Exceptions:
@php
$commaSeparatedString = [];
if(!empty($getAllEvents)){
    foreach($getAllEvents as $forms){
        $new_super_soft_collection_exceptions = $forms['super_soft_collection_execption_id'];
        $collectionExceptions = DB::table('collection_exception')
                            ->where('id', $new_super_soft_collection_exceptions)
                            ->get();
        /*$commaSeparatedString = '';
        $jsonString = $phlebotomyData->new_super_soft_collection_exceptions;
        if (!empty($jsonString)) {
            $array = json_decode($jsonString, true);
            // Check if json_decode returned null
            if (is_array($array)) {
                $commaSeparatedString = implode(',', $array);
            } else {
                // If it's not an array, it might already be a string
                $commaSeparatedString = $jsonString;
            }
        }*/
        foreach($collectionExceptions as $colexception){
            $commaSeparatedString[] = $colexception->collection_exception_name;
        }
    }
}
@endphp
{{ implode(', ', $commaSeparatedString) }}