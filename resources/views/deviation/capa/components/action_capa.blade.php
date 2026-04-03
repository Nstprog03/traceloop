@if(!isset($row->fetchSubmittedForm->is_submitted))
<a href="{{ route('deviation.viewCapaform', ['id' => $row->id]) }}" class="">
    <i class="fa fa-edit"></i>
</a>
@else
<a href="{{ route('deviation.capa.capaformsubmitted', ['id' => $row->fetchSubmittedForm->id]) }}" class="">
    <i class="fa fa-eye"></i>
</a>
@endif