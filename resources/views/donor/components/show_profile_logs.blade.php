<table class="table table-striped table-responsive">
    <thead>
        <tr>
            <th>Assigned Doctor</th>
            <th>Note Action</th>
            <th>Note Type</th>
            <th>Description</th>
            <th>Doctor Note</th>
            <th>Create Time</th>
        </tr>
    </thead>
    <tbody>
        @foreach($fetchLogs as $index => $singleLog)
            <tr>
                <td>{{$singleLog->users->first_name.' '.$singleLog->users->last_name}}</td>
                <td>{{$singleLog->note_action}}</td>
                <td>{{$singleLog->physicalNotesType->name}}</td>
                <td>{!!$singleLog->note_description!!}</td>
                <td>{!!$singleLog->note_by_doctor!!}</td>
                <td>{{\Carbon\Carbon::parse($singleLog->created_at)->format('m/d/Y H:i')}}</td>
            </tr>
        @endforeach
    </tbody>
</table>