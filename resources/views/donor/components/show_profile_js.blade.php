<script>
    function openImageModal(imagePath) {
        $('#modalImage').attr('src', imagePath);
        $('#imageModal').modal('show');
    }
</script>

<script>
    function toggleMedicationsData() {
        var medicationsData = document.getElementById('medicationsData');
        var historyRadio = document.querySelector('input[name="medication_status"][value="3"]');

        if (historyRadio.checked) {
            medicationsData.style.display = 'block';
        } else {
            medicationsData.style.display = 'none';
        }
    }

    function submitMedication() {
        // Get the form data
        var formData = $('#medicationForm').serialize();

        var action_type = 'Meditication';

        // Make an AJAX request to submit the form data
        $.ajax({
            type: 'POST',
            url: '{{ route('donor.addmediticationdata') }}',
            data: {
                _token: '{{ csrf_token() }}',
                formData,
                donor_id: '{{$id}}',
            },
            success: function(response) {
                // Check if the response indicates success
                if (response.success) {
                    // Show success message and reload the page

                    addLogs($('#medicationForm').serializeArray(), action_type);

                    alert('Medication data saved successfully');
                    location.reload();
                } else {
                    // Show error message

                    addLogs($('#medicationForm').serializeArray(), action_type);

                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                // Handle the error response
                addLogs($('#medicationForm').serializeArray(), action_type);
                console.error('Error:', status, error);

                // Show error message
                alert('An error occurred while processing your request.');
            }
        });
    }

    function addLogs(formData, action_type){
        //Not in use after 29-11-2024
        return;
        $.ajax({
            type: 'POST',
            url: '{{ route('donor.addProfileLogs') }}',
            data: {
                _token: '{{ csrf_token() }}',
                formData,
                donor_id: '{{$id}}',
                visit_id : '{{$visitId}}',
                action_type : action_type
            },
            success: function(response) {
                console.log(response);
            }
        });
    }

    $(document).ready(function() {
        // Initial call to toggleMedicationsData
        toggleMedicationsData();

        $('.select2').select2();

        // Bind the function to the change event of the radio button
        $('input[name="medication_status"]').on('change', function() {
            toggleMedicationsData();
        });
    });
</script>


<script defer>
    // $(document).ready(function() {
    //     // Initial call to toggleMedicationsData
    //     toggleMedicationsData();

    //     // Bind the function to the change event of the radio button
    //     $('input[name="medication_status"]').on('change', function() {
    //         toggleMedicationsData();
    //     });

    //     function toggleMedicationsData() {
    //         var medicationsData = document.getElementById('medicationsData');
    //         var historyRadio = document.querySelector('input[name="medication_status"][value="3"]');

    //         if (historyRadio.checked) {
    //             medicationsData.style.display = 'block';
    //         } else {
    //             medicationsData.style.display = 'none';
    //         }
    //     }

    //     function submitMedication() {
    //         // Get the form data
    //         var formData = $('#medicationForm').serialize();

    //         // Make an AJAX request to submit the form data
    //         $.ajax({
    //             type: 'POST',
    //             url: '{{ route('donor.addmediticationdata') }}',
    //             data: {
    //                 _token: '{{ csrf_token() }}',
    //                 formData,
    //                 donor_id: '{{$id}}',
    //             },
    //             success: function(response) {
    //                 // Handle the success response
    //                 console.log(response);

    //                 // Check if the response indicates success
    //                 if (response.success) {
    //                     // Show success message and reload the page
    //                     alert('Medication data saved successfully');
    //                     location.reload();
    //                 } else {
    //                     // Show error message
    //                     alert('Error: ' + response.message);
    //                 }
    //             },
    //             error: function(xhr, status, error) {
    //                 // Handle the error response
    //                 console.error('Error:', status, error);

    //                 // Show error message
    //                 alert('An error occurred while processing your request.');
    //             }
    //         });
    //     }
    // });



    // function addRow() {
    //     var medicationsData = document.getElementById('medicationsData');
    //     medicationsData.style.display = 'block'; // Make sure it's visible before trying to find the table body

    //     // var tableBody = medicationsData.querySelector('table tbody');
    //     var tableBody = medicationsData.querySelector('#medicationsData tbody');

    //     if (tableBody) {
    //         var newRow = tableBody.insertRow(tableBody.rows.length);
    //         var columns = ['visitId', 'medication', 'deferral_type', 'comments', 'start_date', 'end_date', 'followup_date', 'dropdown'];

    //         for (var i = 0; i < columns.length; i++) {
    //             var cell = newRow.insertCell(i);
    //             var input = document.createElement('input');
    //             input.type = (columns[i].includes('date')) ? 'date' : 'text';
    //             input.className = 'form-control';
    //             input.name = columns[i] + '[]';
    //             cell.appendChild(input);
    //         }

    //         var actionCell = newRow.insertCell(columns.length);
    //         var removeBtn = document.createElement('button');
    //         removeBtn.className = 'btn btn-danger';
    //         removeBtn.innerHTML = 'Remove';
    //         removeBtn.onclick = function() {
    //             removeRow(this);
    //         };
    //         actionCell.appendChild(removeBtn);
    //     } else {
    //         console.error("Table body not found in #medicationsData");
    //     }
    // }


    // function removeRow(button) {
    //     var row = button.parentNode.parentNode;
    //     row.parentNode.removeChild(row);
    // }
</script>

<script>

    // Function to convert status number to human-readable format
    function getStatusLabel(status) {
        switch (status) {
            case 1:
                return 'Pending';
            case 2:
                return 'In Progress';
            case 3:
                return 'Complete';
            default:
                return 'Unknown';
        }
    }

    function questionsiresModelshow() {
        var donorIdValue = $('#donorId').val();
        $.ajax({
            type: 'GET',
            url: '{{ route('donor.questionsireslist') }}',
            data: {
                _token: '{{ csrf_token() }}',
                donor_id: donorIdValue,
            },
            success: function(response) {
                // Clear existing content in modal body
                $('#questionsiresModalBody').empty();

                // Create table element
                var table = $('<table class="table" style="border: 1px solid;text-align: center !important;"></table>');
                var thead = $('<thead><tr style="border: 1px solid;text-align: center !important;"><th style="border: 1px solid;text-align: center !important;">Sr No</th><th style="border: 1px solid;text-align: center !important;">Visit ID</th></tr></thead>');
                var tbody = $('<tbody></tbody>');

                // Iterate over each visitor in the response and create table rows
                response.forEach(function(visitor, index) {
                    var row = $('<tr></tr>');
                    row.append('<td style="border: 1px solid;text-align: center !important;">' + (index + 1) + '</td>'); // Sr No
                    row.append('<td style="border: 1px solid;text-align: center !important;"><a href="{{ url('questionaries/review/kiosk/') }}/' + visitor.visitId + '">' + visitor.visitId + '</a></td>'); // Visit ID
                    // row.append('<td>' + getStatusLabel(visitor.status) + '</td>'); // Status
                    tbody.append(row);
                });

                // Append table body to table
                table.append(thead);
                table.append(tbody);

                // Append table to modal body
                $('#questionsiresModalBody').append(table);

                // Show the modal
                $('#questionsiresModel').modal('show');
            },
            error: function(error) {
                console.error(error);
            }
        });
    }


    function mediticationModelshow() {
        $.ajax({
            url: '{{ route('donor.getmediticationdata') }}',
            type: 'GET',
            dataType: 'json',
            data: {
                _token: '{{ csrf_token() }}',
                donor_id: '{{$id }}',
            },
            success: function(response) {
                // Check if the response contains data
                // console.log('Response:', response);
                // console.log(response[0].medication);
                // if (response.length > 0) {
                    // Clear existing data in the modal
                    $("#medical_history").empty();

                    // Create a table and append it to the modal
                    var table = '<table class="table" style="border: 1px solid;text-align: center !important;"><thead><tr style="border: 1px solid;text-align: center !important;"><th style="border: 1px solid;text-align: center !important;">Medication</th><th style="border: 1px solid;text-align: center !important;">Dosage</th><th style="border: 1px solid;text-align: center !important;">Frequency</th><th style="border: 1px solid;text-align: center !important;">Start Date</th><th style="border: 1px solid;text-align: center !important;">End Date</th><th style="border: 1px solid;text-align: center !important;">Follow-up Date</th><th style="border: 1px solid;text-align: center !important;">Deferral Type</th><th style="border: 1px solid;text-align: center !important;">Comments</th></tr></thead><tbody>';

                    // Iterate through the response data and append rows to the table
                    for (var i = 0; i < response.length; i++) {
                        table += '<tr>';
                        table += '<td style="border: 1px solid;text-align: center !important;">' + (response[i].medication || '') + '</td>';
                        table += '<td style="border: 1px solid;text-align: center !important;">' + (response[i].dosage || '') + '</td>';
                        table += '<td style="border: 1px solid;text-align: center !important;">' + (response[i].frequency || '') + '</td>';
                        table += '<td style="border: 1px solid;text-align: center !important;">' + (response[i].start_date || '') + '</td>';
                        table += '<td style="border: 1px solid;text-align: center !important;">' + (response[i].end_date || '') + '</td>';
                        table += '<td style="border: 1px solid;text-align: center !important;">' + (response[i].followup_date || '') + '</td>';
                        table += '<td style="border: 1px solid;text-align: center !important;">' + (response[i].deferral_type || '') + '</td>';
                        table += '<td style="border: 1px solid;text-align: center !important;">' + (response[i].comments || '') + '</td>';
                        table += '</tr>';
                    }

                    table += '</tbody></table>';

                    // Append the table to the modal
                    $("#medical_history").append(table);

                    // Show the modal after appending the table
                    // $("#mediticationModel").modal('show');
                    $('#mediticationModel').modal('show');
                // } else {
                //     // If no data, you can handle it accordingly
                //     alert('No medication data available for this donor.');
                // }
            },
            error: function(error) {
                // Handle the error if needed
                // Show the modal even if there is an error in the AJAX call
                // $("#mediticationModel").show();
                $('#mediticationModel').modal('show');
            }
        });
    }
</script>

<script>
    $(document).ready(function () {
        $('#acknowledgement_required').change(function () {
            var isChecked = $(this).is(':checked');
            var requestData = {
                'acknowledgement_required': isChecked ? 1 : 0
            };

            $.ajax({
                url: '{{ route('donor.acknowledgementrequired') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    requestData, donor_id: '{{$id }}',
                },
                success: function (response) {
                    alert('Record updated successfully');
                    location.reload();
                },
                error: function (error) {
                    console.error(error);
                    alert('Error updating record');
                    // location.reload();
                }
            });
        });
    });
