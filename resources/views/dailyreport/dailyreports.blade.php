@extends('layouts.app')
@section('title')
    Daily Reports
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
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>Daily Reports</h1>
            <!-- <a class="btn btn-outline-primary float-end"
               href="{{ route('issue.addissuetype') }}">Add Issue Type
           </a> -->
        </div>
        <div class="row">
            <div class="col-xl-3 col-sm-6 mb-xl-4 mb-4">
                <a href="{{url('admin/queue/?records=today')}}">
                    <div class="card">
                        <div class="card-header p-3 pt-2 text-center" style="align-self:center;">
                            <i class="fas fa-users fa-4x"></i>
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <h5 class="mb-0 text-center title">Donors Left in Center Report</h5>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6 mb-xl-4 mb-4">
                <a href="{{route('donor.inventory.createcase')}}">
                    <div class="card">
                        <div class="card-header p-3 pt-2 text-center" style="align-self:center;">
                            <i class="fas fa-cogs fa-4x"></i>
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <h5 class="mb-0 text-center title">Loose Unit Report</h5>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6 mb-xl-4 mb-4">
                <a href="{{url('admin/queue/?records=today&stage=payment')}}">
                    <div class="card">
                        <div class="card-header p-3 pt-2 text-center" style="align-self:center;">
                            <i class="fas fa-money-bill-alt fa-4x"></i>
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <h5 class="mb-0 text-center title">Daily Payment Report</h5>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6 mb-xl-4 mb-4">
                <a href="{{route('queue.donor_times_show')}}">
                    <div class="card">
                        <div class="card-header p-3 pt-2 text-center" style="align-self:center;">
                            <i class="fas fa-clock fa-4x"></i>
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <h5 class="mb-0 text-center title">Processing Times Details Report</h5>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6 mb-xl-4 mb-4">
                <a href="{{route('waste_units_show')}}">
                    <div class="card">
                        <div class="card-header p-3 pt-2 text-center" style="align-self:center;">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="height: 70px;"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M9 21H15M9 21V16M9 21H3.6C3.26863 21 3 20.7314 3 20.4V16.6C3 16.2686 3.26863 16 3.6 16H9M15 21V9M15 21H20.4C20.7314 21 21 20.7314 21 20.4V3.6C21 3.26863 20.7314 3 20.4 3H15.6C15.2686 3 15 3.26863 15 3.6V9M15 9H9.6C9.26863 9 9 9.26863 9 9.6V16" stroke="currentcolor" stroke-width="1.5"></path> </g></svg>    
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <h5 class="mb-0 text-center title">Destroyed Unit Report</h5>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6 mb-xl-4 mb-4">
                <a href="{{route('queue.donor_times_show')}}?last_donor=1">
                    <div class="card">
                        <div class="card-header p-3 pt-2 text-center" style="align-self:center;">
                            <i class="fas fa-user-plus fa-4x"></i>
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <h5 class="mb-0 text-center title">Last New Donor Creation Timestamp Report</h5>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6 mb-xl-4 mb-4">
                <div class="card">
                    <div class="card-header p-3 pt-2 text-center" style="align-self:center;">
                        <i class="fas fa-notes-medical fa-4x"></i>
                    </div>
                    <hr class="dark horizontal my-0">
                    <div class="card-footer p-3">
                        <h5 class="mb-0 text-center title">Underdraw Report and Number of Sticks Performed by Phlebotomist</h5>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 mb-xl-4 mb-4">
                <div class="card">
                    <div class="card-header p-3 pt-2 text-center" style="align-self:center;">
                        <i class="fas fa-calendar-times fa-4x"></i>
                    </div>
                    <hr class="dark horizontal my-0">
                    <div class="card-footer p-3">
                        <h5 class="mb-0 text-center title">&gt; 30 Day Old Unit Report</h5>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 mb-xl-4 mb-4">
                <div class="card">
                    <div class="card-header p-3 pt-2 text-center" style="align-self:center;">
                        <i class="fas fa-chart-pie fa-4x"></i>
                    </div>
                    <hr class="dark horizontal my-0">
                    <div class="card-footer p-3">
                        <h5 class="mb-0 text-center title">Center Summary Report – Snapshot</h5>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection
@push('js-scripts')
    
@endpush