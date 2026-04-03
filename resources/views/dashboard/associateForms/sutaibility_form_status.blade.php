<div class="d-flex justify-content-left">
    <?php $status=['1'=>'PENDING','2'=>'SUBMITTED']; ?>
    @if($row->sutaibility_form_status)
        <span class="badge m-0 {{ getAssociateFormClassname($row->sutaibility_form_status) }}">
            {{ $status[$row->sutaibility_form_status]??'-' }}
        </span>
    @endif
</div>