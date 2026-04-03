<div class="flex">
    @if(isset($row->usersQA))
        {{ ucfirst($row->usersQA->first_name) }} {{ ucfirst($row->usersQA->last_name) }}
    @endif
</div>