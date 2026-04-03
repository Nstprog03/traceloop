<div class="d-flex justify-content-center align-items-center">
    <a href="{{ route('screening.manifestDetailsList', $row->id) }}" title="View Manifest Details" class="btn px-1 text-info fs-3 ps-0 me-2"> 
        <i class="fa-solid fa-list"></i>
    </a> 
    <a href="{{ route('screening.manifestDetailsEdit', $row->id) }}" title="Reopen Manifest Details class="btn px-1 text-info fs-3 ps-0 me-2">
        <i class="fa-solid fa-pen-to-square"></i>
    </a>
</div>