<div class="d-flex justify-content-left">
    <?php
    $arr = [
        '1' => 'VMT',
        '2' => 'NAT',
        '3' => 'ATYA',
        '4' => 'SPE',
        '5' => 'BACKUP',
        '6' => 'BLANK',
        '7' => 'BLANK',
        '8' => 'BLANK'
    ]; 

    $colors = [
        '1' => 'bg-success',    // Green
        '2' => 'bg-primary',    // Blue
        '3' => 'bg-warning',    // Yellow
        '4' => 'bg-info',       // Light Blue
        '5' => 'bg-danger',     // Red
        '6' => 'bg-secondary',  // Grey
        '7' => 'bg-dark',       // Dark Grey
        '8' => 'bg-light'       // Light Grey
    ];
    ?>

    <span class="badge my-1 me-1 {{ $colors[$row->type] ?? 'bg-secondary' }}">
        {{ $arr[$row->type] ?? '-' }}
    </span>
</div>