</script>

<script>
    $(document).ready(function () {
        let showFullSSN = false;

        $('.identifications').click(function () {
            if (showFullSSN) {
                $('.ssn').text('{{ substr($donor && $donor->ssn_passport_number, -4) }}');
            } else {
                $('.ssn').text('{{ $donor && $donor->ssn_passport_number }}');
            }
            showFullSSN = !showFullSSN;
        });
    });
</script>
<script>

    function loadDeferralsList() {
        $.ajax({
            type: 'GET',
            url: '{{ route('donor.deferralslist') }}',
            data: {
                    _token: '{{ csrf_token() }}',
                    donor_id: '{{$id}}',
                },
            success: function(response) {
                console.log(response);
                 showDeferralsModal(response);
            },
            error: function(error) {
                console.error(error);
            }
        });
    }

    function showDeferralsModal(deferralsData) {
        let modal = $('#deferralsModal');
        let modalBody = $('#deferralsModalBody');
        modalBody.empty();

        let table = $('<table class="table table-bordered"></table>');
        let tableHeader = $('<tr><th>Sr. No.</th><th>Deferral Start</th><th>Deferral End</th><th>Deferral Days</th></tr>');
        table.append(tableHeader);

        deferralsData.forEach(function(deferral, index) {
            let row = $('<tr></tr>');
            row.append('<td>' + (index + 1) + '</td>');
            row.append('<td>' + deferral.deferral_start + '</td>');
            row.append('<td>' + deferral.deferral_end + '</td>');
            row.append('<td>' + deferral.deferral_days + '</td>');
            table.append(row);
        });
        modalBody.append(table);

        let inputNote = $('<input type="text" class="form-control" id="deferralNote" name="deferralNote" value="{{ $donor->deferralNotes }}" /><br/>');
        modalBody.append(inputNote);

        // Add the "Expire Deferral" button
        let expireButton = $('<button class="btn btn-primary" id="changeDeferralBtn">Expire Deferral</button>');
        modalBody.append(expireButton);
        modal.modal('show');

        $('#deferralsModalBody').on('click', '#changeDeferralBtn', function() {
            var donorIdValue = $('#donorId').val();
            var action_type = 'Deferrals';
            if($('#deferralNote').val() != '') {
                $.ajax({
                    type: 'POST',
                    url: "{{ route('donor.changedeferral') }}",
                    data: {
                        _token: '{{ csrf_token() }}',
                        donor_id: donorIdValue,
                        deferralNote: $('#deferralNote').val(),
                    },
                    success: function(response) {
                        if (response.success) {
                            addLogs($('#deferralNote').val(), action_type);
                            alert(response.message);
                            location.reload();
                        } else {
                            addLogs($('#deferralNote').val(), action_type);
                            alert(response.message);
                        }
                    },
                    error: function(error) {
                        addLogs($('#deferralNote').val(), action_type);
                        console.error('Error changing deferral', error);
                        alert('Error changing deferral');
                        location.reload();
                    }
                });
            } else {
                alert("Kindly enter notes for expiring deferral");
            }
        });
    }
