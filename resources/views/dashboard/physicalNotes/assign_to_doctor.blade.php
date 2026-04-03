<div class="flex">
    @if($row->users)
        {{ ucfirst($row->users->first_name) }} {{ ucfirst($row->users->last_name) }}
    @endif
</div>