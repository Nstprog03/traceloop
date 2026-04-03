<div class="flex">
    @if($row->usersNurse) 
        {{ ucfirst($row->usersNurse->first_name) }} {{ ucfirst($row->usersNurse->last_name) }}
    @endif
</div>