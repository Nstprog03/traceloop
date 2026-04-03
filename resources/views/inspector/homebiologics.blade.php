@extends('layouts.app')

@section('title')
    Home Biologics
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
            <h1 class="mb-0">Home Biologics</h1>
        </div>

        <div class="card">
            <div class="card-body">
                <h2 class="mb-4">Guidelines for Initial Application and Routine Inspection of California Biologics facilities – Plasma Centers</h2>

                <ol>
                    <li>
                        <p>All processes must be in operation, validated, and SOP’s must be current,
                            medical-director approved, and in use. CDPH requirements are as on the
                            <a href="{{url('/')}}/" target="_blank">website</a> and include the Ca. Business and Professions Code, the Health and Safety Code, and Title 17 as listed. Current versions of the AABB Blood Bank and Transfusion Standards and the Standards for Cellular Therapy Products and Services, where applicable.</p>
                    </li>

                    <li>
                        <p>
							<a href="{{ asset('/homebiologics/lab114 finished verify fresh frozen.pdf') }}" target="_blank">The Biologics application (LAB 114)</a> and fee must be submitted - along with other documentation that may be appropriate to facility operations, including, but not limited to:</p>
                        <ol type="a" style="margin-left: 20px;">
                            <li class="mb-2">
								Personnel report (LAB 118) for licensed and unlicensed personnel.
							</li>
                            <li class="mb-2">
							
								Job descriptions of all positions.
								<a href="{{url('/')}}/admin/forms/332" target="_blank">JD-LP</a>, 
								<a href="{{url('/')}}/admin/forms/331" target="_blank">JD-PH</a>, 
								<a href="{{url('/')}}/admin/forms/330" target="_blank">JD-QAS</a>, 
								<a href="{{url('/')}}/admin/forms/331" target="_blank">JD-PS</a>, 
								<a href="{{url('/')}}/admin/forms/328" target="_blank">JD-CD</a>
							
							</li>
                            <li class="mb-2">
                                <a href="{{ asset('/homebiologics/Santa_Monica_Business_License_Certificate_143.pdf') }}" target="_blank">Business permit, if applicable.</a>
                            </li>
                            <li class="mb-2">
                                Fictitious name permit, if applicable.
								<a href="{{ asset('/homebiologics/fictious.jpg') }}" target="_blank">Name Statement 1</a>, 
								<a href="{{ asset('/homebiologics/fictious-1.png') }}" target="_blank">Name Statement 2</a>
                            </li>
                            <!-- <li class="mb-2">Partnership agreement, if applicable.</li> -->
                            <li class="mb-2">Corporation 
							<a href="{{ asset('/homebiologics/delware.jpg') }}" target="_blank">documents<a/>, including 
							<a href="{{ asset('/homebiologics/delware-2.jpg') }}" target="_blank">Articles of Incorporation.</a>
							</li>
                            <li class="mb-2">
                                <a href="{{ asset('/homebiologics/Zhou_F_MD_CV_revised_2024_01_15.pdf') }}" target="_blank">CV of Medical Director (MD).</a>
                            </li>
                            <li class="mb-2">Copies of all Standard Operating Procedures (SOP’s) must be complete, including documented MD approval of each, and in place and available for review.</li>
                            <li class="mb-2">
								<a href="{{url('/')}}/admin/forms/68" target="_blank">
									Copy of donor Informed Consent.
								<a/>
							</li>
                            <!-- <li class="mb-2">If laboratory testing is performed, test procedures, and manufacturer’s inserts.</li> -->
                            <!-- <li class="mb-2">Evidence of Proficiency Testing (PT) enrollment and test reports as applicable.</li> -->
                            <li class="mb-2">
                                Download Evidence of 
								<a href="{{ asset('/homebiologics/proficiency.pdf') }}" target="_blank" >Proficiency Testing (PT) enrollment </a><?php /*and 
								 <a href="{{ asset('/homebiologics/License Certificate 2023.PDF') }}" target="_blank">test reports</a> */ ?>
                            </li>
                            <li class="mb-2">Quality control records, including remedial and corrective action.</li>
                            <li class="mb-2">Instrument/equipment list, including manufacturer, model, and serial number.</li>
                            <li class="mb-2">Instrument maintenance records, including repair reports.</li>
                            <li class="mb-2">
								Safety Manuals and Emergency Plan.
								<a href="{{url('/')}}/admin/forms/311" target="_blank">SA-A</a>
								<a href="{{url('/')}}/admin/forms/312" target="_blank">SA-B<a/>
								<a href="{{url('/')}}/admin/forms/313" target="_blank">SA-C</a>
								<a href="{{url('/')}}/admin/forms/314" target="_blank">SA-D,</a>
								<a href="{{url('/')}}/admin/forms/315" target="_blank">SA-E,</a> 
								<a href="{{url('/')}}/admin/forms/316" target="_blank">SA-F,</a> 
								<a href="{{url('/')}}/admin/forms/317" target="_blank">SA-F</a>
							</li>
                            <li class="mb-2">Supplier/Vendor qualification as applicable.</li>
                            <li class="mb-2">
								Quality Assessment Plan and evidence of review and action documentation.
								<a href="{{url('/')}}/admin/forms/319" target="_blank">RE-C, </a>
								<a href="{{url('/')}}/admin/forms/205" target="_blank">QA-A, </a> 
								<a href="{{url('/')}}/admin/forms/206" target="_blank">QA-B, </a> 
								<a href="{{url('/')}}/admin/forms/210" target="_blank">QA-C, </a> 
								<a href="{{url('/')}}/admin/forms/211" target="_blank">QA-D, </a> 
								<a href="{{url('/')}}/admin/forms/212" target="_blank">QA-E, </a> 
								<a href="{{url('/')}}/admin/forms/218" target="_blank">QA-K, </a> 
								<a href="{{url('/')}}/admin/forms/221" target="_blank">QA-N, </a> 
								<a href="{{url('/')}}/admin/forms/226" target="_blank">QA-S, </a> 
								<a href="{{url('/')}}/admin/forms/228" target="_blank">QA-U, </a> 
								<a href="{{url('/')}}/admin/forms/229" target="_blank">QA-V </a>
								
							</li>
                            <li class="mb-2">Personnel files, to include training, competency, current licensure and CPR, as required.</li>
                        </ol>
                    </li>

                    <!-- <li>
                        <p>Process Validation, as applicable:</p>
                        <ol type="a" style="margin-left: 20px;">
                            <li class="ml-3 mb-2">If collecting, evidence of successful completion and shipment to processing facility, meeting all requirements.</li>
                            <li class="ml-3 mb-2">If processing, evidence of successful processing and freezing, infectious disease testing and quarantine as required.</li>
                            <li class="ml-3 mb-2">If storing, evidence of processing worksheets, and sample storage inventory location, freezer records, etc.</li>
                            <li class="ml-3 mb-2">If distributing, example of successful shipment and transport conditions</li>
                        </ol>
                    </li> -->

                    <li>
                        <p>
                            <a href="{{ asset('/homebiologics/License_Certificate_2023.PDF') }}" target="_blank">Evidence of CA Clinical laboratory license or registration application (Out-of-State license, if applicable), including vendor qualification.</a>
                        </p>
                    </li>

                    <li>
                        <p>
                            <a href="{{ asset('/homebiologics/Evidence_of_CLIA_image.png') }}" target="_blank">Evidence of CLIA application, if applicable.</a>
                            <!-- <a href="{{ asset('/homebiologics/Santa_Monica_Business_License_Certificate_143.pdf') }}" target="_blank">Downlaod 1</a>, -->
                            <!-- <a href="{{ asset('/homebiologics/License_Certificate_2023.PDF') }}" target="_blank">Downlaod 2</a>, -->
                        </p>
                        <!-- <a href="{{ asset('/homebiologics/evidence_of_CLIA_application.zip') }}" >Evidence of CLIA application, if applicable.</a> -->
                        

                    </li>
                    <br><br>
                    <li>
                        <p>Once these are complete, call for an inspection appointment – usually requires ~
                        3 weeks lead time.</p>
                    </li>

                    <li>
                        <p>CA clinical lab license or registration, if applicable, will be issued 1-2 days after
                        inspection, if no significant deficiencies are found.</p>
                    </li>

                    <li>
                        <p>CLIA certificate will be issued, if applicable, once the fee is determined, and is
                        paid.</p>
                    </li>

                    <li>
                        <p>Biologics license will be issued when the inspection and subsequent report have
                        been completed and there are no significant deficiencies.</p>
                    </li>
                </ol>
            </div>
        </div>
    </div>
@endsection
