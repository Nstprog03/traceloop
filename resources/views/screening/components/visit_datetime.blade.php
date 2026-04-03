<div class="d-flex justify-content-left">
  <span id="visitDate_{{ $row->id }}">{{ $row->reated_at ? \Carbon\Carbon::parse($row->reated_at)->format('m/d/Y H:i:s') : '' }}</span>
  <input class="form-control d-none" type="datetime-local" id="visit_datetime_{{ $row->id }}" name="visit_datetime">

  @if(Auth::user()->type == 11)
    <a href="javascript:void(0)" id="edit_{{ $row->id }}" onclick="editVisitDate('{{ $row->id }}')" data-value="{{ $row->reated_at }}" title="Edit visit date time" class="btn px-1 text-info fs-3 ps-0 me-2">
        <i class="fa-solid fa fa-pencil"></i> 
    </a>

    <a href="javascript:void(0)" id="save_{{ $row->id }}" onclick="saveVisitDate('{{ $row->id }}')" title="Save visit date time" class="d-none btn px-1 text-info fs-3 ps-0 me-2">
        <i class="fa-solid fa fa-save"></i> 
    </a>
  @endif
</div>