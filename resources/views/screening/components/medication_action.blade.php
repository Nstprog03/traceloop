<div class="d-flex justify-content-center">
    @if(getLogInUser()->hasRole('cmo'))
        <a target="_blank" href="{{ route('physical.getMedications',[ 'visitId' => $row->visitId ])  }}" title="{{__('messages.screening.show_medications')}}" class="btn text-info fs-3 p-0">
            <i class="fa-solid fa-eye" aria-hidden="true"></i>
        </a>
    @endif

    @if(getLogInUser()->hasRole('qa'))
        <a target="_blank" href="{{ route('screening.showPhysicalScreening',[ 'visitId' => $row->visitId ]) }}" title="{{__('messages.screening.show_medications')}}" class="btn text-info fs-3 p-0">
            <i class="fa-solid fa-eye" aria-hidden="true"></i>
        </a>
    @endif
</div>