</script>

<script>
    $(document).ready(function () {
        $('#changeDeferralBtn').on('click', function () {
            $.ajax({
                type: 'POST',
                url: '{{ route('donor.changedeferral') }}',
                data: {
                    _token: '{{ csrf_token() }}',
                    donor_id: '{{$donor && $donor->id }}',
                },
                success: function (response) {
                    if (response.success) {
                        console.log(response.message); // For debugging purposes
                        alert(response.message); // Display a success message
                        // You can perform additional actions here if needed
                        location.reload();
                    } else {
                        console.error(response.message);
                        alert(response.message); // Display an error message
                        // You can perform additional actions here if needed
                    }
                },
                error: function (error) {
                    console.error('Error changing deferral', error);
                    alert('Error changing deferral'); // Display a generic error message
                    location.reload();
                }
            });
        });
    });
</script>

<script>
    $(document).ready(function () {
        // Attach a click event to the submit button
        $("#submitCheckIn").click(function () {
            // Get the form data
            var formData = $("#checkInForm").serialize();

            // Get the URL from the data-url attribute
            var url = $("#checkInForm").data("url");

            // Make the Ajax request
            $.ajax({
                type: "POST",
                url: url,
                data: formData,
                success: function (data) {
                    // Handle success response
                    // console.log(data.visitType);
                    // return false;
                    // alert('CheckIn add successfully');
                    // location.reload();
                    // $('#openCheckInModal').modal('hide');

                    // if (data.message) {
                    // // Handle error message
                    //     alert(data.message);
                    // } else {
                        if (data.visitType == 17) {
                            // Redirect to screening.paymentstagelog route
                            window.location.href = "{{ route('screening.paymentstagelog', ['visitId' => ':visitId']) }}".replace(':visitId', data.visitId);
                        } else if(data.visitType == 16) {
                            window.location.href = "{{ route('donor.screening', ['slug' => 'phlebotomy', 'visitId' => ':visitId']) }}?type=sample".replace(':visitId', data.visitId);
                        } else {
                            if (data && data.message) {
                                alert(data.message);
                            } else {
                                alert('CheckIn added successfully');
                            }

                            // location.reload(); // Reload the page if needed
                            $('#openCheckInModal').modal('hide');
                            if(data.type === 'error'){
                            }
                            else{
                                var slug = data.url; // Assuming you have the slug defined here
                                var visitId = data.visitId; // Assuming the visitId is returned in the response
                                if(data.url !== 'kiosk'){
                                    var redirectUrl = "{{ route('donor.screening', ['slug' => ':slug', 'visitId' => ':visitId']) }}";
                                }
                                else{
                                    var redirectUrl = "{{ route('front.survey.cjquestions', ['slug' => ':slug', 'visitId' => ':visitId']) }}";
                                }
                                redirectUrl = redirectUrl.replace(':slug', slug).replace(':visitId', visitId);
                                window.location.href = redirectUrl;
                            }
                        }
                    // }
                },
                error: function (error) {
                    console.log(error);
                }
            });
        });
    });
