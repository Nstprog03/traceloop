<div class="d-flex justify-content-left">
    <span class="my-1 me-1">
        <?php $status=['1'=>'Approved','2'=>'Doctor Approval','3'=>'History']?>
        {{ $status[$row->medication_status] ?? '-' }}
    </span>
</div>