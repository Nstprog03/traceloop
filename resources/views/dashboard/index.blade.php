@extends('layouts.app')
@section('title')
    {{__('messages.dashboard')}}
@endsection
@section('content')


<style>
    .card:hover {
          border: 1px solid #000;
    }
</style>
<style>
    table select{padding:4px !important;}
</style>
    <!-- <div class="container-fluid">
        <div class="d-flex flex-column">
            <div class="row">
                <div class="col-12 mb-4">
                    <div class="row">
                        <div class="col-xxl-3 col-xl-4 col-sm-6 widget">
                            <a href="#" class=" text-decoration-none">
                            <div class="bg-primary rounded-10 p-xxl-10 px-7 py-10 d-flex align-items-center justify-content-between my-3">
                                <div class="bg-cyan-300 widget-icon rounded-10 d-flex align-items-center justify-content-center">
                                    <i class="fas fa-user-md display-4 card-icon text-white"></i>
                                </div>
                                <div class="text-end text-white">
                                    <h2 class="fs-1-xxl fw-bolder text-white">0</h2>
                                    <h3 class="mb-0 fs-4 fw-light">{{__('messages.admin_dashboard.total_donars')}}</h3>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-sm-6 widget">
                            <a href="#" class="text-decoration-none">
                                <div
                                    class="bg-success rounded-10 p-xxl-10 px-7 py-10 d-flex align-items-center justify-content-between my-3">
                                    <div
                                        class="bg-green-300 widget-icon rounded-10 d-flex align-items-center justify-content-center">
                                        <i class="fas fa-hospital-user display-4 card-icon text-white hospital-user-dark-mode"></i>
                                    </div>
                                    <div class="text-end text-white">
                                        <h2 class="fs-1-xxl fw-bolder text-white">0</h2>
                                        <h3 class="mb-0 fs-4 fw-light">{{__('messages.admin_dashboard.total_visitors')}}</h3>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-sm-6 widget">
                            <a href="#" class="text-decoration-none">
                                <div
                                    class="bg-warning rounded-10 p-xxl-10 px-7 py-10 d-flex align-items-center justify-content-between my-3">
                                    <div
                                        class="bg-yellow-300 widget-icon rounded-10 d-flex align-items-center justify-content-center">
                                        <i class="fas fa-calendar-alt display-4 card-icon text-white"></i>
                                    </div>
                                    <div class="text-end text-white">
                                        <h2 class="fs-1-xxl fw-bolder text-white">0</h2>
                                        <h3 class="mb-0 fs-4 fw-light">{{__('messages.admin_dashboard.today_appointments')}}</h3>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-sm-6 widget">
                            <a href="#" class="text-decoration-none">
                                <div class="bg-info rounded-10 p-xxl-10 px-7 py-10 d-flex align-items-center justify-content-between my-3">
                                    <div class="bg-blue-300 widget-icon rounded-10 d-flex align-items-center justify-content-center">
                                        <i class="fas fa-user-injured display-4 card-icon text-white"></i>
                                    </div>
                                    <div class="text-end text-white">
                                        <h2 class="fs-1-xxl fw-bolder text-white">0</h2>
                                        <h3 class="mb-0 fs-4 fw-light">{{__('messages.admin_dashboard.today_registered')}}</h3>
                                    </div>
                                </div>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div> -->
    <!-- <div class="container mx-auto py-6">
