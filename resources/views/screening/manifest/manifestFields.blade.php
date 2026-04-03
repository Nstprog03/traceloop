<div class="row">
    <div class="col-md-3 mb-5">
    {{ Form::label('manifest',__('messages.manifest.manifest').':' ,['class' => 'form-label required']) }}
        <div class="input-group">
            {{ Form::text('manifest',null,['class' => 'form-control','id'=>'manifest','placeholder' => __('messages.manifest.manifest'),'required','readonly']) }}
            <div class="input-group-text">
                <a id="btn_ManifestGenerate" class="fw-bolder cursor-pointer  text-decoration-none"  title="Click to Generate Manifest Code"><i class="fa fa-refresh"></i></a>
            </div>
        </div>
    </div>

    <!-- <div class="col-md-3 mb-5">
        {{ Form::label('destination', __('messages.manifest.destination').':', ['class' => 'form-label required']) }}
        {{ Form::select('destination', $destinations, null, ['class' => 'form-select io-select2','id' => 'destination','required','data-control'=>'select2','placeholder' => __('messages.manifest.destination')]) }}
    </div> -->
    <div class="col-md-3 mb-5">
        {{ Form::label('destination', __('messages.manifest.destination').':', ['class' => 'form-label required']) }}
        {{ Form::select('destination', $destinations->pluck('name', 'id'), null, ['class' => 'form-select io-select2', 'id' => 'destination', 'required', 'data-control' => 'select2', 'placeholder' => __('messages.manifest.destination')]) }}
    </div>


    <div class="col-md-3 mb-5">
        {{ Form::label('target_ship_date', __('messages.manifest.target_ship_date').':', ['class' => 'form-label required']) }}
        {{ Form::date('target_ship_date', null, ['class' => 'form-control', 'id' => 'target_ship_date', 'placeholder' => __('messages.manifest.target_ship_date') , 'required']) }}
    </div>

    <div class="col-md-3 mb-5">
        {{ Form::label('bill_of_lading', __('messages.manifest.bill_of_lading').':', ['class' => 'form-label']) }}
        {{ Form::text('bill_of_lading', null, ['class' => 'form-control', 'id' => 'bill_of_lading', 'placeholder' => __('messages.manifest.bill_of_lading') ]) }}
        <input type="hidden" name="status" id="status" placeholder="Status" class="form-control"/>
        <input type="hidden" name="total_donors_count" id="total_donors_count" placeholder="Total Donors Count" class="form-control"/>
        <input type="hidden" name="manifest_details" id="manifest_details" class="form-control" placeholder="Manifest details"/>
    </div>

</div>
<div class="row float-right">
    <div class="col-md-12 mb-6">
        {{ Form::submit(__('messages.common.save'),['class' => 'btn btn-primary me-2']) }}
        <a href="{{route('screening.manifest')}}" type="reset" class="btn btn-secondary">{{__('messages.common.discard')}}</a>
    </div>
</div>

@push('css-style')

@endpush

@push('js-scripts')
    <script>
        function ManifestGenerate(length) {
            let result = '';
            const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            const charactersLength = characters.length;
            let counter = 0;
            while (counter < length) {
                result += characters.charAt(Math.floor(Math.random() * charactersLength));
                counter += 1;
            }
            return result;
        }
        $("#btn_ManifestGenerate").click(function(){
            loaderShow()
            $("#manifest").val(ManifestGenerate(10));
            loaderShow(1)
        })

    </script>
@endpush
