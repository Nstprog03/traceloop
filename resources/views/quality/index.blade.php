@extends('layouts.app')
@section('title')
    {{__('messages.qualities')}}
@endsection
@section('content')
    <div class="container-fluid">
        @include('flash::message')
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>@yield('title')</h1>
        </div>

        <div class="col-12">
            @include('layouts.errors')
        </div>
        <div class="card">
            <div class="card-body">
                <table class="table">
                    <tbody>
                        <tr>
                            <th colspan="2">Minor Deviations:</th>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Major Deviations</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>UTRFL Issues</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Equipment QCs</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Failed Test Results mostly SPEs</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Daily Deferrals</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Donor Comments notes of deferrals</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Equipment Validations</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Janitorial Daily Cleaning</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Defective Supply Log</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Freezer and Fridge Temperature</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>SPE Results for 14 day SPE review Status</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Sample Shipment Verification</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Waste Shipment Release</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Critical Supplies Release</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Donor Reaction Worksheets</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Past Due Review</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Review of Any Sample Not Collected</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>External Check Review</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Collection Exception Reviews</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Physical Examinations</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Equipment Issues</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Immunization Records</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Qualifying Immunization Records</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Reciept of Immunizing Agents Records</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>MIRs</td>
                        </tr>

                        <tr>
                            <th colspan="2">Weekly Reviews:</th>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Data Changes</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Waste Shipment Destruction Records</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Quality Issue Summary Meeting</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Janitorial Weekly Cleaning Review</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>LP/PS Communication Log Review</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Medical Suitability Issue</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Weekly Temperature Graph Review</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Plasma Shipment Release Records</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Weekly Overdraw Review</td>
                        </tr>
                        
                        <tr>
                            <th colspan="2">Monthly Tasks</th>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Janitorial Monthly Review</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Sample Packing Monitoring Record Review</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Freezer Alarm Activation Review</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Trending Unexpected Events Review</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>QA Team Meeting</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Employee Signature Log Review</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Donor Center Organization Chart Review</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Emergency Supply Kit Review</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Pest Control Review</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>LP/PS Communication Log Review</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Critical Supply Assessment Review</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Defective Softgoods Log Review - bigger look to see if certain number threshold we hit</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>Staff Observations</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <th>once a week</th>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td style="padding-left: 10%;">medical Screening</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td style="padding-left: 10%;">medical Screening QCs</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td style="padding-left: 10%;">donor floor</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td style="padding-left: 10%;">donor floor QCs</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td style="padding-left: 10%;">plasma processing</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td style="padding-left: 10%;">plasma processing QCs</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td style="padding-left: 10%;">physician subsitute physical exam</td>
                        </tr>

                        <tr>
                            <td width="10%"></td>
                            <th>once per month</th>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td style="padding-left: 10%;">sample verification</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td style="padding-left: 10%;">plasma packing</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td style="padding-left: 10%;">plasma shippment</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>employee training records</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td>safety committee meeting minutes review</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <th>quarterly</th>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td style="padding-left: 10%;">maintain SOP forms </td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td style="padding-left: 10%;">new donor binder review</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td style="padding-left: 10%;">proficiency testing review</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td style="padding-left: 10%;">freezer pm services review</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <th>semi-annuals</th>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td style="padding-left: 10%;">temperature QC records for freezer and refrigerator</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <th>annual</th>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td style="padding-left: 10%;">sharps injury log review</td>
                        </tr>
                        <tr>
                            <td width="10%"></td>
                            <td style="padding-left: 10%;">unacceptable address list check</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('js-scripts')
    <script>
    </script>
@endpush