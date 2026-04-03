<div class="form-check form-switch form-check-custom form-check-solid justify-content-center">
    <input 
        onchange="changeHold($(this), {{ $row->id }})" 
        class="form-check-input h-20px w-30px" 
        data-id="{{ $row->id }}" 
        type="checkbox" 
        @if($row->holds == 1) checked @endif>
</div>