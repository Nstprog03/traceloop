<div class="row">
    <div class="col-lg-6">
        <div class="mb-3">
            {{ Form::label('ip_address', __('messages.whitelist_ip.ip_address').' :', ['class' => 'form-label required']) }}
            {{ Form::text('ip_address', isset($whitelistedIp) ? $whitelistedIp->ip_address : null, ['class' => 'form-control ', 'id' => 'number', 'required', 'placeholder' => __('messages.whitelist_ip.ip_address')]) }}
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-3">
            {{ Form::label('status', __('messages.common.status').':', ['class' => 'form-label required']) }}
            {{ Form::select('status', $status, isset($whitelistedIp) ? $whitelistedIp->status : null, ['class' => 'form-select io-select2','required', 'data-control'=>'select2', 'placeholder' => __('messages.common.status')]) }}
        </div>
    </div>

    <div class="d-flex">
        {{ Form::submit(__('messages.common.save'),['class' => 'btn btn-primary me-2']) }}
        <a href="{{ route('whitelist-IP.index') }}" type="reset" class="btn btn-secondary">{{__('messages.common.discard')}}</a>
    </div>
</div>
@push('css-style')
@endpush
@push('js-scripts')
@endpush