@if($row->is_shipment_release_done == 2)
    <span class="badge rounded-pill bg-success">Approved</span>
@else
    @if($row->is_shipment_release_done == 1)
        <span class="badge rounded-pill bg-info">Pending</span>
    @else
        <span class="badge rounded-pill bg-secondary">Still adding cases</span>
    @endif
@endif