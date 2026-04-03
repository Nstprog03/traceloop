<div class="flex">
    @if($row->suitabilityUsersCMO)
        {{ ucfirst($row->suitabilityUsersCMO->first_name) }} {{ ucfirst($row->suitabilityUsersCMO->last_name) }}
    @endif
</div>