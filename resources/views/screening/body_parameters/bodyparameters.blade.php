@extends('layouts.app')
@section('title')
    Body Parameters
@endsection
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
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>Body Parameters</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('screening.addbodyparameters') }}">Add Body Parameters
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="table-responsive w-100">
                    <table id="bodyparameterTable" class="table">
                        <thead>
                            <tr>
                                <th>temperature min</th>
                                <th>temperature max</th>
                                <th>systolic min</th>
                                <th>systolic max</th>
                                <th>diastolic min</th>
                                <th>diastolic max</th>
                                <th>pulse min</th>
                                <th>pulse max</th>
                                <th>man hematocrit min</th>
                                <th>man hematocrit max</th>
                                <th>woman hematocrit max</th>
                                <th>woman hematocrit min</th>
                                <th>total protein min</th>
                                <th>total protein max</th>
                                <th>weight min</th>
                                <th>weight max</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bodyparameters as $bodyparameter)
                                <tr>
                                    <td>{{ $bodyparameter->temperature_min }}</td>
                                    <td>{{ $bodyparameter->temperature_max }}</td>
                                    <td>{{ $bodyparameter->systolic_min }}</td>
                                    <td>{{ $bodyparameter->systolic_max }}</td>
                                    <td>{{ $bodyparameter->diastolic_min }}</td>
                                    <td>{{ $bodyparameter->diastolic_max }}</td>
                                    <td>{{ $bodyparameter->pulse_min }}</td>
                                    <td>{{ $bodyparameter->pulse_max }}</td>
                                    <td>{{ $bodyparameter->man_hematocrit_min }}</td>
                                    <td>{{ $bodyparameter->man_hematocrit_max }}</td>
                                    <td>{{ $bodyparameter->woman_hematocrit_max }}</td>
                                    <td>{{ $bodyparameter->woman_hematocrit_min }}</td>
                                    <td>{{ $bodyparameter->total_protein_min }}</td>
                                    <td>{{ $bodyparameter->total_protein_max }}</td>
                                    <td>{{ $bodyparameter->weight_min }}</td>
                                    <td>{{ $bodyparameter->weight_max }}</td>
                                    <td>
                                        <a href="{{ route('screening.editbodyparameters', ['id' => $bodyparameter->id]) }}" class="">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <!-- <form action="{{ route('screening.deletebodyparameters') }}" method="post" class="delete-form" style="display: inline;">
                                            @csrf
                                            @method('delete')
                                            <input type="hidden" name="id" value="{{ $bodyparameter->id }}">
                                            <button type="submit" class="btn btn-link text-danger">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form> -->
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection