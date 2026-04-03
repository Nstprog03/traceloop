<div class="d-flex justify-content-left">
    <?php $status=[0=>'Pending',1=>'Approved']; ?>
    @if($row->suitability_approve_by_cmo == 1)
        <span class="badge m-0 {{ getApprovedClassname($row->suitability_approve_by_cmo) }}">
            {{ $status[$row->suitability_approve_by_cmo]??'-' }}
        </span>
    @elseif($row->suitability_approve_by_cmo == 0)
        <span class="badge m-0 {{ getApprovedClassname($row->suitability_approve_by_cmo) }}">
            {{ $status[$row->suitability_approve_by_cmo]??'-' }}
        </span>
    @endif
</div>