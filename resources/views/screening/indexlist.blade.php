@extends('layouts.app')
@section('title')
    {{__('messages.donors')}}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="d-flex flex-column">
            <livewire:screening-visitor-table :stage="request()->query('stage', 15)" :records="request()->query('records', null)"  />
        </div>
    </div>
    @include('screening.add-visitor-modal')
    @include('screening.add-dummy-donor-modal')
@endsection
@push('js-scripts')

    <script>
        function saveVisitDate(id) {
            $.ajax({
                url: "{{ route('saveVisitDate') }}",
                type: 'POST',
                dataType: 'JSON',
                data: {id: id, value: $('#visit_datetime_' + id).val(), '_token' : '{{ csrf_token() }}'},
                success: function (result) {
                    if(result.statusCode == 200) {
                        location.reload();
                    }

                    // $('#visitDate_' + id).removeClass('d-none');
                    // $('#edit_' + id).removeClass('d-none');
                    // $('#visit_datetime_' + id).addClass('d-none');
                    // $('#save_' + id).addClass('d-none');
                    // $('#edit_' + id).data('value', $('#visit_datetime_' + id).val());
                },
                error: function (result) {
                    displayErrorMessage(result.responseJSON.message)
                },
            });
        }

        function editVisitDate(id) {
            $('#visitDate_' + id).addClass('d-none');
            $('#edit_' + id).addClass('d-none');
            $('#visit_datetime_' + id).removeClass('d-none');
            $('#save_' + id).removeClass('d-none');
            var val = $('#edit_' + id).data('value');
            $('#visit_datetime_' + id).val(val);
        }

        /* $(document).ready(function(){
            $(".default").datetimepicker({
                format: 'dd/mm/yyyy'
            });
        }); */
        listenClick('#addState', function () {
            $('#addStateModal').modal('show').appendTo('body')
        })

        listenClick('#adddummydonor', function () {
            $('#adddummydonorModal').modal('show').appendTo('body')
        })

        listenSubmit('#addVisitorfrom', function (e) {
            e.preventDefault()
            $.ajax({
                url: route('queue.store'),
                type: 'POST',
                data: $(this).serialize(),
                success: function (result) {
                    if (result.success) {
                        displaySuccessMessage(result.message)
                        $('#addStateModal').modal('hide')
                        livewire.emit('refresh')
                    }
                },
                error: function (result) {
                    displayErrorMessage(result.responseJSON.message)
                },
            })
        })

        listenSubmit('#addDummyDonorfrom', function (e) {
            e.preventDefault()
            $.ajax({
                url: route('random_create_donor'),
                type: 'POST',
                data: $(this).serialize(),
                success: function (result) {
                    result = JSON.parse(result)
                    // console.log(result);
                    if (result.type == 'success') {
                        displaySuccessMessage(result.message)
                        $('#adddummydonorModal').modal('hide')
                        livewire.emit('refresh')
                    }else{
                        displayErrorMessage(result.message)
                    }
                },
                error: function (result) {
                    // console.log(result);
                    displayErrorMessage(result.responseJSON.message)
                },
            })
        });

        $('.select2').select2({'width' : '100%'});
        $('#add_test_data').click(function() {
            if ($(this).prop('checked')) {
                $('.test_data_div').show();
            } else {
                $('.test_data_div').hide();
            }
        });
    </script>
@endpush