</script>

<script>
    $(document).ready(function () {
        $('#openDonorProfileLogs').click(function () {
            $.ajax({
                url : '{{route("fetch_donor_profile_logs")}}',
                type : 'POST',
                data: {
                    "_token": "{{ csrf_token() }}",
                    donor_id: '{{$donor->donorID}}',
                },
                beforeSend : function(){
                    loaderShow();
                },
                success : function(response){
                    loaderShow(1);
                    $('#fillDonorProfileLogData').html(response);
                    $('#openDonorProfileModal').modal('show');
                }
            });
        });

        $('#issueForm').submit(function (e) {
            e.preventDefault(); // Prevent the default form submission

            var formData = $(this).serialize(); // Serialize form data

            $.ajax({
                type: 'POST',
                url: $(this).attr('action'),
                data: formData,
                success: function (response) {
                    console.log(response);
                    // return false;
                    alert('Issue add successfully');
                    location.reload();
                    $('#issueModal').modal('hide');
                },
                error: function (error) {
                    console.log(error);
                    // Optionally, you can display an error message or perform other actions here
                }
            });
        });

        $('#openCheckInModalClick').click(function () {
            // $('#openCheckInModal').modal('show');
            if ($('#spe_sample').val() == 1) {
                // If spe_sample is 1, show a special modal for SPE Review pending
                $('#speReviewPendingModal').modal('show');
            } else {
                // If spe_sample is 0, show the regular check-in modal
                $('#openCheckInModal').modal('show');
            }
        });
    });

     $('#checkInForm').submit(function (e) {
            e.preventDefault(); // Prevent the default form submission
            alert('CheckIn added successfully');
            window.location.reload();
        });
