@extends('layouts.app')
@section('title')
    Payment Stage Log
@endsection
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-end mb-5">
        <h1>Payment Stage Log</h1>
        <a class="btn btn-outline-primary float-end"
           href="{{ route('screening.paymentstage',['visitId' => $visitId ]) }}">Add Payment
       </a>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="col-md-12">
                <strong>Donor Name  : </strong> {{ $donorData->first_name }} {{ $donorData->last_name }}<br/>
                <strong>Visit Date  : </strong> {{ $donorData->visit_datetime }}<br/>
                <strong>Visit Id  : </strong> {{ $visitId }}
            </div>
            <!-- <hr> -->
        </div>
            <div class="card-body">
                <table id="labResultsTable" class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Amount</th>
                            <th>Note</th>
                            <th>Payment Date</th>
                            <!-- <th>Action</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            $srno = 1;
                        @endphp 
                        @foreach($donorpaymentstagelogs as $donorpaymentstagelog)
                        <tr>
                            <td>{{$srno++}}</td>
                            <td>{{ $donorpaymentstagelog->amount }}</td>
                            <td>{{ $donorpaymentstagelog->note }}</td>
                            <td>{{ date('m/d/Y', strtotime($donorpaymentstagelog->payment_date)) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
@endsection
@push('js-scripts')
<script>
    $(document).ready(function () {
        $('#labResultsTable').DataTable();
    });
</script>
@endpush