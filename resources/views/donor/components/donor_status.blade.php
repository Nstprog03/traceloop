<div class="d-flex justify-content-left">
    <span class="badge my-1 me-1 {{ getDonorStatus($item['status']) }}">
        <?php $donor_status=['Applicant' => ' Applicant', 'Qualfied' => 'Qualfied', 'Defer' => 'Defer']?>
        {{ $donor_status[$item['status']]??'-' }}
    </span>
</div>