<div class="row" xmlns:wire="http://www.w3.org/1999/xhtml">
    <div class="col-md-4">
        <input type="text" class="form-control mb-3" wire:model="formNameFilter" placeholder="Filter by Name">
    </div>
    <div class="col-md-4">
        <input type="text" class="form-control mb-3" wire:model="formIdFilter" placeholder="Filter by ID">
    </div>
    <div class="col-md-4">
        <input type="date" class="form-control mb-3" wire:model="createdAtFilter" placeholder="Filter by Date">
    </div>
</div>
<table class="table table-striped noFooter">
    <thead>
        <tr>
            <th>Form name</th>
            <th>Form ID</th>
            <th>Submission Date</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    @foreach($submissions as $submission)
        <tr>
            @php $row = $submission@endphp
            <td>{{ $submission->form_name }}</td>
            <td>{{ $submission->form_id }}</td>
            <td>{{ $submission->created_at }}</td>
            <td>{{ view('forms.submissions.components.action', compact('row')) }}</td>
        </tr>
    @endforeach
    </tbody>
</table>