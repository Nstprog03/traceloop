@extends('layouts.app')
@section('title')
    {{__('messages.shipments')}}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="d-flex flex-column">
            <livewire:shipment-list/>
        </div>
    </div>

@endsection
@push('js-scripts')
    <script>
        $(document).ready(function(){
            $(".default").datetimepicker({
                format: 'dd/mm/yyyy'
            });
        });

    </script>
@endpush