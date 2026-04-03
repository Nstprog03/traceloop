<div class="d-flex justify-content-center">
    @if(getLogInUser()->hasRole('nurse'))
        <a target="_blank" href="{{ route('front.forms', ['slug' => $row->forms->form_id, 'activity_id' => 'null', 'associate_form_id' => $row->id]) }}" title="{{__('messages.associate_forms.fill_form')}}" class="btn px-1 text-info fs-3 ps-0 me-2">
            <i class="fas fa-external-link-alt fa-lg"></i>
        </a>
    @endif
    @if(getLogInUser()->hasRole('qa') || getLogInUser()->hasRole('cmo'))
        @if($row->forms && $row->forms->id != null && $row->id != null)
            <a href="{{ route('forms.submissions.show', ['id' => 'null', 'form_id' => $row->forms->id, 'associate_form_id' => $row->id]) }}" target="_blank" title="{{ __('messages.common.show') }}" data-bs-toggle="tooltip" data-bs-original-title="{{ __('messages.common.show') }}" class="btn px-1 text-primary fs-3 user-edit-btn">
                <i class="fa-solid fa-eye"></i>
            </a>
        @endif
    @endif
</div>

