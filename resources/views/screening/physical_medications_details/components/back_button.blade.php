<button type="submit" class="btn btn-success ms-auto" id="approve-medications-btn" style="margin-right: 12px;" onclick="setMedicationStatus(1)">
    {{__('messages.common.approve')}}
</button>

<button type="submit" class="btn btn-danger ms-auto" id="reject-medications-btn" style="margin-right: 12px;" onclick="setMedicationStatus(2)">
    {{__('messages.common.reject')}}
</button>

<a type="button" class="btn btn-outline-primary ms-auto" href="{{ route('admin.dashboard') }}#physical_medications">
    {{__('messages.common.back')}}
</a>