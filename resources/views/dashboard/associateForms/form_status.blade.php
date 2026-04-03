<div class="d-flex justify-content-left">
    <?php $status=['1'=>'PENDING','2'=>'SUBMITTED']; ?>
    @if($row->form_status)
        <span class="badge my-1 me-1 {{ getAssociateFormClassname($row->form_status) }}">
            {{ $status[$row->form_status]??'-' }}
        </span>
    @endif
</div>