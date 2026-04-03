<div class="d-flex justify-content-left">
    <?php $status=[0=>'Pending',1=>'Approved']; ?>
    @if($row->approve_by_qa == 1)
        <span class="badge m-0 {{ getApprovedClassname($row->approve_by_qa) }}">
            {{ $status[$row->approve_by_qa]??'-' }}
        </span>
    @elseif($row->approve_by_qa == 0)
        <span class="badge m-0 {{ getApprovedClassname($row->approve_by_qa) }}">
            {{ $status[$row->approve_by_qa]??'-' }}
        </span>
    @endif
</div>