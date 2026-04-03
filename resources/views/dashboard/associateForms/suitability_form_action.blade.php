<div class="d-flex justify-content-center">
    @if(getLogInUser()->hasRole('doctor') || getLogInUser()->hasRole('qa') || getLogInUser()->hasRole('cmo'))
        <a href="{{ route('screening.display-donor-suitability-form', ['associate_id' => $row->id]) }}" target="_blank" title="{{ __('messages.common.show') }}" data-bs-toggle="tooltip" data-bs-original-title="{{ __('messages.common.show') }}"
        class="btn text-primary fs-3 p-0 user-edit-btn">
            <i class="fa-solid fa-eye"></i>
        </a>
    @endif
</div>

