<div class="d-flex">
    <div class="form-check form-switch form-check-custom form-check-solid justify-content-center">
        @php $data_arr = ['refractrol_(a)_lot_number', 'hematacheck_(n)_lot_number', 'refractrol_(n)_lot_number', 'hematacheck_(h)_lot_number', 'refractrol_(h)_lot_number', 'hematacheck_(a)_lot_number']; @endphp

        @if(Auth::user()->type == 6 && in_array($row->fields, $data_arr))
        @else 
            <input class="form-check-input h-20px w-30px switch" id="switch" data-id="{{ $row->id}}" data-inuse="{{$row->in_use}}" data-field="{{ $row->fields}}" type="checkbox"  @if($row->in_use == 1) checked @endif @if($row->equipment_fail_number >= 2) disabled @endif/>
        @endif
    </div>
</div>