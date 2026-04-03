@extends('layouts.app')
@section('title')
Kiosk Questions List
@endsection

@push('css-style')
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
    <style>
        .dataTables_filter {
            display:block !important;
        }
    </style>
@endpush

@section('content')
<div class="container-fluid">
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif
    @if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <div class="d-flex justify-content-between align-items-end mb-5">
        <h1>Kiosk Questions</h1>
        <a class="btn btn-outline-primary float-end"
            href="{{ route('kioskQuestions.addKioskQuestions') }}">Add Kiosk Questions
        </a>
    </div>
    <div class="card">
        <div class="card-body">
            <table id="fieldsTable" class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Input</th>
                        <th>Type</th>
                        <th>Correct Answer</th>
                        <th>Deferral</th>
                        <th>Form Group</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @php 
                    $srno = 1;
                    @endphp 
                    @foreach($fields as $field)
                    <tr>
                        <td> {{ $srno++ }} </td>
                        <td> {{ $field->input }} </td>
                        <td> {{ $field->type }} </td>
                        <td> {{ $field->correct_answer }} </td>
                        <td> {{ $field->deferral }} </td>
                        <td> 
                            <!-- {{ $field->form_group }}  -->
                            @php
                            $formGroups = explode(',', $field->form_group);
                            @endphp
                            @foreach($formGroups as $formGroup)
                                @if($formGroup == 1)
                                    First time questionnaire: Men<br>
                                @elseif($formGroup == 2)
                                    First time questionnaire: Women<br>
                                @elseif($formGroup == 3)
                                    Returning questionnaire: Men<br>
                                @elseif($formGroup == 4)
                                    Returning questionnaire: Women<br>
                                @elseif($formGroup == 5)
                                    Every 4 months thereafter: Men<br>
                                @elseif($formGroup == 6)
                                    Every 4 months thereafter: Women<br>
                                @endif
                            @endforeach
                        </td>
                        <td>
                            <a href="{{ route('kioskQuestions.editKioskQuestions', ['id' => $field->id]) }}" class="">
                            <i class="fa fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
@push('js-scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
<script>
    $(document).ready(function () {
        $('#fieldsTable').DataTable();
    });
</script>
@endpush