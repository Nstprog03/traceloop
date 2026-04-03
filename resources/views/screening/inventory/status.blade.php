<div class="d-flex justify-content-left">
    <span class="badge my-1 me-1 bg-info">
        <?php $status=['1'=>'Applicant','2'=>'Qualified', '3'=>'On Hold', '4'=>'Destroy', '5'=>'Defer']?>
        {{ $status[$row->status]??'-' }}
    </span>
</div>