<div class="flex">
    @if($row->suitabilityUsersQA)
        {{ ucfirst($row->suitabilityUsersQA->first_name) }} {{ ucfirst($row->suitabilityUsersQA->last_name) }}
    @endif
</div>