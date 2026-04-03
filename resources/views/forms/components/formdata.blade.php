<div class="form-check form-switch form-check-custom form-check-solid justify-content-center">
    <input type="hidden" value="{{ strip_tags(preg_replace('/<style[^>]*>.*?<\/style>/ims', '', $row->form_data)) }}" />
</div>