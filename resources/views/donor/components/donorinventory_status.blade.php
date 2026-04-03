@php
    $class = $row['unitStatus'] == 'Qualified' ? 'bg-success' : 'bg-primary';
    $class = $row['unitStatus'] == 'Permanently Destroyed' ? 'bg-danger' :$class;
@endphp
<div class="d-flex justify-content-left">
    <span class="badge my-1 me-1 {{ $class }}">
        {{ $row['unitStatus'] }}
    </span>
</div>