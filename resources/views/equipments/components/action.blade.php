@if(Auth::user()->type != 13)   
<div class="d-flex justify-content-center">
    <a href="{{ route('equipments.edit', $row->id)  }}" title="{{__('messages.common.edit') }}"
       class="btn px-1 text-primary fs-2 ps-0">
        <i class="fa-solid fa-pen-to-square"></i>
    </a>
    <?php /* <a href="javascript:void(0)" title="{{__('messages.common.delete')}}" data-id="{{ $row->id }}" wire:key="{{$row->id}}"
       class="equipment-delete-btn btn px-1 text-danger fs-2 ps-0">
        <i class="fa-solid fa-trash"></i>
    </a> */ ?>
</div>
@else
   --
@endif

