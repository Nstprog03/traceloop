<div class="d-flex justify-content-left">
    <span class="badge my-1 me-1 {{ getSampleStatusType($row->status) }}">
        <?php $status = ['1'=>'Pending','2'=>'Confirmed','3'=>'In Manifest', '4'=>'Pending Shippment','5'=>'In Manifest Shipped','6'=>'Inventory'] ?>
        {{ $status[$row->status] ?? '-' }}
    </span>
</div>