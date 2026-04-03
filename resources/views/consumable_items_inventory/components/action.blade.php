<div class="d-flex justify-content-center">
    <a href="{{ route('consumable-items-inventory.edit', $row->id)  }}" title="{{__('messages.common.edit') }}" style="padding-top: 0.563rem"
       class="btn px-1 text-primary fs-2 ps-0">
        <i class="fa-solid fa-pen-to-square"></i>
    </a>
    <a href="javascript:void(0)" title="{{__('messages.common.delete')}}" data-id="{{ $row->id }}" wire:key="{{$row->id}}"
       class="consumable-items-delete-btn btn px-1 text-danger fs-2 ps-0">
        <i class="fa-solid fa-trash"></i>
    </a>
</div>

