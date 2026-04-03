<div class="d-flex justify-content-center">
 
    <a target="_blank" href="{{ route('donor.screening',['slug'=>'physical','visitId' => $row->visitId ])  }}" title="View Physical Screening" class="btn px-1 text-info fs-3 ps-0 me-2">
    <i class="fa-solid fa-child"></i>
        </a>
        <a target="_blank" href="{{ route('donor.screening',['slug'=>'phlebotomy','visitId' => $row->visitId ])  }}" title="Start Phlebotomy Screening" class="btn px-1 text-info fs-3 ps-0 me-2">
        <i class="fa-solid fa-vials"></i>
    </a>
   
</div>

