@extends('layouts.app')
@section('title')
    New Donors
@endsection
@push('css-style')
<style>
    .schedule-table {
        z-index: 2;
        position: relative;
    }
    .schedule-table tr th,
    .schedule-table tr td {
        padding: 1px 14px;
        color:#fff;
    }

    .schedule-table tr {
        border: 1px solid #fff;
    }

    .schedule-table tr th {
        border-bottom: 1px solid #b3b3b3;
    }

    .schedule-table table {
        font-size: 15px;
        font-weight: bold;
    }

    .schedule-table table tr td{
        transition: 0.4s;
        border-radius: 8px;
    }
    .schedule-table table tr td.available {
        background: #0176d6;
    }
    .schedule-table table tr td.half-full {
        background: purple;
    }
    .schedule-table table tr td.almost-full {
        background: red;
    }
    .schedule-table table tr td.unavailable {
        background: #000;
    }
    .schedule-table table tr td:hover {
        background: #fff;
        color: #000;
    }
    .schedule-table table tr th {
        background-color: #fff;
        color: #000;
        border-radius: 8px;
    }
    .schedule-table table tr th:hover {
        round-color: #000;
        color: #fff;
    }

    tr.hover-row-head:hover th {
        background-color: #000;
        color: #fff;
    }
    .schedule-table table {
        position: relative;
        border-collapse: separate;
        border-spacing: 4px;
    }

    .color-box {
        display: flex;
        gap: 90px;
        margin: 0 0 20px 45px;
        align-items: center;
    }
.color-palette {
  position: relative;
}
.color-palette:before {
  position: absolute;
  content: "";
  height: 25px;
  width: 35px;
  border-radius: 8px;
  left: -40px;
  top: 0;
  background-color: #fff;
}
.color-palette.red-color:before {
  background-color: red;
}
.color-palette.blue-color:before {
  background-color: #0176d6;
}
.color-palette.purple-color:before {
  background-color: purple;
}

.color-palette.black-color:before {
  background-color: #000;
}
.color-p-1,
.color-p-2 {
  gap: 90px;
}
</style>
@endpush
@section('content')
    <div class="container-fluid">
        @include('flash::message')
        <div class="d-flex flex-column">
            <h2>Create donor</h2>
            <div class="card">
                <div class="card-body">
                    <div class="col-md-6">
                        <form id="donorForm">
                            @csrf
                            <p class="mb-5 fw-bolder">Reload the page if next button is not working!</strong>
                            <div class="first-step">
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <input type="text" id="phone_number" name="phone_number" placeholder="Phone" class="form-control" />
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <input type="email" id="email" name="email" placeholder="Email" class="form-control" />
                                    </div>
                                </div>
                                <div class="row justify-content-end mt-4">
                                    <div class="col-md-6 form-group text-end">
                                        <input type="button" class="next-step btn btn-primary" value="Next">
                                    </div>
                                    <input type="hidden" name="time" id="time" value="{{$time}}">
                                    <input type="hidden" name="date" id="date" value="{{$date}}">
                                </div>
                            </div>
                            <div class="second-step" style="display:none;">
                                <div class="row">
                                    <div class="col-md-12 form-group position-relative">
                                        <div id="video_apply_now" class="video_ai" width="600" height="350" style="width:100%;height:350px;"></div>
                                        <canvas id="canvas" width="600" height="350"></canvas>
                                    </div>
                                </div>
                                <div class="row justify-content-end mt-4">
                                    <div class="col-md-6 form-group text-end">
                                        <input type="button" class="btn btn-primary submitForm" value="Submit">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('js-scripts')
    <script src='https://cdn.jsdelivr.net/npm/deepar/js/deepar.js'> </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
    <script>

        $("#phone_number").mask("000.000.0000");

        let deepAR;
        $('.next-step').click(async function() {
            const phone = $('#phone_number').val().trim();
            const email = $('#email').val().trim();
            
            if (phone === "" || email === "") {
                alert("Both Phone and Email are required.");
            } else {
                // Submit the form if both fields are filled
                $('.first-step').hide();
                $('.second-step').show();

                deepAR = await deepar.initialize({
                    licenseKey: '303a1633ede56af8be5b9b8516b91df40c0c8fa4c04c24524ea4a60805c615ea72b1bee5aef7c95f',
                    previewElement: document.querySelector('#video_apply_now'),
                    effect: '{{url('/')}}/deep-ar-new.deepar'
                });
            }
        });

        $('body').on('click', '.submitForm', async function(){
            try {
                const image = await deepAR.takeScreenshot();
                const imageData = image.split(',')[1];

                const data = {
                    image: imageData,
                    email: $('#email').val(),
                    phone: $('#phone_number').val(),
                    time: $('#time').val(),
                    date: $('#date').val(),
                };

                const jsonData = JSON.stringify(data);

                $.ajax({
                    url: '{{route("hr/save_donor")}}',
                    type: 'POST',
                    data: jsonData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                    contentType: 'application/json',
                    beforeSend: function() {
                        loaderShow();
                    },
                    success: function(response) {
                        loaderShow(1);
                        try {
                            const data = response;
                            if (data.status === 'success') {
                                location.href="{{url('admin/hr/signup-donors')}}";
                            } else {
                                alert(data.message);
                            }
                        } catch (err) {
                            console.error('Error in response processing:', err);
                        }
                    },
                    error: function(err) {
                        //console.error('AJAX error:', err);
                    }
                });
            } catch (err) {
                console.error('Error capturing image:', err);
            }
        });
    </script>
@endpush