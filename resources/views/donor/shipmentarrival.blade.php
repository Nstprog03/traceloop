@extends('layouts.app')
@section('title')
Shipment Arrival
@endsection
@section('content')
    <style>
        .table-striped{
            -webkit-box-shadow: 0px 0px 19px -2px rgba(156,156,156,1);
            -moz-box-shadow: 0px 0px 19px -2px rgba(156,156,156,1);
            box-shadow: 0px 0px 19px -2px rgba(156,156,156,1) !important;
        }

        .table-striped th{
            border-top-left-radius: 0 !important;border-top-right-radius: 0 !important;
        }

        div.focus-div{
            width: fit-content;
            padding:10px;
        }
        /* .remove-case-click.focus div.focus-div{
            -webkit-box-shadow: 0px 0px 19px -2px rgba(156,156,156,1);
            -moz-box-shadow: 0px 0px 19px -2px rgba(156,156,156,1);
            box-shadow: 0px 0px 19px -2px rgba(156,156,156,1) !important;
        } */

        /* .create-case-click.focus div.focus-div{
            -webkit-box-shadow: 0px 0px 19px -2px rgba(156,156,156,1);
            -moz-box-shadow: 0px 0px 19px -2px rgba(156,156,156,1);
            box-shadow: 0px 0px 19px -2px rgba(156,156,156,1) !important;
        } */
    </style>
    <div class="shipmentarrival">
        
    </div>
