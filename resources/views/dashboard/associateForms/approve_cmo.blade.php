<div class="d-flex justify-content-left">
    <?php $status=[0=>'Pending',1=>'Approved']; ?>
    @if($row->approve_by_cmo == 1)
        <span class="badge my-1 me-1 {{ getApprovedClassname($row->approve_by_cmo) }}">
            {{ $status[$row->approve_by_cmo]??'-' }}
        </span>
    @elseif($row->approve_by_cmo == 0)
        <span class="badge my-1 me-1 {{ getApprovedClassname($row->approve_by_cmo) }}">
            {{ $status[$row->approve_by_cmo]??'-' }}
        </span>
    @endif
</div>