@php
    $class = $row['releaseStatus'] == 'Phlebotomy' ? 'bg-success' : ($row['releaseStatus'] == 'LOOSE UNIT' ? 'bg-danger' : 'bg-primary');
@endphp

<div class="d-flex justify-content-left">
    <span class="badge my-1 me-1 {{ $class }}">
        {{ $row['releaseStatus'] }}
    </span>
</div>