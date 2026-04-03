@extends('layouts.app')
@section('title')
    {{__('messages.shipments')}}
@endsection
@section('content')
    <div class="container-fluid">
        @include('flash::message')
        <div class="d-flex flex-column">
            <livewire:shipment-table/>
        </div>
    </div>

@endsection
@push('js-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>

        function deleteData(ele) {
            let questionRecordId = $(ele).data('id');
            deleteItem(route('shipment.destroy', questionRecordId), '1');
        }
        $(document).ready(function(){
            $(".default").datetimepicker({
                format: 'dd/mm/yyyy'
            });

            setTimeout(function(){
                var arg = window.location.href.slice(window.location.href.indexOf('?') + 1).split('&');
                const searchParams = new URLSearchParams(window.location.search);
                var status_val = searchParams.get('status'); // price_descending
                if (status_val !== null) {
                    $('#table-filter-is_shipment_release_done').find('option[value="' + status_val + '"]').prop('selected', true);
                }
            }, 1000);
        });

        $('.btn.btn-flex.btn-light-primary.fw-bolder').click(function(){
            $(this).parent().parent().find('ul.dropdown-menu').fadeToggle();
        });
        
    </script>
@endpush