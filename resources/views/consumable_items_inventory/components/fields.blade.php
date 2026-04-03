<div class="row">
    

    <input type="hidden" name="rowID" id="rowID" value="{{ isset($consumableItems) ? $consumableItems->id : '' }}"/>

    <div class="col-lg-6">
        <div class="mb-5">
            <!-- {{ Form::label('fields', __('messages.consumable_items.phlebotomy_fields').':', ['class' => 'form-label required']) }} -->
            {{ Form::label('fields', 'Consumable:', ['class' => 'form-label required']) }}
            
            {{ Form::select('fields', $fields->pluck('name', 'name'), isset($consumableItems) ? $consumableItems->fields : null, ['class' => 'form-select io-select2','required','data-control'=>'select2', 'required', isset($consumableItems->fields) ? 'disabled' : null, 'placeholder' => 'Consumable']) }}
        </div>
    </div>
    

    <div class="col-lg-6">
        <div class="mb-3">
            <!-- {{ Form::label('number', __('messages.consumable_items.number').':', ['class' => 'form-label required']) }} -->
            {{ Form::label('number', 'Lot Number:', ['class' => 'form-label required']) }}
            {{ Form::text('number', isset($consumableItems) ? $consumableItems->number : null, ['class' => 'form-control ', 'id' => 'number', 'required', isset($consumableItems->number) ? 'disabled' : null, 'placeholder' => 'Lot Number']) }}
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <!-- {{ Form::label('total_received', __('messages.consumable_items.total_received').':', ['class' => 'form-label required']) }} -->
            {{ Form::label('total_received', 'Quantity Received:', ['class' => 'form-label required']) }}
            {{ Form::text('total_received', isset($consumableItems) ? $consumableItems->total_received : null, ['class' => 'form-control ', 'id' => 'total_received', 'required', 'placeholder' => 'Quantity Received']) }}
        </div>
    </div>
    <div class="col-lg-3">
        <div class="mb-3">
            {{ Form::label('min_value', __('Min Value').':', ['class' => 'form-label']) }}
            {{ Form::text('min_value', isset($consumableItems) ? $consumableItems->min_value : null, ['class' => 'form-control ', 'id' => 'min_value', 'placeholder' => __('Min Value')]) }}
        </div>
    </div>
    <div class="col-lg-3">
        <div class="mb-3">
            {{ Form::label('max_value', __('Max Value').':', ['class' => 'form-label']) }}
            {{ Form::text('max_value', isset($consumableItems) ? $consumableItems->max_value : null, ['class' => 'form-control ', 'id' => 'max_value', 'placeholder' => __('Max Value')]) }}
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-6">
            {{ Form::label('note', __('Note').':', ['class' => 'form-label']) }}
            {{ Form::text('note', isset($consumableItems) ? $consumableItems->note : null, ['class' => 'form-control ', 'id' => 'note', 'placeholder' => __('Note')]) }}
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            {{ Form::label('manifest_image', __('Upload Manifest Image').':', ['class' => 'form-label required']) }}
            {{ Form::file('manifest_image', ['class' => 'form-control ', 'id' => 'manifest_image']) }}

            @if(isset($consumableItems->manifest_image))
                <div>
                    <!-- <img src="{{ asset($consumableItems->manifest_image) }}" alt="Manifest Image" style="max-width: 300px;"> -->
                    <img src="{{ asset('uploads/' . $consumableItems->manifest_image) }}" alt="Manifest Image" style="max-width: 300px;">
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-3">
            {{ Form::label('cost', __('Cost').':', ['class' => 'form-label']) }}
            {{ Form::number('cost', isset($consumableItems) ? $consumableItems->cost : null, ['class' => 'form-control ', 'id' => 'cost', 'placeholder' => __('Cost'), 'step' => 'any']) }}
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-3">
            {{ Form::label('expiry_date', __('Expiry Date').':', ['class' => 'form-label required']) }}
            {{ Form::input('date', 'expiry_date', isset($consumableItems) ? $consumableItems->expiry_date : null, ['class' => 'form-control ', 'id' => 'expiry_date', 'required', 'placeholder' => __('Expiry Date')]) }}
        </div>
    </div>

    <!-- Additional Image 1 -->
    <div class="col-lg-6">
        <div class="mb-3">
            {{ Form::label('document_1', __('Upload Additional Image 1').':', ['class' => 'form-label']) }}
            {{ Form::file('document_1', ['class' => 'form-control ', 'id' => 'document_1']) }}
            @if(isset($consumableItems->document_1) && !empty($consumableItems->document_1))
                <div>
                    <embed src="{{ asset('consumable_documents/' . $consumableItems->document_1) }}" alt="Additional Image 1" style="max-width: 300px;">
                    <button type="button" class="btn btn-danger remove-image" data-id="document_1">Remove File</button>
                </div>
            @endif
        </div>
    </div>

    <!-- Additional Image 2 -->
    <div class="col-lg-6">
        <div class="mb-3">
            {{ Form::label('document_2', __('Upload Additional Image 2').':', ['class' => 'form-label']) }}
            {{ Form::file('document_2', ['class' => 'form-control ', 'id' => 'document_2']) }}
            @if(isset($consumableItems->document_2) && !empty($consumableItems->document_2))
                <div>
                    <embed src="{{ asset('consumable_documents/' . $consumableItems->document_2) }}" alt="Additional Image 2" style="max-width: 300px;">
                    <button type="button" class="btn btn-danger remove-image" data-id="document_2">Remove File</button>
                </div>
            @endif
        </div>
    </div>

    <!-- Additional Image 3 -->
    <div class="col-lg-6">
        <div class="mb-3">
            {{ Form::label('document_3', __('Upload Additional Image 3').':', ['class' => 'form-label']) }}
            {{ Form::file('document_3', ['class' => 'form-control ', 'id' => 'document_3']) }}
            @if(isset($consumableItems->document_3) && !empty($consumableItems->document_3))
                <div>
                    <embed src="{{ asset('consumable_documents/' . $consumableItems->document_3) }}" alt="Additional Image 3" style="max-width: 300px;">
                    <button type="button" class="btn btn-danger remove-image" data-id="document_3">Remove File</button>
                </div>
            @endif
        </div>
    </div>

    <!-- Additional Image 4 -->
    <div class="col-lg-6">
        <div class="mb-3">
            {{ Form::label('document_4', __('Upload Additional Image 4').':', ['class' => 'form-label']) }}
            {{ Form::file('document_4', ['class' => 'form-control ', 'id' => 'document_4']) }}
            @if(isset($consumableItems->document_4) && !empty($consumableItems->document_4))
                <div>
                    <embed src="{{ asset('consumable_documents/' . $consumableItems->document_4) }}" alt="Additional Image 4" style="max-width: 300px;">
                    <button type="button" class="btn btn-danger remove-image" data-id="document_4">Remove File</button>
                </div>
            @endif
        </div>
    </div>

    <!-- Additional Image 5 -->
    <div class="col-lg-6">
        <div class="mb-3">
            {{ Form::label('document_5', __('Upload Additional Image 5').':', ['class' => 'form-label']) }}
            {{ Form::file('document_5', ['class' => 'form-control ', 'id' => 'document_5']) }}
            @if(isset($consumableItems->document_5) && !empty($consumableItems->document_5))
                <div>
                    <embed src="{{ asset('consumable_documents/' . $consumableItems->document_5) }}" alt="Additional Image 5" style="max-width: 300px;">
                    <button type="button" class="btn btn-danger remove-image" data-id="document_5">Remove File</button>
                </div>
            @endif
        </div>
    </div>

    <div class="d-flex">
        {{ Form::submit(__('messages.common.save'),['class' => 'btn btn-primary me-2']) }}
        <a href="{{ route('consumable-items-inventory.index') }}" type="reset" class="btn btn-secondary">{{__('messages.common.discard')}}</a>
    </div>
</div>
@push('css-style')
@endpush
@push('js-scripts')
    <script>
        $('.remove-image').click(function() {
            $(this).text('Loading...');
            $(this).attr('disabled', true);
            var column_id = $(this).data('id');
            var editID = $('#rowID').val();

            $.ajax({
                url: '<?= route('consumable-items.delete-images') ?>',
                type: 'POST',
                data: {column_id: column_id, editID: editID},
                success: function(response) {
                    if (response.status == 'success') {
                        window.location.reload();
                    } else {
                        console.error(response.message);
                    }
                },
                error: function(error) {
                    console.error(error);
                }
            });
        });
    </script>
@endpush