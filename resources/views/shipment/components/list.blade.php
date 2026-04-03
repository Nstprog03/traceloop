<div xmlns:wire="http://www.w3.org/1999/xhtml">
      <!-- Navbar -->
      <!-- End Navbar -->
    <style>
    @font-face {
        font-family: 'WCP';
        src: url("{{ asset('assets/fonts/windows_command_prompt.woff') }}") format('woff');
    }
    .donor .title{
        /* font-family: 'Averia Serif Libre', cursive; */
    }

    .donor form .input-group .input-group-append .form-control{
        border-radius: 0px !important;
        border-top-left-radius: 0px !important;
        border-bottom-left-radius: 0px !important;
    }
    body {
        /* font-family: 'Averia Serif Libre', cursive; */
    }
    h1, h2, h3, h4, h5, h6 {
        /* font-family: 'Averia Serif Libre', cursive; */
    }

    .donor label{
        font-family: 'WCP';
        font-size: 18px
    }

    .donor input,
    .donor span.apend_input {
        background-color: #3a3a40 !important;
        font-family: 'WCP';
        font-size: 18px !important;
        color: #FFFF00 !important;
    }

    .donor input[type="date" i]{
        color: #FFFF00 !important;
    }

    img {
        background: white;
    }

    </style>

    <div class="container-fluid py-4 donor">
        <div class="row">
            <div class="col-xl-8 col-sm-12 offset-xl-2 mb-xl-4 mb-4">
                <h3><a href="{{route('shipment.create')}}"><img src="{{ asset('assets') }}/image/dash/donor/donor-plus.png" alt="donor-plus" height="100px"><span>&nbsp;&nbsp;Create Shipment</span></a></h3>
            </div>
            <div class="col-xl-8 col-sm-12 offset-xl-2 mb-xl-4 mb-4">
                <div class="row">
                    <div class="col-xl-6">
                        <h3 id="search_by">
                            <a href="{{route('shipment.shipmentList') }}"><img src="{{ asset('assets') }}/image/dash/donor/search.png" alt="donor-plus" height="100px"><span>&nbsp;&nbsp;All shipments</span></a>
                        </h3>
                    </div>
                    {{--<div class="col-xl-6">
                        <form action="">
                            <div>
                                <input type="radio" wire:model="search_type" id="ucn" value="ucn"><label for="">By UCN</label>
                                @if($search_type=="ucn")
                                <div class="input-group input-group-outline">
                                    <input type="number" class="form-control" placeholder="123456">
                                </div>
                                @endif
                            </div>
                            <div>
                                <input type="radio" wire:model="search_type" id="ship_doc_number" value="ship_doc_number"><label for="">By Ship Doc Number</label>
                                @if($search_type=="ship_doc_number")
                                <div class="input-group input-group-outline">
                                    <input type="number" class="form-control" placeholder="123456">
                                </div>
                                @endif
                            </div>
                            <div>
                                <input type="radio" wire:model="search_type" id="ship_date" value="ship_date"><label for="">By Ship Date</label>
                                @if($search_type=="ship_date")
                                <div class="input-group input-group-outline">
                                    <input type="date" class="form-control" placeholder="01/01/2020">
                                    <div class="input-group-append">
                                        <span class="form-control apend_input">to</span>
                                    </div>
                                    <input type="date" class="form-control" placeholder="31/12/2022">
                                </div>
                                @endif
                            </div>
                        </form>
                    </div>--}}
                </div>

                <div class="col-xl-8 col-sm-12 mt-5 mb-xl-4 mb-4">
                    <h3><a href="{{url('admin/shipment/historical_logs')}}"><img src="{{ asset('assets') }}/image/dash/donor/donor-plus.png" alt="donor-plus" height="100px"><span>&nbsp;&nbsp;Historical log of all shipments</span></a></h3>
                </div>
            </div>
        </div>
    </div>
</div>
@push('js-scripts')
<script>
$(document).ready(function(){
    $(".default").datetimepicker({
        format: 'dd/mm/yyyy'
    });
});
</script>
@endpush