<h1 class="text-2xl font-bold mb-4">SuperFract Sensor Simulation Dashboard</h1>
</div> -->
    <div class="container-fluid py-4" >
        <!-- <h1>CJ</h1> -->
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

        @include('flash::message')
        @if(Auth::user()->type == 13)
            <div class="row">
                <div class="col-xl-3 col-sm-6 mb-xl-4 mb-4">
                    <a href="{{ route('homebiologics') }}">
                        <div class="card">
                            <div class="card-header p-3 pt-2 text-center">
                                @if(Auth::user()->dark_mode)
                                    <!-- Use Font Awesome icon for dark mode -->
                                    <i class="fas fa-home fa-3x"></i>
                                @else
                                    <!-- Use Font Awesome icon for light mode -->
                                    <i class="fas fa-home fa-3x"></i>
                                @endif
                            </div>
                            <hr class="dark horizontal my-0">
                            <div class="card-footer p-3">
                                <h5 class="mb-0 text-center title">Home Biologics (01)</h5>
                            </div>
                        </div>
                    </a>
                </div>

            </div>
        @elseif(Auth::user()->id == 20)
            <div class="row">
                <div class="col-xl-3 col-sm-6 mb-xl-4 mb-4">
                    <a href="{{ route('patientprofile.index') }}">
                        <div class="card">
                            <div class="card-header p-3 pt-2 text-center">
                                @if(Auth::user()->dark_mode)
                                    <!-- Use Font Awesome icon for dark mode -->
                                    <i class="fas fa-user fa-3x"></i>
                                @else
                                    <!-- Use Font Awesome icon for light mode -->
                                    <i class="fas fa-user fa-3x"></i>
                                @endif
                            </div>
                            <hr class="dark horizontal my-0">
                            <div class="card-footer p-3">
                                <h5 class="mb-0 text-center title">Patient Profile (01)</h5>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-4 mb-4">
                    <a href="{{ route('patientnotes.index') }}">
                        <div class="card">
                            <div class="card-header p-3 pt-2 text-center">
                                @if(Auth::user()->dark_mode)
                                    <!-- Use Font Awesome icon for dark mode -->
                                    <i class="fas fa-sticky-note fa-3x"></i>
                                @else
                                    <!-- Use Font Awesome icon for light mode -->
                                    <i class="fas fa-sticky-note fa-3x"></i>
                                @endif
                            </div>
                            <hr class="dark horizontal my-0">
                            <div class="card-footer p-3">
                                <h5 class="mb-0 text-center title">Patient Comm Notes (02)</h5>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-4 mb-4">
                    <a href="{{ route('patientfiles.index') }}">
                        <div class="card">
                            <div class="card-header p-3 pt-2 text-center">
                                @if(Auth::user()->dark_mode)
                                    <!-- Use Font Awesome icon for dark mode -->
                                    <i class="fas fa-file-upload fa-3x"></i>
                                @else
                                    <!-- Use Font Awesome icon for light mode -->
                                    <i class="fas fa-file-upload fa-3x"></i>
                                @endif
                            </div>
                            <hr class="dark horizontal my-0">
                            <div class="card-footer p-3">
                                <h5 class="mb-0 text-center title">Patient Files (03)</h5>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        @else

            <div class="row">
                
                <div class="col-xl-3 col-sm-6 mb-xl-4 mb-4">
                    <a href="{{url('admin/queue/?stage=phlebotomy')}}">
                        <div class="card">
                            <div class="card-header p-3 pt-2 text-center">
                                @if(Auth::user()->dark_mode)
                                    <img src="{{ asset('assets') }}/image/dash/dark/03.png" alt="dash" height="100px">
                                @else
                                    <img src="{{ asset('uploads/icons/Thawing_blue.png') }}" alt="dash" height="100px">
                                @endif
                            </div>
                            <hr class="dark horizontal my-0">
                            <div class="card-footer p-3">
                                <h5 class="mb-0 text-center title">Plasma Thawing And Pre Treatment</h5>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-4 mb-4">
                    <a href="{{url('admin/queue/?stage=physical')}}">
                        <div class="card">
                            <div class="card-header p-3 pt-2 text-center">
                                <!-- <img src="{{ asset('assets') }}/image/dash/04.png" alt="dash" height="100px"> -->
                                @if(Auth::user()->dark_mode)
                                    <img src="{{ asset('assets') }}/image/dash/dark/04.png" alt="dash" height="100px">
                                @else
                                    <img src="{{ asset('uploads/icons/Fractionation.png') }}" alt="dash" height="100px">
                                @endif
                            </div>
                            <hr class="dark horizontal my-0">
                            <div class="card-footer p-3">
                                <h5 class="mb-0 text-center title">Fractions</h5>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-4 mb-4">
                    <a href="{{ route('donor.sampleList') }}">
                        <div class="card">
                            <div class="card-header p-3 pt-2 text-center">
                                <!-- <img src="{{ asset('assets') }}/image/dash/05.png" alt="dash" height="100px"> -->
                                @if(Auth::user()->dark_mode)
                                <img src="{{ asset('assets') }}/image/dash/dark/05.png" alt="dash" height="100px">
                            @else
                                <img src="{{ asset('uploads/icons/ion.png') }}" alt="dash" height="100px">
                            @endif
                            </div>
                            <hr class="dark horizontal my-0">
                            <div class="card-footer p-3">
                                <h5 class="mb-0 text-center title">Ion Exchange Purification</h5>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-4 mb-4">
                    <a href="{{ route('consumable-items-inventory.index') }}">
                        <div class="card">
                            <div class="card-header p-3 pt-2 text-center">
                                <!-- <img src="{{ asset('assets') }}/image/dash/06.png" alt="dash" height="100px"> -->
                                @if(Auth::user()->dark_mode)
                                <img src="{{ asset('assets') }}/image/dash/dark/06.png" alt="dash" height="100px">
                            @else
                                <img src="{{ asset('uploads/icons/viral.png') }}" alt="dash" height="100px">
                            @endif
                            </div>
                            <hr class="dark horizontal my-0">
                            <div class="card-footer p-3">
                                <h5 class="mb-0 text-center title">Viral Inactivation</h5>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-4 mb-4">
                    <a href="{{ route('donor.donorcollectionissueloglist') }}">
                        <div class="card">
                            <div class="card-header p-3 pt-2 text-center">
                                <!-- <img src="{{ asset('assets') }}/image/dash/07.png" alt="dash" height="100px"> -->
                                @if(Auth::user()->dark_mode)
                                <img src="{{ asset('assets') }}/image/dash/dark/07.png" alt="dash" height="100px">
                            @else
                                <img src="{{ asset('uploads/icons/polishing.png') }}" alt="dash" height="100px">
                            @endif
                            </div>
                            <hr class="dark horizontal my-0">
                            <div class="card-footer p-3">
                                <h5 class="mb-0 text-center title">Polishing</h5>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-4 mb-4">
                    <div class="card">
                        <div class="card-header p-3 pt-2 text-center">
                            <!-- <img src="{{ asset('assets') }}/image/dash/08.png" alt="dash" height="100px"> -->
                            @if(Auth::user()->dark_mode)
                                <img src="{{ asset('assets') }}/image/dash/dark/08.png" alt="dash" height="100px">
                            @else
                                <img src="{{ asset('uploads/icons/diafiltration.png') }}" alt="dash" height="100px">
                            @endif
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <h5 class="mb-0 text-center title">Concentration & Diafiltration</h5>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-4 mb-4">
                    <div class="card">
                        <div class="card-header p-3 pt-2 text-center">
                            <!-- <img src="{{ asset('assets') }}/image/dash/09.png" alt="dash" height="100px"> -->
                            @if(Auth::user()->dark_mode)
                                <img src="{{ asset('assets') }}/image/dash/dark/09.png" alt="dash" height="100px">
                            @else
                                <img src="{{ asset('uploads/icons/formulation.png') }}" alt="dash" height="100px">
                            @endif
                        </div>
                        <hr class="dark horizontal my-0">
                        <div class="card-footer p-3">
                            <h5 class="mb-0 text-center title">Formulation</h5>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-4 mb-4">
                    <a href="{{url('admin/roles')}}">
                        <div class="card">
                            <div class="card-header p-3 pt-2 text-center">
                                <!-- <img src="{{ asset('assets') }}/image/dash/10.png" alt="dash" height="100px"> -->
                                @if(Auth::user()->dark_mode)
                                    <img src="{{ asset('assets') }}/image/dash/dark/10.png" alt="dash" height="100px">
                                @else
                                    <img src="{{ asset('uploads/icons/sterile.png') }}" alt="dash" height="100px">
                                @endif
                            </div>
                            <hr class="dark horizontal my-0">
                            <div class="card-footer p-3">
                                <h5 class="mb-0 text-center title">Sterile Filtration</h5>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-sm-6 mb-xl-4 mb-4">
                    <a href="{{ route('admin.dailyreports') }}">
                        <div class="card">
                            <div class="card-header p-3 pt-2 text-center">
                                <!-- <img src="{{ asset('assets') }}/image/dash/11.png" alt="dash" height="100px"> -->
                                @if(Auth::user()->dark_mode)
                                    <img src="{{ asset('assets') }}/image/dash/dark/11.png" alt="dash" height="100px">
                                @else
                                    <img src="{{ asset('uploads/icons/fill.png') }}" alt="dash" height="100px">
                                @endif
                            </div>
                            <hr class="dark horizontal my-0">
                            <div class="card-footer p-3">
                                <h5 class="mb-0 text-center title">Thawing Icon</h5>
                            </div>
                        </div>
                    </a>
                </div>
                <?php
                    $countshipment = \App\Models\Shipment::where('is_shipment_release_done', 1)->count();
                ?>
                @if(Auth::user()->type == 8 || Auth::user()->type == 11)
                <div class="col-xl-3 col-sm-6 mb-xl-4 mb-4">
                    <a href="{{ url('admin/shipment/list') }}">
                        <div class="card">
                            <div class="card-header p-3 pt-2 text-center">
                                <!-- <img src="{{ asset('assets') }}/image/dash/11.png" alt="dash" height="100px"> -->
                                @if(Auth::user()->dark_mode)
                                <i class="fas fa-shipping-fast text-white" style="font-size: 5rem;margin: 9px 0;"></i>
                                @else
                                <i class="fas fa-shipping-fast" style="font-size: 5rem;margin: 9px 0; color: #0076D6;"></i>
                                @endif
                            </div>
                            <hr class="dark horizontal my-0">
                            <div class="card-footer p-3">
                                <h5 class="mb-0 text-center title">Shipments ({{$countshipment}})</h5>
                            </div>
                        </div>
                    </a>
                </div>
                @endif
                <div class="col-xl-3 col-sm-6 mb-xl-4 mb-4">
                    <a href="{{ route('admin.dailyreports')  }}">
                        <div class="card">
                            <div class="card-header p-3 pt-2 text-center">
                                <!-- <img src="{{ asset('assets') }}/image/dash/01.png" alt="dash" height="100px"> -->
                                @if(Auth::user()->dark_mode)
                                    <img src="{{ asset('assets') }}/image/dash/dark/11.png" alt="dash" height="100px">
                                @else
                                <img src="{{ asset('assets') }}/image/dash/11_blue.png" alt="dash" height="100px">
                                @endif
                            </div>
                            <hr class="dark horizontal my-0">
                            <div class="card-footer p-3">
                            <h5 class="mb-0 text-center title">Reports</h5>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-3 col-sm-6 mb-xl-4 mb-4">
                    <a href="{{url('admin/roles')}}">
                        <div class="card">
                            <div class="card-header p-3 pt-2 text-center">
                                <!-- <img src="{{ asset('assets') }}/image/dash/02.png" alt="dash" height="100px"> -->
                                @if(Auth::user()->dark_mode)
                                    <img src="{{ asset('assets') }}/image/dash/dark/10.png" alt="dash" height="100px">
                                @else
                                <img src="{{ asset('assets') }}/image/dash/10_blue.png" alt="dash" height="100px">
                                @endif
                            </div>
                            <hr class="dark horizontal my-0">
                            <div class="card-footer p-3">
                                <h5 class="mb-0 text-center title">Admin</h5>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="accordion" id="accordionExample">
                @if(getLogInUser()->hasRole('qa'))
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button @if(empty($consumableItems)) style="background-color:#FFC0CB" @endif class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            <h1 style="margin-bottom: 0px !important;">Consumable Items</h1>
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="d-flex flex-column">
                                <div class="">
                                    <table class="table table-striped" id="consumable_table">
                                        <thead>
                                            <tr>
                                                <th scope="col">Sr. No.</th>
                                                <th scope="col">Consumable Item Name</th>
                                                <th scope="col">Lot No</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $srno = 1;
                                            @endphp
                                            @foreach($consumableItems as $key => $consumableItem)
                                            <tr>
                                                <td>{{$srno++}}</td>
                                                <td>
                                                    @if($consumableItem->fields == 'test_1_lot_number')
                                                        Test 1
                                                    @elseif($consumableItem->fields == 'needle_lot_number')
                                                        Needle
                                                    @elseif($consumableItem->fields == 'AC_lot_number')
                                                        AC
                                                    @elseif($consumableItem->fields == 'saline_lot_number')
                                                        Saline
                                                    @elseif($consumableItem->fields == 'fenwal_kit_lot_number')
                                                        Fenwal kit
                                                    @elseif($consumableItem->fields == 'bottle_lot_number')
                                                        Bottle
                                                    @elseif($consumableItem->fields == 'refractrol_(a)_lot_number')
                                                        Refractrol (A)
                                                    @elseif($consumableItem->fields == 'refractrol_(n)_lot_number')
                                                        Refractrol (N)
                                                    @elseif($consumableItem->fields == 'refractrol_(h)_lot_number')
                                                        Refractrol (H)
                                                    @elseif($consumableItem->fields == 'hematacheck_(n)_lot_number')
                                                        Hematacheck (N)
                                                    @elseif($consumableItem->fields == 'hematacheck_(a)_lot_number')
                                                        Hematacheck (A)
                                                    @elseif($consumableItem->fields == 'hematacheck_(h)_lot_number')
                                                        Hematacheck (H)
                                                    @endif
                                                    <!-- {{$consumableItem->fields}} -->
                                                </td>
                                                <td>{{$consumableItem->number}}</td>
                                                <td>
                                                    <form action="{{ route('admin.changeconsumableitemstatus') }}" method="post" id="statusForm{{$key+1}}">
                                                        @csrf
                                                        <input type="hidden" name="consumable_item_id" value="{{ $consumableItem->id }}">
                                                        <?php /* <button type="submit" class="btn btn-success">Approve</button> */ ?>
                                                        <select class="border-0 p-0 border-0" name="status" onchange="document.getElementById('statusForm{{$key+1}}').submit();">
                                                            <option value="1" @if($consumableItem->is_use == 1) selected @endif>Approve</option>
                                                            <option value="0" @if($consumableItem->is_use == 0) selected @endif>Fail</option>
                                                        </select>
                                                    </form>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingTwo">
                        <button @if(empty($scheduleActivitiesDatas)) style="background-color:#FFC0CB" @endif class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
                            <h1 style="margin-bottom: 0px !important;">Manifest</h1>
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="d-flex flex-column">
                                <div class="table-responsive" style="box-shadow: none !important;">
                                    <table class="table table-striped" id="manifest_table">
                                        <thead>
                                            <tr>
                                                <th scope="col">Sr. No.</th>
                                                <th scope="col">Manifest Number</th>
                                                <th scope="col">Bill Of Lading</th>
                                                <!-- <th scope="col">Status</th> -->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $srno = 1;
                                            @endphp
                                            @foreach($scheduleActivitiesDatas as $scheduleActivitiesData)
                                            <tr>
                                                <td>{{$srno++}}</td>
                                                <td>{{$scheduleActivitiesData->manifest_number}}</td>
                                                <td>{{$scheduleActivitiesData->bill_of_lading}}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @if(Auth::user()->type == 6 || Auth::user()->type == 8)
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingThird">
                        <button @if(empty($spe_result)) style="background-color:#FFC0CB" @endif class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThird" aria-expanded="true" aria-controls="collapseThird">
                            <h1 style="margin-bottom: 0px !important;">SPE RESULTS REVIEW</h1>
                        </button>
                    </h2>
                    <div id="collapseThird" class="accordion-collapse collapse" aria-labelledby="headingThird" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="d-flex flex-column">
                                <div class="table-responsive" style="box-shadow: none !important;">
                                    <table class="table table-striped" id="spe_result_table">
                                        <thead>
                                            <tr>
                                                <th scope="col">Center</th>
                                                <th scope="col">Donor Number</th>
                                                <th scope="col">Unit Control Number</th>
                                                <th scope="col">Date Of Collection</th>
                                                <th scope="col">TP</th>
                                                <th scope="col">Albumin</th>
                                                <th scope="col">Alpha 1</th>
                                                <th scope="col">Alpha 2</th>
                                                <th scope="col">Beta</th>
                                                <th scope="col">Gamma</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($spe_result as $spe)
                                                <tr>
                                                    <td>SHB</td>
                                                    <td>{{ $spe['donor_name'] }}</td>
                                                    <td>{{ $spe['ucn'] }}</td>
                                                    <td>{{ $spe['date'] }}</td>
                                                    <td>{{ $spe['tp']?? null }}</td>
                                                    <td>{{ $spe['albumin'] ?? '-' }}</td>
                                                    <td>{{ $spe['alpha1'] }}</td>
                                                    <td>{{ $spe['alpha2'] }}</td>
                                                    <td>{{ $spe['beta'] }}</td>
                                                    <td>{{ $spe['gamma'] }}</td>
                                                    <td>
                                                        @if(Auth::user()->type == 6)
                                                            <select data-role-type="{{ Auth::user()->type }}" id="spe_result_{{ $spe['id'] }}" class="border-0 p-0 border-0" onchange="spe_result_change('{{ $spe['id'] }}')">
                                                                <option value="1" @if($spe['nurse_spe_status'] == 1) selected @endif>Pass</option>
                                                                <option value="0" @if($spe['nurse_spe_status'] == 0) selected @endif>Fail</option>
                                                            </select>
                                                        @endif

                                                        @if(Auth::user()->type == 8)
                                                            <select data-role-type="{{ Auth::user()->type }}" id="spe_result_{{ $spe['id'] }}" class="border-0 p-0 border-0" onchange="spe_result_change('{{ $spe['id'] }}')">
                                                                <option value="1" @if($spe['qa_spe_status'] == 1) selected @endif>Approve</option>
                                                                <option value="0" @if($spe['qa_spe_status'] == 0) selected @endif>Reject</option>
                                                            </select>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                @if(getLogInUser()->hasRole('qa'))
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingFourth">
                        <button @if(empty($issues)) style="background-color:#FFC0CB" @endif class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFourth" aria-expanded="true" aria-controls="collapseFourth">
                            <h1 style="margin-bottom: 0px !important;">Issue</h1>
                        </button>
                    </h2>
                    <div id="collapseFourth" class="accordion-collapse collapse" aria-labelledby="headingFourth" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="d-flex flex-column">
                                <div class="">
                                    <table class="table table-striped" id="issue_table">
                                        <thead>
                                            <tr>
                                                <th scope="col">Sr. No.</th>
                                                <th scope="col">Equipment</th>
                                                <th scope="col">Date</th>
                                                <th scope="col">Note</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $srno = 1;
                                            @endphp
                                            @foreach($issues as $issue)
                                            <tr>
                                                <td>{{$srno++}}</td>
                                                <td>{{$issue->equipmentsName}}</td>
                                                <td>{{ date('m/d/Y H:i:s', strtotime($issue->date)) }}</td>
                                                <td>{{$issue->note}}</td>
                                                <td>
                                                    <a href="{{ route('issue.showissuedetails', ['id' => $issue->id]) }}" title="Show Details"><i class="fas fa-eye"></i></a>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingFifth">
                        <button @if(empty($allActivities)) style="background-color:#FFC0CB" @endif class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFifth" aria-expanded="true" aria-controls="collapseFifth">
                            <h1>{{ __('messages.scheduleActivities.list_schedule_activities') }}</h1>
                        </button>
                    </h2>
                    <div id="collapseFifth" class="accordion-collapse collapse" aria-labelledby="headingFifth" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                        
                            <div class="d-flex flex-column">
                                <div class="">
                                    <!-- <form action="" method="GET">
                                        <div class="col-md-4">
                                            <div class="form-group d-flex mb-5">
                                                <input type="text" name="search" id="search" class="border-0 mr-5" placeholder="Search...">
                                                <button type="submit" class="btn btn-primary btn-md"><i class="fas fa-search fa-lg"></i></button>
                                                <a href="{{ route('admin.dashboard') }}" class="btn btn-danger"><i class="fas fa-times fa-lg"></i></a>
                                            </div>
                                        </div>
                                    </form> -->
                                    <table class="table table-striped" id="allActivity">
                                        <thead>
                                            <tr>
                                                <th scope="col">
                                                    <a href="{{ route('admin.dashboard', ['sort_column' => 'equipment_name', 'sort_direction' => ($sortColumn == 'equipment_name' && $sortDirection == 'asc') ? 'desc' : 'asc']) }}" class="sort">
                                                        <span>Alias ID </span>
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.dashboard', ['sort_column' => 'activity_name', 'sort_direction' => ($sortColumn == 'activity_name' && $sortDirection == 'asc') ? 'desc' : 'asc']) }}" class="sort">
                                                        <span>Activity Name</span>
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.dashboard', ['sort_column' => 'activity_frequency', 'sort_direction' => ($sortColumn == 'activity_frequency' && $sortDirection == 'asc') ? 'desc' : 'asc']) }}" class="sort">
                                                        <span>Activity Frequency</span>
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.dashboard', ['sort_column' => 'form_id', 'sort_direction' => ($sortColumn == 'form_id' && $sortDirection == 'asc') ? 'desc' : 'asc']) }}" class="sort">
                                                        <span>Form ID</span>
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.dashboard', ['sort_column' => 'form_name', 'sort_direction' => ($sortColumn == 'form_name' && $sortDirection == 'asc') ? 'desc' : 'asc']) }}" class="sort">
                                                        <span>Form Name</span>
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <span>Action</span>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (isset($allActivities))
                                                @foreach ($allActivities as $activity)
                                                    <tr>
                                                        <td>{{ $activity->equipment_name }}</td>
                                                        <td>{{ $activity->activity_name }}</td>
                                                        <td>{{ $activity->activity_frequency }}</td>
                                                        <td>{{ $activity->form_id }}</td>
                                                        <td>{{ $activity->form_name }}</td>
                                                        <td>
                                                            <a class="show_activity_form showScheduleActivity" data-target="#showScheduleActivityModal" href="javascript:void(0)" data-id={{$activity->id}}>
                                                                <i class="fas fa-external-link-alt fa-lg"></i>
                                                            </a>
                                                            <!-- @if ($activity->form_id) -->
                                                            <!-- <a class="show_activity_form"  href="{{ route('front.forms', ['slug' => $activity->form_id, 'activity_id' => $activity->id]) }}" target="_blank" data-id={{$activity->id}}>
                                                                <i class="fas fa-external-link-alt fa-lg"></i>
                                                            </a> -->
                                                            <!-- @else -->
                                                            <!-- <a class="show_activity_form"  target="_blank" data-id={{$activity->id}} onclick="showActivitySchedule(this)"> -->
                                                            <!-- <a class="show_activity_form showScheduleActivity" data-target="#showScheduleActivityModal" target="_blank" data-id={{$activity->id}}>
                                                                <i class="fas fa-external-link-alt fa-lg"></i>
                                                            </a>     -->
                                                            <!-- @endif -->
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                @if(getLogInUser()->hasRole('nurse') || getLogInUser()->hasRole('cmo') || getLogInUser()->hasRole('qa'))
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingSixth">
                        <button @if(empty($sample)) style="background-color:#FFC0CB" @endif class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSixth" aria-expanded="true" aria-controls="collapseSixth">
                            <h1 style="margin-bottom: 0px !important;">SPE Sample</h1>
                        </button>
                    </h2>
                    <div id="collapseSixth" class="accordion-collapse collapse" aria-labelledby="headingSixth" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="d-flex flex-column">
                                <div class="table-responsive" style="box-shadow: none !important;">
                                    <table class="table table-striped" id="spe_table">
                                        <thead>
                                            <tr>
                                                <th scope="col">Sr. No.</th>
                                                <th scope="col">Donor Name</th>
                                                <th scope="col">Donor Email</th>
                                                <th scope="col">Visitor Id</th>
                                                <th scope="col">SPE Status</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $srno = 1;
                                            @endphp
                                            @foreach($sample as $skey => $donorData)
                                            <tr>
                                                <td>{{$srno++}}</td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <?php
                                                            $data = getDonorDetails($donorData->visitId);
                                                        ?>
                                                        <div class="d-flex flex-column">
                                                            <a href="{{ (isset($donorData->id)) ? route('donor.show',$donorData->id) :'#'}}}" class="mb-1 text-decoration-none fs-6">
                                                                {{$data['name'] ?? null}}
                                                            </a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <span class="fs-6">{{ $data['email'] ?? null}}</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    {{ $donorData->visitId }}
                                                </td>
                                                <td>
                                                    <select data-id="{{ $donorData->id }}" class="border-0 spe_status" name="spe_status" id="spe_status_{{$skey}}">
                                                        <option @if($donorData->spe_status == 1) selected @endif value="1">Approved</option>
                                                        <option @if($donorData->spe_status == 2) selected @endif value="2">Rejected</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <div class="d-flex justify-content-center">
                                                        <a data-visit-id="{{ $donorData->visitId }}" href="javascript:void(0)" class="btn text-info fs-2 p-0 showSpeAction" id="showSpeAction" data-target="#showSpeActionModal" data-id="{{ $donorData->id }}">
                                                        <i class="fas fa-eye" aria-hidden="true"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                @if(getLogInUser()->hasRole('cmo') || getLogInUser()->hasRole('qa'))
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingSeven">
                        @php $isEmpty = App\Http\Livewire\SuitabilityFormTable::getIsEmptyProperty() @endphp
                        <button @if($isEmpty) style="background-color: #FFC0CB;" @endif class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="true" aria-controls="collapseSeven">
                            <h1>{{ __('messages.communication_log.communication_log') }}</h1>
                        </button>
                    </h2>
                    <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <livewire:suitability-form-table />
                        </div>
                    </div>
                </div>
                @endif
                @if(getLogInUser()->hasRole('cmo') || getLogInUser()->hasRole('nurse'))
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingEight">
                        @php $isEmpty = App\Http\Livewire\PhysicalNotesTable::getIsEmptyProperty() @endphp
                        <button @if($isEmpty) style="background-color: #FFC0CB;" @endif class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="true" aria-controls="collapseEight">
                            <h1>{{ __('messages.communication_log.communication_log') }}</h1>
                        </button>
                    </h2>
                    <div id="collapseEight" class="accordion-collapse collapse" aria-labelledby="headingEight" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <livewire:physical-notes-table />
                        </div>
                    </div>
                </div>
                @endif
                @if(getLogInUser()->hasRole('cmo') || getLogInUser()->hasRole('qa'))
                <div class="accordion-item">
                    @php $isEmpty = App\Http\Livewire\PhysicalScreeningTable::getIsEmptyProperty() @endphp
                    <h2 class="accordion-header" id="headingNine">
                        <button class="accordion-button" @if($isEmpty) style="background-color: #FFC0CB;" @endif type="button" data-bs-toggle="collapse" data-bs-target="#collapseNine" aria-expanded="true" aria-controls="collapseNine">
                            @if(getLogInUser()->hasRole('cmo'))
                                <div class="d-flex justify-content-between align-items-end mb-5 mt-3">
                                    <h1>{{ __('messages.admin_dashboard.physical_medications') }}</h1>
                                </div>
                            @endif
                            @if(getLogInUser()->hasRole('qa'))
                                <div class="d-flex justify-content-between align-items-end mb-5 mt-3">
                                    <h1>{{ __('messages.physical_screening.physical_screening_details') }}</h1>
                                </div>
                            @endif
                        </button>
                    </h2>
                    <div id="collapseNine" class="accordion-collapse collapse" aria-labelledby="headingNine" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <livewire:physical-screening-table :pageName="'physical-screening'" />
                        </div>
                    </div>
                </div>
                @endif
            </div>
        @endif
        

    </div>
    @include('dashboard.templates.templates')
    @include('dashboard.components.equipment_modal')
    @include('dashboard.physicalNotes.show_physical_notes_modal')
    @include('equipments.scheduleActivities.show_schedule_activity_modal')

    <div class="modal fade" id="showSpeActionModal" tabindex="-1" aria-modal="true" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h3><span id="">SPE Action</span></h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body" id="labresult">
                </div>

                <div class="modal-footer pt-0">
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js-scripts')
	<script type="text/javascript">
		$(document).ready(function() {
			$('#issue_table').DataTable();
			$('#allActivity').DataTable({
                "order": []
            });
			$('#manifest_table').DataTable();
			$('#consumable_table').DataTable();
			$('#spe_table').DataTable();
			$('#spe_result_table').DataTable();
		});

        $('.showSpeAction').click(function(){
            var targetModal = $(this).data('target');
            var visitId = $(this).data('visit-id');

            $.ajax({
                type: 'GET',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                data: {
                    visitId: visitId,
                },
                cache: false,
                url: route('admin.getLab'),
                beforeSend: function(){
                    loaderShow();
                },
                success: function (response) {
                    let status = '';
                    loaderShow(1);

                    if(response && response.success) {
                        var tableHTML = '<table class="table">';

                        tableHTML += '<tr>';
                        tableHTML += '<th>Type</th>';
                        tableHTML += '<th>Value</th>';
                        tableHTML += '</tr>';

                        $.each(response.data, function(index, item) {
                            tableHTML += '<tr>';
                            tableHTML += '<td>' + item.test_type + '</td>';
                            tableHTML += '<td>' + item.test_result + '</td>';
                            tableHTML += '</tr>';
                        });
                        tableHTML += '</table>';

                        $('#labresult').html(tableHTML);
                        $(targetModal).modal('show');
                    }
                },
                error: function(){
                    $(targetModal).modal('hide');
                },
            })
        });

        function initReadMore(element) {
            var content = element.html();
            var maxLength = 100;
            console.log('content',content);
            if (content.length > maxLength) {
                var shortContent = content.substring(0, maxLength);
                var longContent = content.substring(maxLength);

                element.html(shortContent + '<span class="read-more-content">' + longContent + '</span>' + '<br><a href="#" class="read-more-link">Read more</a>');

                var readMoreLink = element.find('.read-more-link');
                var readMoreContent = element.find('.read-more-content');

                readMoreContent.hide();

                readMoreLink.click(function (e) {
                    e.preventDefault();
                    readMoreContent.slideToggle();
                    readMoreLink.text(function () {
                        return readMoreContent.is(":visible") ? "Read less" : "Read more";
                    });

                    if (readMoreContent.is(":visible")) {
                        // Scroll to the expanded content
                        $('html, body').animate({
                            scrollTop: element.offset().top
                        }, 500);
                    }
                });
            }
        }

        function showActivitySchedule(data) {
            var id = $(data).attr('data-id');
            $('#schedule_activity_id').val(id);
            $.ajax({
                type: 'GET',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                data: {
                    schedule_activity_id: id,
                },
                cache: false,
                url: route('equipment.scheduleActivity'),
                beforeSend: function(){
                    loaderShow()
                },
                success: function (response) {
                    let status = '';
                    loaderShow(1);
                    if(response && response.success) {
                        if(response.data) {
                            let manifestsId = response.data.schedule_activities.manifests_id;

                            if (response.data.schedule_activities.manifests_id == '' || response.data.schedule_activities.manifests_id == null) {
                                $('#activityName').text(response.data.schedule_activities.activity_name);
                                $('#showScheduleActivityModal #equipmentName').text(response.data.schedule_activities.equipements.name);
                                $('#activityFrequency').text(response.data.schedule_activities.activity_frequency);
                                $('#whatDoNext').text(response.data.schedule_activities.what_do_next);

                                if(response.data.lastCompleted != null && response.data.lastCompleted != '') {
                                    $('#lastCompleted').html(response.data.lastCompleted.lastCompleted);
                                    initReadMore($('#lastCompleted'));
                                }
                                $('#frequencyDateTime').text(response.data.schedule_activities.frequency_date_time);
                                $('#frequencyTime').text(response.data.schedule_activities.frequency_time);
                                $('#form').text(response.data.schedule_activities.forms?.form_name);
                                $('#notes').val(response.data.schedule_activities.notes);
                                $('#activity_reason').html(response.data.schedule_activities.activity_reason);
                                if(response.data.schedule_activities.activity_status == 1 || response.data.schedule_activities.activity_status == '1') {
                                    status = 'Pass';
                                } else {
                                    status = 'Fail';
                                }
                                // console.log("if");

                                // $('#activity_status_popup').val(response.data.schedule_activities.activity_status);
                                $('#equipment_id').val(response.data.schedule_activities.equipements.id);
                                $('#activities_result_type').val(response.data.schedule_activities.activities_result_type);

                                let activityStatus = response.data.schedule_activities.activity_status;

                                if (response.data && response.data.schedule_activities_log) {
                                    let activityLogData = response.data.schedule_activities_log;

                                    // Call the function with both sets of data
                                    populateActivityLogTable(activityLogData, activityStatus);

                                    const latestActivityLog = response.data.schedule_activities_log[0];

                                    if (latestActivityLog) {
                                        if (latestActivityLog.activity_status_popup != undefined) {
                                            $('#activity_status_popup').val(response.data.schedule_activities.activity_status_popup);
                                        }
                                        if (latestActivityLog.value_range != undefined) {
                                            $('#value_range').val(latestActivityLog.value_range);
                                        }
                                    }
                                }

                                var consumableItemsDropdown = $('#consumable_items');
                                consumableItemsDropdown.empty(); // Clear previous options

                                // Add a default option
                                consumableItemsDropdown.append('<option value="">Select Consumable Item</option>');

                                // Loop through consumableItems data and add options
                                $.each(response.data.consumableItems, function (index, consumableItem) {
                                    var mappedName = response.data.consumableItemsMapping[consumableItem.fields];
                                    var displayName = mappedName + ' (Lot # ' + consumableItem.number + ')';
                                    consumableItemsDropdown.append('<option value="' + consumableItem.id + '">' + displayName + '</option>');
                                });



                                // return false;
                                $('#activity_status').html(status);
                                let additionalEquipIds = response.data.schedule_activities.additionalequip;
                                $.ajax({
                                    type: 'GET',
                                    dataType: 'json',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                                    },
                                    data: {
                                        schedule_activity_id: id,
                                        equipment_ids: additionalEquipIds,
                                        fetch_additional_equip: true, // Add a parameter to indicate fetching additional equipment
                                    },
                                    cache: false,
                                    url: route('equipment.additionalEquip'),
                                    success: function (equipResponse) {
                                        if (equipResponse && equipResponse.success) {
                                            let additionalEquipList = $('#additionalEquipList');
                                            additionalEquipList.empty(); // Clear existing content

                                            if (equipResponse.data && equipResponse.data.additional_equip) {
                                                let additionalEquip = equipResponse.data.additional_equip;
                                                let equipNames = additionalEquip.map(equip => equip.name); // Extract equipment names
                                                let commaSeparatedList = equipNames.join(', '); // Create comma-separated list

                                                // Display the comma-separated list in the specified div
                                                additionalEquipList.text(commaSeparatedList);
                                            } else {
                                                additionalEquipList.text('No additional equipment available');
                                            }
                                        }
                                    },
                                    error: function (xhr, status, error) {
                                        console.error('Additional Equipment AJAX Error:', error);
                                    },
                                });

                                let activitiesResultType = response.data.schedule_activities.activities_result_type;

                                if (activitiesResultType === 1 || activitiesResultType === 2) {
                                    // If activities_result_type is 1, show the value_range field and hide activity_status_popup field
                                    $('#valueRangeDiv').show();
                                    $('#statusDiv').hide();
                                } else if (activitiesResultType === 0) {
                                    // If activities_result_type is 0, show the activity_status_popup field and hide value_range field
                                    $('#valueRangeDiv').hide();
                                    $('#statusDiv').show();
                                }
                            }
                            else{
                                $('#activity_reason').html(response.data.schedule_activities.activity_name);
                                $('#manifest_id').val(manifestsId);
                                $('#bill_of_lading').text(response.data.schedule_activities.notes);
                            }

                            // let manifestsId = response.data.schedule_activities.manifests_id;
                            // console.log("CJ");
                            // Check the value of manifestsId and show/hide rows accordingly
                            if (manifestsId) {
                                // console.log("CJ");
                                // Show the row for Activity Reason and hide other rows
                                $('#equipmentName_row').hide();
                                $('#activityFrequency_row').hide();
                                $('#frequencyDateTime_row').hide();
                                $('#frequencyTime_row').hide();
                                $('#whatDoNext_row').hide();
                                $('#lastCompleted_row').hide();
                                $('#form_row').hide();
                                $('#activity_status_row').hide();
                                $('#consumableItemsDiv').hide();
                                $('#additionalEquipListDiv').hide();
                                $('#pastDateTimeDiv').hide();
                                $('#schedule_timeDiv').hide();
                                $('#statusDiv').hide();
                                $('#mark-as-completed-btn').hide();
                                $('.ready-to-ship-btn').show();
                                // ... hide other rows as needed
                            }


                            $('#showScheduleActivityModal').modal('show').appendTo('body');
                        }
                    }
                    // if(response && response.success) {
                    //     if(response.data) {
                    //         $('#activityName').text(response.data.activity_name);
                    //         $('#equipmentName').text(response.data.equipements.name);
                    //         $('#activityFrequency').text(response.data.activity_frequency);
                    //         $('#whatDoNext').text(response.data.what_do_next);
                    //         $('#lastCompleted').html(response.data.last_completed);
                    //         initReadMore($('#lastCompleted'));
                    //         $('#frequencyDateTime').text(response.data.frequency_date_time);
                    //         $('#frequencyTime').text(response.data.frequency_time);
                    //         $('#form').text(response.data.forms?.form_name ? response.data.forms?.form_name : '-');
                    //         $('#notes').val(response.data.notes);
                    //         $('#activity_reason').html(response.data.activity_reason);
                    //         if(response.data.activity_status == 1 || response.data.activity_status == '1') {
                    //             status = 'Pass';
                    //         } else {
                    //             status = 'Fail';
                    //         }
                    //         $('#activity_status').html(status);
                    //         $('#showScheduleActivityModal').modal('show').appendTo('body');

                    //     }
                    // }
                },
                error: function(){
                    $('#showScheduleActivityModal').modal('hide');
                },
            })
        }

        function getActivityLabel(activityType) {
            switch (activityType) {
                case 1:
                    return 'Store';
                case 2:
                    return 'Edit';
                case 3:
                    return 'Mark as Completed';
                default:
                    return 'Unknown';
            }
        }

        function formatDate(dateTime) {
            if (!dateTime) return '';

            let formattedDate = new Date(dateTime);
            let options = {
                year: 'numeric',
                month: '2-digit',
                day: '2-digit',
                hour: 'numeric',
                minute: 'numeric',
            };

            return formattedDate.toLocaleString('en-US', options);
        }

        function populateActivityLogTable(logData, activityStatus) {
            console.log(logData);
            // console.log(activityStatus);
            let tableHTML = '<table class="table table-striped">';
            tableHTML += '<thead><tr><th>Created Date</th><th>Notes</th><th>Activity Type</th><th>Consumable Items</th><th>Activity Status</th><th>Value Range</th></tr></thead>';
            tableHTML += '<tbody>';

            logData.forEach(function(log) {

                if(log.consumable_items_name==='needle_lot_number'){
                    log.consumable_items_name = "Needle";
                }else if(log.consumable_items_name==='AC_lot_number'){
                    log.consumable_items_name = "AC";
                }else if(log.consumable_items_name==='saline_lot_number'){
                    log.consumable_items_name = "Saline";
                }else if(log.consumable_items_name==='fenwal_kit_lot_number'){
                    log.consumable_items_name = "Fenwal kit";
                }else if(log.consumable_items_name==='bottle_lot_number'){
                    log.consumable_items_name = "Bottle";
                }
                //console.log(log.consumable_items_name);
                tableHTML += '<tr>';
                // tableHTML += '<td>' + formatDate(log.created_at) + '</td>'; // Format the date here
                tableHTML += '<td>' + (log.pastDate ? formatDate(log.pastDate) : formatDate(log.created_at)) + '</td>';

                // tableHTML += '<td>' + log.notes + '</td>';
                tableHTML += '<td>' + (log.notes ? log.notes : '--') + '</td>';
                tableHTML += '<td>' + getActivityLabel(log.activity_type) + '</td>';
                tableHTML += '<td>' + log.consumable_items_name + '</td>';
                // tableHTML += '<td>' + log.activity_status_popup + '</td>';
                if (log.activity_status_popup === 0) {
                    tableHTML += '<td>Fail</td>';
                } else if (log.activity_status_popup === 1) {
                    tableHTML += '<td>Pass</td>';
                } else {
                    tableHTML += '<td>--</td>'; // Display '--' for null or other values
                }
                // tableHTML += '<td>' + log.value_range + '</td>';
                tableHTML += '<td>' + (log.value_range ? log.value_range : '--') + '</td>';
                tableHTML += '</tr>';
            });

            tableHTML += '</tbody></table>';

            $('#activityLogTable').html(tableHTML);
        }

        listenClick('#mark-as-completed-btn', function (event) {
            $.ajax({
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                data: $('#showScheduleActivityForm').serialize(),
                cache: false,
                url: route('dashboard.front.forms.submit'),
                success: function (response) {
                    if(response && response.status) {
                        if(response.status) {
                            $('#showScheduleActivityModal').modal('hide');
                        }
                        displaySuccessMessage(response.message);
                    }
                },
                error: function(){
                    $('#showScheduleActivityModal').modal('hide');
                },
            })
        });

        $('.spe_status').change(function() {
            $.ajax({
                type: 'POST',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                data: {data: $(this).val(), id: $(this).data('id')},
                cache: false,
                url: route('admin.changespeStatus'),
                success: function (response) {
                    if(response && response.status) {
                        // displaySuccessMessage(response.message);
                    }
                },
                error: function(){
                    // $('#showScheduleActivityModal').modal('hide');
                },
            });
        });

        function spe_result_change(id) {
            $.ajax({
                type: 'POST',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                data: {role: $('#spe_result_' + id).data('role-type'), id: id, value: $('#spe_result_' + id).val()},
                url: route('admin.changespeResultStatus'),
                success: function (response) {
                    location.reload();
                },
                error: function(){
                },
            });
        }

        function showInfo() {

        }

        $('.showScheduleActivity').click(function () {
            $("#activities_result_type").val('');
            $("#consumable_item_id").val('');
            $("#value_range").val('');
            var itemId = $(this).data('id');
            $('#schedule_activity_id').val(itemId);

            $.ajax({
                type: 'GET',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                data: {
                    schedule_activity_id: itemId,
                },
                cache: false,
                url: route('equipment.scheduleActivity'),
                success: function (response) {
                    let status = '';
                    if(response && response.success) {
                        if(response.data) {
                            let manifestsId = response.data.schedule_activities.manifests_id;
                            if (response.data.schedule_activities.manifests_id == '' || response.data.schedule_activities.manifests_id == null) {
                                $('#activityName').text(response.data.schedule_activities.activity_name);
                                if (response && response.data && response.data.schedule_activities && response.data.schedule_activities.equipmentName) {
                                    $('#equipmentName_row #equipmentName').text(response.data.schedule_activities.equipmentName);
                                }
                                if (response && response.data && response.data.schedule_activities && response.data.schedule_activities.equipements && response.data.schedule_activities.equipements.fail_number) {
                                    $('#equipment_fail_count').text(response.data.schedule_activities.equipements.fail_number);
                                }

                                $('#activityFrequency').text(response.data.schedule_activities.activity_frequency);
                                $('#whatDoNext').text(response.data.schedule_activities.what_do_next);
                                $('#lastCompleted').html(response.data.schedule_activities.last_completed);
                                initReadMore($('#lastCompleted'));
                                $('#frequencyDateTime').text(response.data.schedule_activities.frequency_date_time);
                                $('#frequencyTime').text(response.data.schedule_activities.frequency_time);
                                $('#form').text(response.data.schedule_activities.forms?.form_name);
                                $('#task').text(response.data.schedule_activities.taskName);
                                $('#notes').val(response.data.schedule_activities.notes);
                                $('#activity_reason').html(response.data.schedule_activities.activity_reason);
                                if(response.data.schedule_activities.activity_status == 1 || response.data.schedule_activities.activity_status == '1') {
                                    status = 'Pass';
                                } else {
                                    status = 'Fail';
                                }

                                // $('#activity_status_popup').val(response.data.schedule_activities.activity_status);
                                if (response && response.data && response.data.schedule_activities && response.data.schedule_activities.equipements && response.data.schedule_activities.equipements.id) {
                                    $('#equipment_id').val(response.data.schedule_activities.equipements.id);
                                }

                                $('#activities_result_type').val(response.data.schedule_activities.activities_result_type);
                                let activityStatus = response.data.schedule_activities.activity_status;

                                if (response.data && response.data.schedule_activities_log) {
                                    let activityLogData = response.data.schedule_activities_log;
                                    // Call the function with both sets of data
                                    populateActivityLogTable(activityLogData, activityStatus);

                                    const latestActivityLog = response.data.schedule_activities_log[0];

                                    if (latestActivityLog) {
                                        if (latestActivityLog.activity_status_popup != undefined) {
                                            $('#activity_status_popup').val(response.data.schedule_activities.activity_status_popup);
                                        }
                                        if (latestActivityLog.value_range != undefined) {
                                            $('#value_range').val(latestActivityLog.value_range);
                                        }
                                    }
                                }

                                var consumableItemsDropdown = $('#consumable_items');
                                consumableItemsDropdown.empty(); // Clear previous options

                                // Add a default option
                                consumableItemsDropdown.append('<option value="">Select Consumable Item</option>');

                                // Loop through consumableItems data and add options
                                $.each(response.data.consumableItems, function (index, consumableItem) {
                                    var isRefractrol = false;
                                    var mappedName = response.data.consumableItemsMapping[consumableItem.fields];
                                    var sublot_no = (consumableItem.sublot_number ?? 0);
                                    if(consumableItem.fields == 'refractrol_(n)_lot_number' || consumableItem.fields == 'refractrol_(a)_lot_number' || consumableItem.fields == 'refractrol_(h)_lot_number' || consumableItem.fields == 'hematacheck_(a)_lot_number' || consumableItem.fields == 'hematacheck_(n)_lot_number' || consumableItem.fields == 'hematacheck_(h)_lot_number') {
                                        isRefractrol = true;
                                        if(sublot_no == 0) {
                                            sublot = '(No Sublot Found)';
                                        } else {
                                            date = consumableItem.sublot_expire_date ?? '';
                                            if(date != '') {
                                                sublot = '(Sublot #' + (consumableItem.sublot_number ?? 0) + ', Expire Date: ' + formatDateToMDY(date) + ')';
                                            }
                                        }
                                    } else {
                                        sublot = '';
                                    }

                                    var displayName = mappedName + ' (Lot # ' + consumableItem.number + ') ' + sublot;

                                    if (consumableItem.fields === 'refractrol_(n)_lot_number' ||
                                        consumableItem.fields === 'refractrol_(a)_lot_number' ||
                                        consumableItem.fields === 'refractrol_(h)_lot_number' || consumableItem.fields === 'hematacheck_(a)_lot_number' || consumableItem.fields === 'hematacheck_(n)_lot_number' || consumableItem.fields === 'hematacheck_(h)_lot_number') {

                                        if (consumableItem.in_use == '1' && consumableItem.sublot_open == '1') {
                                            consumableItemsDropdown.append('<option data-refractrol="' + isRefractrol + '" data-min="' + consumableItem.min_value + '" data-max="' + consumableItem.max_value + '" value="' + consumableItem.id + '">' + displayName + '</option>');
                                        }
                                    } else {
                                        consumableItemsDropdown.append('<option data-refractrol="' + isRefractrol + '" data-min="' + consumableItem.min_value + '" data-max="' + consumableItem.max_value + '" value="' + consumableItem.id + '">' + displayName + '</option>');
                                    }
                                });

                                $('#activity_status').html(status);
                                let additionalEquipIds = response.data.schedule_activities.additionalequip;
                                $.ajax({
                                    type: 'GET',
                                    dataType: 'json',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                                    },
                                    data: {
                                        schedule_activity_id: itemId,
                                        equipment_ids: additionalEquipIds,
                                        fetch_additional_equip: true,
                                    },
                                    cache: false,
                                    url: route('equipment.additionalEquip'),
                                    success: function (equipResponse) {
                                        if (equipResponse && equipResponse.success) {
                                            let additionalEquipList = $('#additionalEquipList');
                                            additionalEquipList.empty(); // Clear existing content

                                            if (equipResponse.data && equipResponse.data.additional_equip) {
                                                let additionalEquip = equipResponse.data.additional_equip;
                                                let equipNames = additionalEquip.map(equip => equip.name);
                                                let commaSeparatedList = equipNames.join(', ');
                                                additionalEquipList.text(commaSeparatedList);
                                            } else {
                                                additionalEquipList.text('No additional equipment available');
                                            }
                                        }
                                    },
                                    error: function (xhr, status, error) {
                                        console.error('Additional Equipment AJAX Error:', error);
                                    },
                                });

                                let activitiesResultType = response.data.schedule_activities.activities_result_type;

                                if (activitiesResultType === 1 || activitiesResultType === 2) {
                                    $('#valueRangeDiv').show();
                                    $('#statusDiv').hide();
                                } else if (activitiesResultType === 0) {
                                    $('#valueRangeDiv').hide();
                                    $('#statusDiv').show();
                                }
                            }
                            else{
                                $('#activity_reason').html(response.data.schedule_activities.activity_name);
                                $('#manifest_id').val(manifestsId);
                                $('#bill_of_lading').text(response.data.schedule_activities.notes);
                            }

                            // let manifestsId = response.data.schedule_activities.manifests_id;
                            // Check the value of manifestsId and show/hide rows accordingly
                            if (manifestsId) {
                                $('#equipmentName_row').hide();
                                $('#activityFrequency_row').hide();
                                $('#frequencyDateTime_row').hide();
                                $('#frequencyTime_row').hide();
                                $('#whatDoNext_row').hide();
                                $('#lastCompleted_row').hide();
                                $('#form_row').hide();
                                $('#activity_status_row').hide();
                                $('#consumableItemsDiv').hide();
                                $('#additionalEquipListDiv').hide();
                                $('#pastDateTimeDiv').hide();
                                $('#schedule_timeDiv').hide();
                                $('#statusDiv').hide();
                                $('#mark-as-completed-btn').hide();
                                $('.ready-to-ship-btn').show();
                            }
                            $('#showScheduleActivityModal').modal('show').appendTo('body');
                        }
                    }
                },
                // error: function(){
                //     $('#showScheduleActivityModal').modal('hide');
                // },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    $('#showScheduleActivityModal').modal('hide');
                },
            })
        });

        function formatDateToMDY(dateString) {
            // Create a Date object from the input string
            var date = new Date(dateString);

            // Extract month, day, and year
            var month = date.getMonth() + 1; // Months are 0-based, so we add 1
            var day = date.getDate();
            var year = date.getFullYear();

            // Format month and day with leading zeros if needed
            var formattedMonth = month < 10 ? '0' + month : month;
            var formattedDay = day < 10 ? '0' + day : day;

            // Return the formatted date in m/d/Y format
            return formattedMonth + '/' + formattedDay + '/' + year;
        }

        function initReadMore(element) {
            var content = element.html();
            var maxLength = 100;

            if (content.length > maxLength) {
                var shortContent = content.substring(0, maxLength);
                var longContent = content.substring(maxLength);

                element.html(shortContent + '<span class="read-more-content">' + longContent + '</span>' + '<br><a href="#" class="read-more-link">Read more</a>');

                var readMoreLink = element.find('.read-more-link');
                var readMoreContent = element.find('.read-more-content');

                readMoreContent.hide();

                readMoreLink.click(function (e) {
                    e.preventDefault();
                    readMoreContent.slideToggle();
                    readMoreLink.text(function () {
                        return readMoreContent.is(":visible") ? "Read less" : "Read more";
                    });

                    if (readMoreContent.is(":visible")) {
                        // Scroll to the expanded content
                        $('html, body').animate({
                            scrollTop: element.offset().top
                        }, 500);
                    }
                });
            }
        }
    </script>
    <script src="{{ asset('js/clinic_admin_dashboard.js') }}"></script>
    <script src="{{ asset('js/clinic_admin_physical_communication_log.js') }}"></script>
@endpush

@push('css-style')
<style>
    .card-header {
        display: flex !important;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
    }
    img {
        background: white;
    }
</style>
@endpush