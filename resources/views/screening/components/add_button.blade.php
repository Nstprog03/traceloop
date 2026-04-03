<!-- <a href="{{ route('donor.inventory') }}" type="button" class="btn btn-primary ms-auto" id="showInventory" style="margin-right: 12px;">
    {{__('messages.inventory.show_inventory')}}
</a>

<a href="{{ route('screening.sample-csv') }}" type="button" class="btn btn-primary ms-auto" id="createSampleCSV" style="margin-right: 12px;">
    {{__('messages.screening.upload_phlebotomy_results')}}
</a>

<a type="button" class="btn btn-primary ms-auto" id="addState" style="margin-right: 12px;">
    {{__('messages.screening.add_visitor')}}
</a>

<a type="button" class="btn btn-primary ms-auto" id="adddummydonor" style="margin-right: 12px;">
    Dummy Donor
</a> -->
@if(request()->query('stage') === 'payment')
<!-- <a type="button" href="{{ url('admin/queue') }}" class="btn btn-primary ms-auto">
    Open Donor
</a> -->
@else
<!-- <a type="button" href="{{ url('admin/queue') }}?stage=payment" class="btn btn-primary ms-auto">
    Closed Donor
</a> -->
@endif