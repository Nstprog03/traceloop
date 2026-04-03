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

.calendar-wrapper .chip:hover {
  background: #fff;
}
.calendar-wrapper .chip:hover .month,
.calendar-wrapper .chip:hover .day {
  color: #007bff;
}
.calendar-wrapper {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 5px;
  z-index: 9;
  position: relative;
  cursor: pointer;
}
.calendar-wrapper .chip {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  width: 90px;
  border-radius: 10px;
  height: 90px;
  margin-top: 20px;
  background-color: #007bff;
  color: white;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}
.calendar-wrapper .chip .month {
  font-size: 20px;
  font-weight: bold;
}

.calendar-wrapper .chip .day {
  font-size: 28px;
  font-weight: bold;
  margin-top: -1px;
}

</style>
@endpush
@section('content')
    <div class="container-fluid">
        @include('flash::message')
        <div class="d-flex flex-column schedule-table">
            <h1>Current date : <span id="current_date_show"></span></h1>
            <h2>Today's appointments</h2>
            <div class="color-box">
                <input type="hidden" id="current_date">
                <div class="color-p-1 d-flex align-items-center">
                    <div class="color-palette blue-color">Available</div>
                    <div class="color-palette purple-color">Half Full</div>
                </div>
                <div class="color-p-2 d-flex align-items-center">
                    <div class="color-palette red-color">Almost Full</div>
                    <div class="color-palette black-color">Unavailable</div>
                </div>
            </div>
            <div class="table-responsive p-5">
                <table id="step-next-table" class="availabilityTable text-center">
                    <tbody>
                        
                    </tbody>
                </table>
            </div>
        </div>
        <div class="calendar-wrapper" id="chips-container"></div>
    </div>
    <div class="modal fade" id="myModal" tabindex="-1" aria-modal="true" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myModalLabel">Appointment Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modalBody">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('js-scripts')
    <script>
        fetchBookingSlots('{{\Carbon\Carbon::now()->addDay()->format('Y-m-d')}}');
        function fetchBookingSlots(booking_date){

            $('#current_date').val(booking_date); // Set the value in the input element
            var current_date = booking_date;      // Use the passed date as `current_date`
            $('#current_date_show').html(current_date);

            $.ajax({
                url: '{{route('booking_slots')}}',
                type: 'POST',
                data : {request_date : current_date},
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                beforeSend : function(){
                    loaderShow();
                },
                success: function (response) {
                    loaderShow(1);
                    var res = JSON.parse(response);
                    var dataget = res.data;
                    $('.availabilityTable tbody').empty();
                    // Convert `data` to an array of [hour, minutes] entries and sort by hour
                    const sortedData = Object.entries(dataget).sort(([hourA], [hourB]) => parseInt(hourA, 10) - parseInt(hourB, 10));

                    // Iterate over each hour and sort the minutes as integers
                    $.each(sortedData, function (_, [hour, minutes]) {
                        let hourInt = parseInt(hour, 10); // Convert hour to integer

                        // Pass the hour and sorted minutes to appendRow
                        appendRow(hourInt, minutes);
                    });
                }
            });
        }

        function appendRow(hour, minutes) {
            // Convert to 12-hour format
            let hour12 = hour % 12 || 12; // if hour is 0 or 12, it should display as 12
            let period = hour > 12 ? 'PM' : 'AM';

            // Create the row with the converted hour format
            let row = `<tr class="hover-row-head"><th data-type="${period.toLowerCase()}">${hour12}</th>`;

                for (let [minute, status] of Object.entries(minutes).sort((a, b) => parseInt(a[0], 10) - parseInt(b[0], 10))) {
                    row += `<td class="popupCell ${status.toLowerCase().replace(' ', '-')}" data-status="${status}">${minute}</td>`;
                }


            row += '</tr>';
            $('.availabilityTable tbody').append(row);
        }

        $('body').on('click', '.popupCell', function() {

            var type = $(this).closest('.hover-row-head').find('th').data('type');
            var getHour = $(this).closest('.hover-row-head').find('th').html();
            var getSeconds = $(this).html();
            var final_time = getHour + ':' + getSeconds + type;

            var current_date = $('#current_date').val();
            $('#current_date_show').html(current_date);

            $data = JSON.stringify({ date: current_date, time: final_time });

            $.ajax({
                type: 'POST',
                url: '{{route('fetch.currentappointments')}}',
                contentType: 'application/json',
                data: $data,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                beforeSend : function(){
                    loaderShow();
                },
                success: function(response) {
                    loaderShow(1);
                    try {
                        response = JSON.parse(response);

                        if (response.success === true) {
                            // Populate the modal with the data
                            var modalBody = document.getElementById('modalBody');

                            modalBody.innerHTML = "";  // Clear previous content
                            
                            if (response.message && Array.isArray(response.message) && response.message.length > 0) {
                                if (response.message.length < 6) {
                                    // Show 'No bookings found' message and other options if the count is less than 6
                                    modalBody.innerHTML = `
                                        <!--<button id="cameraButton" class="btn btn-primary">Open Camera</button>-->
                                        <a href="{{url('admin/list')}}" class="btn btn-secondary">Donor Search</a>
                                        <a href="{{url('admin/hr/create_new_donor?time=')}}` + final_time + `&date=`+current_date+`" class="ms-4 btn btn-primary">Add New Donor</a>
                                    `;
                                }
                                // Display each booking's details if there are 6 or more items
                                response.message.forEach(item => {
                                    var concat_string = '?email=' + item.email + '&phone_number=' + item.phone_number;
                                    var opendonorurl = '{{url('admin/donor/create')}}';
                                    modalBody.innerHTML += `
                                        <div class="row mt-4 mb-4">
                                            <div class="col-6">
                                                <h4>Donor email: ${item.email}</h4>
                                                <h4>Donor number: ${item.phone_number}</h4>
                                                <a href="${opendonorurl + concat_string}" class="checkInButton btn btn-primary">Check-in</a>
                                            </div>
                                            <div class="col-6">
                                                <h4><img src=https://superherobio.com/uploads/${item.image} class="img-fluid"></h4>
                                            </div>
                                        </div>
                                    `;
                                });
                            } else {
                                // If no booking data is available, prompt the user for camera or donor search options
                                modalBody.innerHTML = `
                                    <p>No bookings found.</p>
                                    <!--<button id="cameraButton" class="btn btn-primary">Open Camera</button>-->
                                    <a href="{{url('admin/list')}}" class="btn btn-secondary">Donor Search</a>
                                    <a href="{{url('admin/hr/create_new_donor?time=')}}` + final_time + `&date=`+current_date+`" class="ms-4 btn btn-primary">Add New Donor</a>
                                `;
                            }

                            
                            // Open the modal
                            $('#myModal').modal('show');
                        } else {
                            alert(response.message);
                        }
                    } catch (err) {
                        //console.error('Error in response processing:', err);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    //console.error('AJAX error:', textStatus, errorThrown);
                    alert('An error occurred while uploading the image.');
                }
            });
        });

        const chipsContainer = document.getElementById('  ');
        const dayTimeSelection = document.getElementById('day-time-selection');

        function getNext7Days() {
            const dates = [];
            const today = new Date();
            for (let i = 1; i < 8; i++) {
                const futureDate = new Date(today);
                futureDate.setDate(today.getDate() + i);
                const month = futureDate.toLocaleString('default', { month: 'short' });
                var monthprint = futureDate.getMonth() + 1;
                const month_int = monthprint.toString();
                const day = futureDate.getDate().toString().padStart(2, '0');
                dates.push({ month, day, month_int });
            }
            return dates;
        }

        const dates = getNext7Days();
        const chipsContainerAppend = document.getElementById('chips-container'); // Ensure this is the correct container ID

        dates.forEach(date => {
            const chip = document.createElement('div');
            chip.classList.add('chip');

            const date_year = new Date().getFullYear();
            const bookingDate = `${date_year}-${date.month_int}-${date.day}`;
            
            // Set the data-current attribute
            chip.setAttribute('data-current', bookingDate);

            chip.addEventListener('click', function(event) {
                const booking_date = event.currentTarget.getAttribute('data-current');
                fetchBookingSlots(booking_date);
            });

            const monthDiv = document.createElement('div');
            monthDiv.classList.add('month');
            monthDiv.textContent = date.month;

            const dayDiv = document.createElement('div');
            dayDiv.classList.add('day');
            dayDiv.textContent = date.day;

            chip.appendChild(monthDiv);
            chip.appendChild(dayDiv);
            chipsContainerAppend.appendChild(chip);
        });
    </script>
@endpush