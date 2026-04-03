<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Stage Name</th>
                <th>Date</th>
                <th>Assign Items</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stages as $stage)
                <tr>
                    <td>{{ ucwords(str_replace('-',' ',$stage->stage_name))  }}</td>
                    <td>{{ $stage->date }}</td>
                    <td>
                        <button class="btn btn-primary btn-sm" onclick="openAssignItemsModal({{ $stage->id }},'{{ ucwords(str_replace('-',' ',$stage->stage_name))  }}')">Assign Items</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