</script>


<script>
    $(document).ready(function () {

        $('#type').change(function () {
            var selectedType = $(this).val();

            // Check if the selected type is 6
            if (selectedType == 20) {
                // Show the additional dropdown
                $('#additionalDropdown').show();

            } else {
                // Hide the additional dropdown and the deferral days textbox
                $('#additionalDropdown').hide();
                $('#deferralDaysContainer').hide();
            }
        });

        $('#additionalType').change(function () {
            var selectedAdditionalType = $(this).val();

            // Check if the selected additional type is 2
            if (selectedAdditionalType == 2) {
                // Show the deferral days textbox
                $('#deferralDaysContainer').show();
            } else {
                // Hide the deferral days textbox
                $('#deferralDaysContainer').hide();
            }
        });

        $('#noteForm').submit(function (e) {
            e.preventDefault(); // Prevent the default form submission
            var allowSubmit = true;
            var isAck = $('#noteForm #acknowledgement_required_note').is(':checked');
            if(isAck == true) {
                var notes = $('#noteForm #description').val().trim();
                if(notes == '') {
                    allowSubmit = false;
                    alert("Description must be fill out!");
                }
            }

            if(allowSubmit == true) {
                var formData = $(this).serialize();
                $.ajax({
                    type: 'POST',
                    url: $(this).attr('action'),
                    data: formData,
                    success: function (response) {
                        console.log(response);
                        $('#notesModal').modal('hide');
                        alert('Note added successfully');
                        location.reload();
                    },
                    error: function (error) {
                        console.log(error);
                    }
                });
            }
        });
    });
</script>

