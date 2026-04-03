<div class="row">
    <input type="hidden" name="rowID" id="rowID" value="{{ isset($equipment) ? $equipment->id : '' }}" />
    <div class="col-lg-3">
        @php
            use Illuminate\Support\Str;
            $equipmentName = isset($equipment) ? $equipment->name : '';
        @endphp

        <div class="mb-5">
            {{ Form::label('name', __('messages.equipment.name').':', ['class' => 'form-label required']) }}
            {{ Form::text('name', $equipmentName, ['class' => 'form-control', 'placeholder' => __('messages.equipment.name')]) }}
        </div>
    </div>

    <div class="col-lg-3">
        <div class="mb-3">
            {{ Form::label('equipment_reason', __('messages.equipment.equipment_reason').':', ['class' => 'form-label required']) }}
            {{ Form::text('equipment_reason', isset($equipment) ? $equipment->equipment_reason : null, ['class' => 'form-control ', 'placeholder' => __('messages.equipment.equipment_reason')]) }}
        </div>
    </div>

    <?php /* <div class="col-lg-3">
        <div class="mb-3">
            {{ Form::label('equipment_id', 'Equipment:', ['class' => 'form-label']) }}
            {{ Form::select('equipment_id', $equipments->pluck('name', 'id'), isset($equipment) ? $equipment->equipment_id : null, ['class' => 'form-select io-select2','data-control'=>'select2','placeholder' => 'Select Equipment']) }}
        </div>
    </div> */ ?>

    <div class="col-lg-3">
        <div class="mb-3">
            {{ Form::label('series_number', __('messages.equipment.series_number').':', ['class' => 'form-label required']) }}
            {{ Form::text('series_number', isset($equipment) ? $equipment->series_number : null, ['class' => 'form-control ', 'placeholder' => __('messages.equipment.series_number')]) }}
        </div>
    </div>

    <div class="col-lg-3">
        <div class="mb-3">
            {{ Form::label('model_number', __('messages.equipment.model_number').':', ['class' => 'form-label required']) }}
            {{ Form::text('model_number', isset($equipment) ? $equipment->model_number : null, ['class' => 'form-control ', 'placeholder' => __('messages.equipment.model_number')]) }}
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('type', __('messages.equipment.type').':', ['class' => 'form-label required']) }}
            {{ Form::select('type', $type->pluck('name', 'name'), isset($equipment) ? $equipment->type : null, ['class' => 'form-select io-select2','data-control'=>'select2','placeholder' => 'Select Equipment Type']) }}
            <!-- {{ Form::text('type', isset($equipment) ? $equipment->type : null, ['class' => 'form-control', 'placeholder' => __('messages.equipment.type'), 'required']) }} -->
        </div>
    </div>

    <div class="col-lg-3">
        <div class="mb-5">
            {{ Form::label('certification_date', 'Receipt Date:', ['class' => 'form-label required']) }}
            {{ Form::date('certification_date', isset($equipment) ? $equipment->certification_date : null, ['class' => 'form-control', 'placeholder' => __('Receipt Date')]) }}
        </div>
    </div>

    <?php /* <div class="col-lg-3">
        <div class="mb-5">
            {{ Form::label('expiration', __('messages.equipment.expiration').':', ['class' => 'form-label']) }}
            {{ Form::date('expiration', isset($equipment) ? $equipment->expiration : null, ['class' => 'form-control', 'placeholder' => __('messages.equipment.expiration')]) }}
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-3">
            {{ Form::label('assign_to', __('messages.equipment.station').':', ['class' => 'form-label']) }}
            {{ Form::select('assign_to', $users, isset($equipment) ? $equipment->assign_to : null, ['class' => 'form-select io-select2','data-control'=>'select2','placeholder' => __('messages.equipment.station')]) }}
        </div>
    </div>

    <div class="col-lg-3">
        <div class="mb-3">
            {{ Form::label('station_type', __('messages.equipment.station_type').':', ['class' => 'form-label']) }}
            {{ Form::select('station_type', $stationTypes->pluck('name', 'name'), isset($equipment) ? $equipment->station_type : null, ['class' => 'form-select io-select2','data-control'=>'select2','placeholder' => __('messages.equipment.station_type')]) }}
        </div>
    </div>

    <div class="col-lg-3">
        <div class="mb-3">
            {{ Form::label('status', __('messages.common.status').':', ['class' => 'form-label']) }}
            {{ Form::select('status', $status, isset($equipment) ? $equipment->status : null, ['class' => 'form-select io-select2','data-control'=>'select2','placeholder' => __('messages.common.status')]) }}
        </div>
    </div>

    <div class="col-lg-3">
        <div class="mb-3">
            {{ Form::label('equipment_reason', __('messages.equipment.equipment_reason').':', ['class' => 'form-label required']) }}
            {{ Form::text('equipment_reason', isset($equipment) ? $equipment->equipment_reason : null, ['class' => 'form-control ', 'placeholder' => __('messages.equipment.equipment_reason')]) }}
        </div>
    </div>*/ ?>

    <div class="col-lg-3">
        <div class="mb-3">
            {{ Form::label('document_1', __('Calibration Certificate').' 1:', ['class' => 'form-label']) }}
            {{ Form::file('document_1', ['class' => 'form-control', 'accept' => 'application/pdf,image/jpeg,image/png', 'placeholder' => __('messages.documents.upload_document')]) }}
            @if(isset($equipment->document_1) && !empty($equipment->document_1))
                <div>
                    <embed src="{{ asset('equipment/' . $equipment->document_1) }}" alt="Additional Image 1" style="max-width: 300px;">
                    <!-- <button type="button" class="btn btn-danger remove-image" data-id="document_1">Remove File</button> -->
                    <button type="button" class="btn btn-secondary" onclick="window.open('{{ asset('equipment/' . $equipment->document_1) }}','_blank')" style="height: 47px;" data-id="document_1">Open in new Tab</button>
                    <button type="button" class="btn btn-danger remove-image" data-id="document_3"><i class="fa fa-trash"></i></button>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-3">
        <div class="mb-3">
            {{ Form::label('document_2', __('Calibration Certificate').' 2:', ['class' => 'form-label']) }}
            {{ Form::file('document_2', ['class' => 'form-control', 'accept' => 'application/pdf,image/jpeg,image/png', 'placeholder' => __('messages.documents.upload_document')]) }}
            @if(isset($equipment->document_2) && !empty($equipment->document_2))
                <div>
                    <embed src="{{ asset('equipment/' . $equipment->document_2) }}" alt="Additional Image 2" style="max-width: 300px;">
                    <!-- <button type="button" class="btn btn-danger remove-image" data-id="document_2">Remove File</button> -->
                    <button type="button" class="btn btn-secondary" onclick="window.open('{{ asset('equipment/' . $equipment->document_2) }}','_blank')" style="height: 47px;" data-id="document_2">Open in new Tab</button>
                    <button type="button" class="btn btn-danger remove-image" data-id="document_3"><i class="fa fa-trash"></i></button>
                </div>
                @endif
            </div>
    </div>
    
    <div class="col-lg-3">
        <div class="mb-3">
            {{ Form::label('document_3', __('Calibration Certificate').' 3:', ['class' => 'form-label']) }}
            {{ Form::file('document_3', ['class' => 'form-control', 'accept' => 'application/pdf,image/jpeg,image/png', 'placeholder' => __('messages.documents.upload_document')]) }}
            @if(isset($equipment->document_3) && !empty($equipment->document_3))
                <div>
                    <embed src="{{ asset('equipment/' . $equipment->document_3) }}" alt="Additional Image 3" style="max-width: 300px;">
                    <button type="button" class="btn btn-secondary" onclick="window.open('{{ asset('equipment/' . $equipment->document_3) }}','_blank')" style="height: 47px;" data-id="document_3">Open in new Tab</button>
                    <button type="button" class="btn btn-danger remove-image" data-id="document_3"><i class="fa fa-trash"></i></button>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-3">
        <div class="mb-3">
            {{ Form::label('document_4', __('Calibration Certificate').' 4:', ['class' => 'form-label']) }}
            {{ Form::file('document_4', ['class' => 'form-control', 'accept' => 'application/pdf,image/jpeg,image/png', 'placeholder' => __('messages.documents.upload_document')]) }}
            @if(isset($equipment->document_4) && !empty($equipment->document_4))
                <div>
                    <embed src="{{ asset('equipment/' . $equipment->document_4) }}" alt="Additional Image 4" style="max-width: 300px;">
                    <!-- <button type="button" class="btn btn-danger remove-image" data-id="document_4">Remove File</button> -->
                    <button type="button" class="btn btn-secondary" onclick="window.open('{{ asset('equipment/' . $equipment->document_4) }}','_blank')" style="height: 47px;" data-id="document_4">Open in new Tab</button>
                    <button type="button" class="btn btn-danger remove-image" data-id="document_3"><i class="fa fa-trash"></i></button>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-3">
        <div class="mb-3">
            {{ Form::label('document_5', __('Calibration Certificate').' 5:', ['class' => 'form-label']) }}
            {{ Form::file('document_5', ['class' => 'form-control', 'accept' => 'application/pdf,image/jpeg,image/png', 'placeholder' => __('messages.documents.upload_document')]) }}
            @if(isset($equipment->document_5) && !empty($equipment->document_5))
                <div>
                    <embed src="{{ asset('equipment/' . $equipment->document_5) }}" alt="Additional Image 5" style="max-width: 300px;">
                    <!-- <button type="button" class="btn btn-danger remove-image" data-id="document_5">Remove File</button> -->
                    <button type="button" class="btn btn-secondary" onclick="window.open('{{ asset('equipment/' . $equipment->document_5) }}','_blank')" style="height: 47px;" data-id="document_5">Open in new Tab</button>
                    <button type="button" class="btn btn-danger remove-image" data-id="document_3"><i class="fa fa-trash"></i></button>
                </div>
            @endif
        </div>
    </div>

    <!-- <div class="col-lg-3">
        <div class="mb-3">
            {{ Form::label('document_6', __('Service Records').' 3:', ['class' => 'form-label']) }}
            {{ Form::file('document_6', ['class' => 'form-control', 'accept' => 'application/pdf,image/jpeg,image/png', 'placeholder' => __('messages.documents.upload_document')]) }}
            @if(isset($equipment->document_6) && !empty($equipment->document_6))
                <div>
                    <embed src="{{ asset('equipment/' . $equipment->document_6) }}" alt="Additional Image 6" style="max-width: 300px;">
                    <button type="button" class="btn btn-danger remove-image" data-id="document_6">Remove File</button>
                </div>
            @endif
        </div>
    </div>   -->

    <input type="hidden" name="fail_number" value="0" />
    <div class="d-flex">
    {{ Form::submit(__('messages.common.save'),['class' => 'btn btn-primary me-2']) }}
        <a href="{{ route('equipments.index') }}" type="reset"
           class="btn btn-secondary">{{__('messages.common.discard')}}</a>
    </div>
