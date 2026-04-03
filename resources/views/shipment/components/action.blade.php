<div class="d-flex justify-content-center">
    <a href="{{ route('shipment.edit', $row->id)  }}" title="{{__('messages.common.edit') }}"
       class="btn px-1 text-primary fs-3 ps-0">
        <i class="fa-solid fa-pen-to-square"></i>
    </a>
    <a href="javascript:void(0)" title="{{__('messages.common.delete')}}" onclick="deleteData(this)" data-id="{{ $row->id }}"
       class="shipment-delete-btn btn p-0 text-danger fs-3 ps-0">
        <i class="fa-solid fa-trash"></i>
    </a>
    <a href="{{url('admin/shipments/list/view/'.$row->id)}}" title="{{__('messages.common.view')}}" onclick="viewData(this)" data-id="{{ $row->id }}"
       class="shipment-view-btn btn p-0 text-primary fs-3 ps-0">
        <i class="fa-solid fa-eye"></i>
    </a>
</div>