<!-- <script>

     $('#noteForm').submit(function (e) {
            e.preventDefault(); // Prevent the default form submission

            var formData = $(this).serialize(); // Serialize form data

            $.ajax({
                type: 'POST',
                url: $(this).attr('action'),
                data: formData,
                success: function (response) {
                    // Handle the success response
                    console.log(response);
                    // Optionally, you can close the modal or perform other actions here
                    $('#notesModal').modal('hide');
                    alert('Note add successfully');
                    location.reload();
                },
                error: function (error) {
                    // Handle the error response
                    console.log(error);
                    // Optionally, you can display an error message or perform other actions here
                }
            });
        });
</script> -->

<script type="text/javascript">
    $(document).ready(function() {
        $('.delete-note').click(function() {
            var noteId = $(this).data('note-id');

            var formData = [];

            var parentFind = $(this).closest('tr');

            formData.push({ name: "note_type", value: $(parentFind).find('.note_type').html() });
            formData.push({ name: "note_description", value: $(parentFind).find('.note_description').html() });
            
            // var id = noteId; // Replace with your actual ID

            // Use the route() function to generate the URL
            // var allergiesRoute = "{{ route('donor.newAllergies', ['id' => ':id']) }}";

            if (confirm('Are you sure you want to delete this note?')) {
                $.ajax({
                    type: 'DELETE',
                    url: '{{route("donor.deleteNote")}}',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        id:noteId,
                    },
                    success: function(response) {
                        // Handle success, e.g., remove the table row
                        if (response.success) {
                            $('tr[data-note-id="' + noteId + '"]').remove();
                            addLogs(formData, 'Note deletion');
                            alert('Note deleted successfully');
                            location.reload();
                        } else {
                            alert('Error deleting note');
                            location.reload();
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                        addLogs(formData, 'Note deletion');
                        alert('Error deleting note');
                    }
                });
            }
        });

        $('.delete-issue').click(function() {
            var issue = $(this).data('issue-id');
            // var id = noteId; // Replace with your actual ID

            // Use the route() function to generate the URL
            // var allergiesRoute = "{{ route('donor.newAllergies', ['id' => ':id']) }}";

            var formData = [];

            var parentFind = $(this).closest('tr');

            formData.push({ name: "ucn_number", value: $(parentFind).find('.ucn_number').html() });
            formData.push({ name: "issue_type", value: $(parentFind).find('.issue_type').html() });
            formData.push({ name: "issue_description", value: $(parentFind).find('.issue_description').html() });
            //formData.push({ name: "created_at", value: $(parentFind).find('.created_at').html() });

            if (confirm('Are you sure you want to delete this issue?')) {
                $.ajax({
                    type: 'DELETE',
                    url: '{{route("donor.deleteissue")}}',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        id:issue,
                    },
                    success: function(response) {
                        // Handle success, e.g., remove the table row
                        if (response.success) {
                            $('tr[data-issue-id="' + issue + '"]').remove();
                            addLogs(formData, 'Issue deletion');
                            alert('Issue deleted successfully');
                            location.reload();
                        } else {
                            alert('Error deleting Issue');
                            location.reload();
                        }
                    },
                    error: function(xhr, status, error) {
                        addLogs(formData, 'Issue deletion');
                        console.error(xhr.responseText);
                        alert('Error deleting note');
                    }
                });
            }
        });
    });

    function activeForm(button, formId, ObjId) {
        $.ajax({
            type: 'POST',
            url: '{{route("donor.activeForm")}}',
            data: {
                "_token": "{{ csrf_token() }}",
                donorId: "{{$id}}",
                formId:formId,
            },
            dataType: 'JSON',
            success: function(response) {
                if (response.statusCode == 200) {
                    const buttons = document.querySelectorAll('.activeForm');
                    buttons.forEach(btn => {
                        btn.classList.remove('btn-success');
                        btn.classList.add('btn-primary');
                    });

                    button.classList.remove('btn-primary');
                    button.classList.add('btn-success');
                }
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    }

    $('#known_occurance_date').change(function() {
        var isChecked = $('#known_occurance_date').is(':checked');
        if(isChecked == true) {
            $('#occurrence_date_div').removeClass('d-none');
        } else {
            $('#occurrence_date_div').addClass('d-none');
        }
    });

    function showModal(modalid){
        $(modalid).modal('show');
    }
</script>