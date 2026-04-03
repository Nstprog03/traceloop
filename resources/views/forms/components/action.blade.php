<div class="d-flex justify-content-center">
      
    <a href="{{ route('forms.accessby', $row->id)  }}" title="{{__('messages.common.edit') }}"
       class="btn px-1 text-primary fs-3 ps-0">
        <i class="fa-solid fa-key"></i>
    </a>
    <a href="{{ route('forms.edit', $row->id)  }}" title="{{__('messages.common.edit') }}"
       class="btn px-1 text-primary fs-3 ps-0">
        <i class="fa-solid fa-pen-to-square"></i>
    </a>
    <a href="{{ route('forms.show_single', ['form' => $row->id]) }}" title="{{ __('messages.common.show') }}" data-bs-toggle="tooltip"
       data-bs-original-title="{{ __('messages.common.show') }}"
       class="btn px-1 text-primary fs-3 user-edit-btn" data-id="{{$row->id}}">
        <i class="fa-solid fa-eye"></i>
    </a>
    <a href="javascript:void(0)" title="{{__('messages.common.delete')}}" data-id="{{ $row->id }}" wire:key="{{$row->id}}" style="padding-top: 0;
    padding-right: 0 !important;"
       class="forms-delete-btn btn px-1 text-danger fs-3 ps-0">
        <i class="fa-solid fa-trash"></i>
    </a>
    <a title="Click to Regenerate QR code" href="javascript:void(0)"  data-id="{{ $row->form_id }}" wire:key="{{$row->form_id}}"
       class="forms-qrcode-btn btn px-1 text-info fs-3 ps-0">
        <i class="fa-solid fa-qrcode"></i><i class="fa-solid fa-refresh"></i>
    </a>
</div>