</div>

@push('css-style')

@endpush
@push('js-scripts')
    <script src="{{ asset('js/clinic_admin_fields.js') }}"></script>
    <script>
        $(document).ready(function() {
            const equipmentId = "{{ isset($equipment) ? $equipment->id : '' }}";
            const fields = ['name', 'equipment_reason', 'hematocrit', 'series_number', 'model_number', 'type', 'certification_date'];

            fields.forEach(field => {
                $('#' + field).on('blur', function() {
                    const value = $(this).val().trim();
                    if(value !== '' && $('#name').val() != '') {
                        ajaxCall(field, value, equipmentId);
                    }
                });
            });

            $(".popup").hide();
        $(".openpop").click(function (e) {
            alert(111);
            e.preventDefault();
            $("iframe").attr("src", $(this).attr('href'));
            $(".links").fadeOut('slow');
            $(".popup").fadeIn('slow');
        });

        $(".close").click(function () {
            $(this).parent().fadeOut("slow");
            $(".links").fadeIn("slow");
        });
        });

        $('#type').change(function() {
            var type = $('#type').val();
            if(type != '') {
                $.ajax({
                    url: '{{ route("equipment.generateEquipmentName") }}',
                    method: 'POST',
                    data: {
                        input: $('#type option:selected').text(),
                        typeId: type,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'JSON',
                    success: function(response) {
                        if(response.name != '' && response.sequence != '') {
                            $('#name').val(response.name + ' - ' + response.sequence);
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                    }
                });
            }
        });

        function ajaxCall(field, value, equipmentId) {
            $.ajax({
                url: '{{ route("updateEquipmentLogs") }}',
                method: 'POST',
                data: {
                    field: field,
                    value: value,
                    name: $('#name').val(),
                    type: $('#type').val(),
                    equipmentId: equipmentId,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'JSON',
                success: function(response) {
                    if(response.url) {
                        window.location.href = response.url;
                    }
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                }
            });
        }

        $('.remove-image').click(function() {
            $(this).text('Loading...');
            $(this).attr('disabled', true);
            var column_id = $(this).data('id');
            var editID = $('#rowID').val();

            $.ajax({
                url: '<?= route('equipment.delete-images') ?>',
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