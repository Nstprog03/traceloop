<div class="flex">
    @if($row->usersCMO)
        {{ ucfirst($row->usersCMO->first_name) }} {{ ucfirst($row->usersCMO->last_name) }}
    @endif
</div>