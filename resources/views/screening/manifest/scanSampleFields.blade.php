@push('css-style')

@endpush

<div class="row">
    <div class="col-md-3 mb-6">
        {{ Form::label('barcodeInput', 'Barcode:', ['class' => 'form-label required']) }}
        <div class="input-group">
            <input type="text" name="UCN" id="barcodeInput" placeholder="Barcode Input" class="form-control barcodeInput" />
        </div>
    </div>
    <input type="hidden" name="sample_type" id="sample_type" />
    <?php /* <div class="col-md-3 mb-1">
        {{ Form::label('sample_type', __('messages.sample.type').':', ['class' => 'form-label required']) }}
        <select class="form-control mb-2" name="sample_type" id="sample_type">
            @foreach($sampleTypes as $key => $type)
                <option value="{{ $key }}">{{ $type }}</option>
            @endforeach
        </select>
    </div> */ ?>
    <div class="mb-3">Note: After the scan the barcode, press the tab key for loads the sample types.</div>
</div>
<div class="row">
    <div class="col-md-12 mb-1">
        {{ Form::button(__('messages.common.add_samples'),['class' => 'btn btn-primary me-2', 'id' => 'btn_add_sample']) }}
        <a href="{{route('screening.manifest')}}" type="reset" class="btn btn-secondary">{{__('messages.common.discard')}}</a>
    </div>
</div>

@push('js-scripts')
    <script>
        $("#barcodeInput").focusout(function(){
            var barcode = $("#barcodeInput").val();
            var lastCharacter = barcode.slice(-1);
            
            if(lastCharacter == 'N') {
                $('#sample_type').val('NAT');
            } else if(lastCharacter == 'V') {
                $('#sample_type').val('VMT');
            } else if(lastCharacter == 'S') {
                $('#sample_type').val('SPE');
            } else if(lastCharacter == 'A') {
                $('#sample_type').val('ATYA');
            } else {
                $('#sample_type').val('BACKUP');
            }
        });
    </script>
@endpush
