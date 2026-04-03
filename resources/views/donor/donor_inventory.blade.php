@extends('layouts.app')
@section('title')
    {{__('messages.donor.donor_inventory')}}
@endsection
@push('css-style')
    <style>
        .sort {
            color: #6a757d !important;
        }
    </style>
@endpush
@section('content')
    <div class="container-fluid">
        @include('flash::message')
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>{{ __('messages.donor.donor_inventory') }}</h1>
        </div>
        <div class="d-flex flex-column">
            <div class="col-md-12">
                <div class="form-group d-flex mb-5 rg">
                    <a class="btn btn-primary float-end" href="{{ route('donor.inventory.createcase') }}">Movement</a>
                    <a  type="button" href="{{ route('shipment') }}" class="btn btn-primary float-end" id="addScanSample" style="margin-left: 10px;">Shipments</a>
                </div>
            </div>
            <livewire:donor-inventory-table/>
        </div>
    </div>
@endsection
@push('js-scripts')
    <script src="{{ asset('js/clinic_admin_scan_sample.js') }}"></script>

    <script>
        $(document).ready(function(){
            $(".default").datetimepicker({
                format: 'dd/mm/yyyy'
            });

            var table = $('#example').DataTable({
                "columnDefs": [
                    { "orderable": false, "targets": [5, 6] } // Make the 6th and 7th columns non-sortable
                ],
                "searching": true
            });

            // Apply the search for each column
            /* $('table tfoot th').each(function (i) {
                $('input', this).on('keyup change', function () {
                    if (table.column(i).search() !== this.value) {
                        table.column(i).search(this.value).draw();
                    }
                });
            });

            $(table.table().container()).on('keyup', 'tfoot input, thead input', function () {
                table.column($(this).data('index')).search(this.value).draw();
            });

            var tfootClone = $('table tfoot').clone();
                tfootClone.find('tr').appendTo('table thead');*/
            }); 

            function changeHold(values, id) {
                if (values.is(':checked')) {
                    $.ajax({
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                        url: "{{ route('changeHold') }}",
                        data: {
                            _token: '{{ csrf_token() }}',
                            id: id,
                        },
                        success: function(response) {
                            location.reload();
                        },
                        error: function(xhr, status, error) {
                            console.error('Error:', status, error);
                        }
                    });
                } else {
                    // Show SweetAlert2 input dialog for note
                    Swal.fire({
                        title: 'Add a note',
                        input: 'textarea',
                        inputPlaceholder: 'Type your note here',
                        showCancelButton: true,
                        confirmButtonText: 'Submit',
                        cancelButtonText: 'Cancel',
                        inputValidator: (value) => {
                            if (!value) {
                                return 'You need to write something!'
                            }
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // User entered a note, proceed with AJAX call
                            $.ajax({
                                type: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                },
                                url: "{{ route('changeHold') }}",
                                data: {
                                    _token: '{{ csrf_token() }}',
                                    id: id,
                                    note: result.value, // Add the note to the data sent
                                },
                                success: function(response) {
                                    location.reload();
                                },
                                error: function(xhr, status, error) {
                                    console.error('Error:', status, error);
                                }
                            });
                        } else {
                            // User cancelled the input
                            console.log('User cancelled the operation.');
                        }
                    });
                }
            }
    </script>
@endpush