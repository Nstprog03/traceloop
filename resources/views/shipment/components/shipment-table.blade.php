<div class="row mt-5" xmlns:wire="http://www.w3.org/1999/xhtml">
    <div class="col-md-4">
        <input type="text" class="form-control mb-3" wire:model="UcnFilter" placeholder="Filter by UCN">
    </div>
    <div class="col-md-4">
        <input type="date" class="form-control mb-3" wire:model="shipDateFilter" placeholder="Filter by Ship date">
    </div>
    <div class="col-md-4">
        <input type="text" class="form-control mb-3" wire:model="shipmentTypeFilter" placeholder="Filter by Shipment Type">
    </div>
</div>
<table class="table table-striped noFooter">
    <thead>
    <tr>
        <th>Shipment Type</th>
        <th>Target Date</th>
        <th>Carrier</th>
        <th>Destination</th>
        <th>Bol Number</th>
        <th>Created At</th>
        <th>Action</th>
    </tr>
    </thead>
    <tbody class="table-auto  ">
    @foreach($shipments as $shipment)
        <tr>
            <td>{{ $shipment->shipment_type }}</td>
            <td>{{ $shipment->tagret_ship_date }}</td>
            <td>{{ $shipment->carrier }}</td>
            <td>{{ $shipment->destination }}</td>
            <td>{{ $shipment->bol_number }}</td>
            <td>{{ $shipment->created_at }}</td>
            <td>{{ view('shipment.components.action', ['row' => $shipment]) }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
{{ $shipments->links('pagination::bootstrap-4') }}