<div class="form-check form-switch form-check-custom form-check-solid justify-content-center">
    <input class="form-check-input h-20px w-30px equipment-email-verified" data-id="{{ $row->id}}" type="checkbox" value="" {{ !empty($row->activity_status) && $row->activity_status == "1" ? 'checked' : ''}} disabled="disabled" />
</div>
