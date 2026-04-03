@extends('layouts.app')
@section('title')
    {{__('messages.donors')}}
@endsection
@section('content')
    <div class="container-fluid">
        @include('flash::message')
        <div class="d-flex flex-column">
            <livewire:donor-table/>
        </div>
    </div>

@endsection
@push('js-scripts')
    <script>
        function donorLogin(donorId) {
            $.ajax({
                url: "{{ route('donorLogin') }}",
                type: 'POST',
                data: { donorId: donorId, '_token': "{{ csrf_token() }}" },
                dataType: 'json',
                success: function(response) {
                    if(response.user == 1) {
                        window.location.href = '{{ route('donor_form') }}';
                    } else {
                        alert("No any active form for this user");
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error: ' + error);
                }
            });
        }

        $(document).ready(function(){
            $(".default").datetimepicker({
                format: 'dd/mm/yyyy'
            });
        });
    </script>
@endpush