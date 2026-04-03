<div>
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
            <div class="col-xl-3 col-sm-6">
                <div class="card bg-transparent shadow-none border-0">
                    <div class="card-header p-3 pt-2 text-center bg-transparent">
                        <!-- <img src="{{ asset('assets') }}/image/dash/01.png" alt="dash" width="20%" height="100px"> -->
                        @if(Auth::user()->dark_mode)
                            <img src="{{ asset('assets') }}/image/dash/dark/01_dark-removebg-preview.png" alt="dash" width="20%" height="100px">
                        @else
                            <img src="{{ asset('assets') }}/image/dash/1.png" alt="dash" width="20%" height="100px">
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid py-4 donor">
        <div class="row">
            <div class="col-xl-8 col-sm-12 offset-xl-2 mb-xl-4 mb-4">
                <h3><a href="{{route('donor.create')}}"><img src="{{ asset('assets') }}/image/dash/donor/donor-plus.png" alt="donor-plus" class="img=fluid">&nbsp;&nbsp;&nbsp;<span>Create Donor</span></a></h3>
            </div>
            <div class="col-xl-8 col-sm-12 offset-xl-2 mb-xl-4 mb-4">
                <div class="row">
                    <div class="col-xl-6">
                        <h3 id="search_by">
                            <a href="{{route('donor.list')}}"><img src="{{ asset('assets') }}/image/dash/donor/search.png" alt="donor-plus" class="img=fluid">&nbsp;&nbsp;&nbsp;<span>All Donors</span></a>
                        </h3>
                    </div>
                    <!-- <div class="col-xl-6">
                        <form action="">
                            <div>
                                <input type="radio" wire:model="search_type" id="day_range" value="day_range"><label for="">Visits by Day range</label>
                                @if($search_type=="day_range")
                                <div class="input-group input-group-outline">
                                    <input type="date" class="form-control" placeholder="01/01/2020">
                                    <div class="input-group-append">
                                        <span class="form-control apend_input">to</span>
                                    </div>
                                    <input type="date" class="form-control" placeholder="31/12/2022">
                                </div>
                                @endif
                            </div>
                            <div>
                                <input type="radio" wire:model="search_type" id="donor_number" value="donor_number"><label for="">Donor Number</label>
                                @if($search_type=="donor_number")
                                <div class="input-group input-group-outline">
                                    <input type="number" class="form-control" placeholder="123456">
                                </div>
                                @endif
                            </div>
                            <div>
                                <input type="radio" wire:model="search_type" id="donor_birthday" value="donor_birthday"><label for="">Donor Birthday</label>
                                @if($search_type=="donor_birthday")
                                <div class="input-group input-group-outline">
                                    <input type="date" class="form-control" placeholder="01/01/2020">
                                </div>
                                @endif
                            </div>
                            <div>
                                <input type="radio" wire:model="search_type" id="full_donor_name" value="full_donor_name"><label for="">Full Donor Name</label>
                                @if($search_type=="full_donor_name")
                                <div class="input-group input-group-outline">
                                    <input type="text" class="form-control" placeholder="John Doe">
                                </div>
                                @endif
                            </div>
                        </form>
                    </div> -->
                </div>


            </div>
            <div class="col-xl-8 col-sm-12 offset-xl-2 mb-xl-4 mb-4">
                <h3><a href="#"><img src="{{ asset('assets') }}/image/imgpsh_fullsize_anim.png" alt="donor-plus" class="img=fluid">&nbsp;&nbsp;&nbsp;<span>Screening Cue</span></a></h3>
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