@endsection
@push('js-scripts')
<script>

    var wasteCaseCount = {{$wasteCaseCount}};
    setTimeout( function(){
        var case_id = $('#case').find(':selected').val();
        fetchCases(case_id);
        $('#openModal').click(function () {
            $('#openCaseModal').modal('show');
        });

        $('#barcodeInputCoring1').keydown(function(event) {
            $('#barcodeInputCoring').focus();

            if (event.target.tagName !== "INPUT") {
                var input = document.querySelector("#barcodeInputCoring");
                input.focus();
            }

            const code = event.code || event.which || event.keyCode;
            const key = event.key || String.fromCharCode(code);

            if (key === 'Enter' || key === 'Tab') {
                var barcodeCode = event.target.value;
                if(barcodeCode && barcodeCode != 'undefined') {
                    getSampleType(barcodeCode);
                }
            }
        });

        $('#barcodeInputLoosing1').keydown(function(event) {
            $('#barcodeInputLoosing').focus();

            if (event.target.tagName !== "INPUT") {
                var input = document.querySelector("#barcodeInputLoosing");
                input.focus();
            }

            const code = event.code || event.which || event.keyCode;
            const key = event.key || String.fromCharCode(code);

            if (key === 'Enter' || key === 'Tab') {
                var barcodeCode = event.target.value;
                if(barcodeCode && barcodeCode != 'undefined') {
                    $.ajax({
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        },
                        dataType: 'json',
                        cache: false,
                        beforeSend: function(){
                            loaderShow()
                        },
                        url: route('screening.get-sample-type'),
                        data: {
                            ucn: barcodeCode,
                        },
                        success: function (response) {
                            if(response && response.success) {
                                if(response.data) {
                                    loaderShow(1);
                                    var options = response.data;
                                    var selectDropdown = $('#sample_typeLoosing');
                                    selectDropdown.empty();
                                    selectDropdown.append('<option value="">Select Sample Type</option>');
                                    options.forEach(function(option) {
                                        selectDropdown.append('<option value="' + option + '">' + option + '</option>');
                                    });
                                } else {
                                    $('#sample_typeLoosing').empty();
                                }
                            } else {
                                $('#sample_typeLoosing').empty();
                            }
                        },
                        error: function(){},
                    })
                }
            }
        });

        $('#create_case_form').on('submit', function(event) {
            event.preventDefault(); // Prevent the form from submitting immediately

            var isWasteType = false;

                if ($('#case_type').val() === 'Waste') {
                    isWasteType = true;
                }

            if (wasteCaseCount > 0 && isWasteType) {
                alert('Only one Waste Case can be created.');
            } else {
                this.submit(); // Submit the form if the condition is not met
            }
        });

        fetchPackedCaseTable();
    }, 2000);

    function getSampleType(barcodeCode) {
        $.ajax({
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}",
            },
            dataType: 'json',
            cache: false,
            beforeSend: function(){
                loaderShow()
            },
            url: route('screening.get-sample-type'),
            data: {
                ucn: barcodeCode,
            },
            success: function (response) {
                if(response && response.success) {
                    if(response.data) {
                        loaderShow(1);
                        // updateSampleTypeDropdown(response.data);
                    } else {
                        $('#sample_typeCoring').empty();
                    }
                } else {
                    $('#sample_typeCoring').empty();
                }
            },
            error: function(){},
        })
    }

    function updateSampleTypeDropdown(options) {
        var selectDropdown = $('#sample_typeCoring');
        selectDropdown.empty();
        selectDropdown.append('<option value="">Select Sample Type</option>');
        options.forEach(function(option) {
            selectDropdown.append('<option value="' + option + '">' + option + '</option>');
        });
    }

    $('#btn_add_coring_units').click( function () {
        var UCN = $('#barcodeInputCoring').val();
        // var sampleType = $('#sample_typeCoring').val();

        $.ajax({
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}",
            },
            dataType: 'json',
            beforeSend: function(){
                loaderShow()
            },
            url: route('createCoringUnits'),
            data: {
                scanCode: UCN,
                // sampleType: sampleType
            },
            success: function (response) {
                loaderShow(1);
                if(response.statusCode == 200) {
                    location.reload();
                } else {
                    alert(response.message);
                }

            },
            error: function(){},
        })
    });

    // $('body').on('keyup', '#pheblotomy', function () {
    //     if($(this).val() !== ''){
    //         $('.scan_sample').removeClass('d-none');
    //         $('#btn_scan_phablotomy').addClass('d-none');
    //         $('#btn_scan_phablotomy').prop('disabled', true);
    //         needtoscansamples();
    //     }
    //     else{
    //         $('.scan_sample').addClass('d-none');
    //         $('#btn_scan_phablotomy').prop('disabled', false);
    //     }
    // });

    // $('body').on('click', '#btn_scan_phablotomy', function () {
    //     var UCN = $('#pheblotomy').val();
    //     if(UCN === ''){
    //         alert('Please add value in barcode to scan!');
    //         return;
    //     }
    //     // var sampleType = $('#sample_typeCoring').val();
    //     $.ajax({
    //         type: 'POST',
    //         headers: {
    //             'X-CSRF-TOKEN': "{{ csrf_token() }}",
    //         },
    //         dataType: 'json',
    //         beforeSend: function() {
    //             loaderShow();
    //         },
    //         url: route('pheblotomy_search'),
    //         data: {
    //             scanCode: UCN,
    //             // sampleType: sampleType
    //         },
    //         success: function(response) {
    //             loaderShow(1);
    //             if (response.statusCode == 200) {
    //                 var selector = '#pheb' + response.message;
    //                 var element = $('body').find(selector);
    //                 element.fadeOut();
    //                 appendCoring();
    //                 $('.scan_sample').removeClass('d-none');
    //             } else {
    //                 alert(response.message);
    //             }
    //         },
    //         error: function() {
    //             console.error('AJAX request failed.');
    //         },
    //     });
    // });

    function appendCoring() {
        $.ajax({
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}",
            },
            dataType: 'json',
            cache: false,
            beforeSend: function() {
                loaderShow();
            },
            url: route('fetchCoring'),
            success: function(response) {
                var html = '';
                response.forEach(function(unit) {
                    html += `<tr>
                    <td>${unit.ucn}</td>
                    <td>${unit.created_at}</td>
                    <td>${unit.timeDifference}</td>
                    <td><button type="button" class="btn btn-primary btn-sm rounded-circle" onclick="removeCoringUnit('${unit.ucn}',this)" data-bs-toggle="tooltip" data-bs-placement="top" title="Move to waste unit"><i class="fa fa-trash bg-transparent"></i></button></td>
                    </tr>`;
                });
                $('.coring_append').html(html).show('slow');
                $('#pheblotomy').val('');
                $('.scan_sample').addClass('d-none');
                $('#btn_scan_phablotomy').prop('disabled', false);
                loaderShow(1);
            },
            error: function(jqXHR, textStatus, errorThrown) {
            }
        });
    }
    
    function appendWaste() {
        $.ajax({
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}",
            },
            dataType: 'json',
            cache: false,
            beforeSend: function() {
                loaderShow();
            },
            url: route('fetchWaste'),
            success: function(response) {
                var html = '';
                response.forEach(function(unit) {
                    html += `<tr ` + (unit.packed_case_id ? 'style="display:none;' : '"') + `>
                    <td>${unit.ucn}</td>
                    <td>${unit.reason_waste}</td>
                    </tr>`;
                });
                $('.waste_units').html(html).show('slow');
                loaderShow(1);
            },
            error: function(jqXHR, textStatus, errorThrown) {
            }
        });
    }

    $('#btn_add_loose_units').click(function () {
        var UCN = $('#barcodeInputLoosing').val();
        // var sampleType = $('#sample_typeLoosing').val();

        $.ajax({
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}",
            },
            dataType: 'json',
            cache: false,
            beforeSend: function(){
                loaderShow()
            },
            url: route('createLoosingUnits'),
            data: {
                scanCode: UCN,
                // sampleType: sampleType
            },
            success: function (response) {
                location.reload();
            },
            error: function(){},
        })
    });

    $('#createCase').click(function() {
        var caseValue = $('#case').val();
        var filledIndexes = [];
        var resultTable = '<table class="table"><tr><th>Index</th><th>UCN</th></tr>';
        var index = 1;


        $('#boxes input[type="text"]').filter(function() {
            return $(this).val() !== '';
        }).each(function() {
            var value = $(this).val();
            resultTable += '<tr>';
            resultTable += '<td>' + index + '</td>';
            resultTable += '<td>' + value + '</td>';
            resultTable += '</tr>';
            index++;
        });
        resultTable += `</table>`;

        var html = `<strong>Case : ` + caseValue + `<strong><br>` + resultTable;
        $('#caseData').prepend(html);
    });

    function searchLosingUnit() {
        var loosing_unit = $('#loosing_unit').val();
        var case_id = $('#case').find(':selected').val();
        var type = $('#case').find(':selected').data('type');

        var pushcasearr = [];
        var emptycheck = 'no';
        $.each($('.alltextsucn'), function() {
            if ($(this).val() === '') {
                emptycheck = 'yes';
                pushcasearr.push('');
            } else {
                pushcasearr.push($(this).val());
            }
        });

        $.ajax({
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}",
            },
            dataType: 'json',
            cache: false,
            beforeSend: function() {
                loaderShow();
            },
            url: route('find_loosing_unit'),
            data: {
                scanCode: loosing_unit,
                case_id: case_id,
                type: type,
                cases_loosing: pushcasearr
            },
            success: function(response) {
                if (response.statusCode === 200) {
                    $.each($('.alltextsucn'), function() {
                        if ($(this).val() === loosing_unit) {
                            return false;
                        } else if ($(this).val() === '') {
                            $(this).val(loosing_unit);
                            return false;
                        }
                    });
                    addtoCase();
                    var selector = (type === 'Waste') ? '#waste' + loosing_unit : '#loose' + loosing_unit;
                    var element = $('body').find(selector);
                    element.fadeOut();
                    fetchPackedCaseTable();
                } else {
                    alert(response.message);
                }

                loaderShow(1);
                $('#loosing_unit').val('');
            },
            error: function() {
                loaderShow(1);
                $('#loosing_unit').val('');
            },
        });
    }

    function debounce(func, wait) {
        var timeout;
        return function() {
            const context = this, args = arguments;
            clearTimeout(timeout);
            timeout = setTimeout(function() {
                func.apply(context, args);
            }, wait);
        };
    }

    $('body').on('keyup', '#loosing_unit', debounce(function() {
        var value = $(this).val().trim();
        if (value !== '') {
            if($('#searchLoosing').css('display') === 'none'){
                removeFromCase();
            }
            else{
                searchLosingUnit();
            }
        }
    }, 1500));

    function addtoCase(){

        var loosing_unit = $('#loosing_unit').val();
        var case_id = $('#case').find(':selected').val();

        var pushcasearr = [];
        $.each($('.alltextsucn'), function(){
            if($(this).val() === ''){
                emptycheck = 'yes';
                pushcasearr.push('');
            }
            else{
                pushcasearr.push($(this).val());
            }
        });

        $.ajax({
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}",
            },
            dataType: 'json',
            cache: false,
            url: route('add_to_packed_case'),
            data: {
                scanCode: loosing_unit,
                case_id : case_id,
                cases_loosing : pushcasearr
                // sampleType: sampleType
            },
            success: function (response) {
            },
            error: function(){loaderShow(1);$('#loosing_unit').val('');},
        });
    }

    function removeFromCase() {
        var loosing_unit = $('#loosing_unit').val();
        var case_id = $('#case').find(':selected').val();

        $.each($('.alltextsucn'), function() {
            if ($(this).val() === loosing_unit) {
                $(this).val('');
            }
        });

        var pushcasearr = [];
        $.each($('.alltextsucn'), function() {
            if ($(this).val() === '') {
                emptycheck = 'yes';
                pushcasearr.push('');
            } else {
                pushcasearr.push($(this).val());
            }
        });

        $.ajax({
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}",
            },
            dataType: 'json',
            cache: false,
            url: route('add_to_packed_case'),
            data: {
                scanCode: loosing_unit,
                cases_loosing: pushcasearr,
                case_id: case_id,
                delete: 'yes'
            },
            success: function(response) {
                var selectorloose = '#loose' + loosing_unit;
                var elementloose = $('body').find(selectorloose);
                elementloose.fadeIn();
                fetchPackedCaseTable();
            },
            error: function() {
                loaderShow(1);
                $('#loosing_unit').val('');
            },
        });

        $('#loosing_unit').val('');
    }

    function fetchCases(id){
        $.ajax({
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}",
            },
            dataType: 'json',
            cache: false,
            beforeSend: function(){
                // loaderShow()
            },
            url: route('fetchcasesingle'),
            data: {
                case_id: id,
            },
            success: function (response) {
                if(response.statusCode === 400){
                    $('.alltextsucn').val('');
                }
                else{
                    var html = '';
                    response.forEach(function(unit) {
                        html += '<div class="d-flex" id="boxes">';
                        unit.forEach(function(value){
                            html += `
                            <div class="pe-5 border-bottom-0 mb-3 mt-2">
                                    <input type="text" readonly class="alltextsucn form-control" name="cases_loose[]" value="${value}" style="width:110px;"/>
                                    </div>
                                `;
                        });
                        html += '</div>';
                    });
                    $('.newcomponent').html(html);
                }
                loaderShow(1);
            },
            error: function(){},
        });
    }

    function fetchPackedCaseTable(){
        $.ajax({
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}",
            },
            dataType: 'json',
            cache: false,
            url: route('fetch_packed_cases_table'),
            success: function(response) {
            },
            error: function(jqXHR, textStatus, errorThrown) {
                $('.packed_case_table').html(jqXHR.responseText);
            }
        });
    }

    checkNewCases();
    // Flag to check if checkNewCases has been called
    var hasCalledNewCases = false;

    function checkNewCases() {
        $.ajax({
            url: '{{route('donor.inventory.fetchshipments')}}',
            type: 'GET',
            beforeSend: function() {
                // loaderShow();
            },
            success: function(response) {
                if(response.statusCode === 400){
                    location.reload();
                }
                else{
                    $('.shipmentarrival').empty().append(response); // Fixed the typo from aapend to append
                }
            }
        });
    }

    function needtoscansamples(){
        var value = $('body').find('#pheblotomy').val();
        $.ajax({
            url : '{{url('admin/cases/sample_movements')}}/'+value,
            type : 'GET',
            beforeSend : function (){
                // $('#btn_scan_phablotomy').prop('disabled', true);
            },
            success : function(response){
                console.log(response);
                let confirmedCount = (response.match(/Added/g) || []).length;

                // If "Confirmed" is found 3 times, execute the logic
                if (confirmedCount >= 3) {
                    $('#btn_scan_phablotomy').prop('disabled', false);
                }
                $('#needtoscansamples').html(response);
            }
        });
    }

    $('body').on('click', '.sample_update', function(e){
        e.preventDefault();
        var href = $(this).attr('href');
        $.ajax({
            url : href,
            beforeSend : function(){
                loaderShow();
            },
            success : function(){
                loaderShow(1);
                needtoscansamples();
            }
        })
    })
</script>
@endpush