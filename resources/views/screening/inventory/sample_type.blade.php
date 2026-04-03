<div class="d-flex justify-content-left">
    <span class="my-1 me-1">
        <?php $status=['1'=>'SPE','2'=>'ATYA']?>
        {{ $status[$row->sample_type]??'-' }}
    </span>
</div>