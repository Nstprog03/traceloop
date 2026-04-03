<div class="row" id="formfield-container">
    <div class="col-sm-12 mt-3">
        <label for="title">Sub Question<sup style="color: red; font-size: 20px; position: relative; top: 0px;">*</sup></label>
        <table class="table table-bordered">
            <thead>
            <tr>
                <th width="35%">Input</th>
                <th width="20%">Type</th>
                <th width="35%">Options</th>
                <th width="10%" class="text-center">
                    <button class="btn btn-primary" id="addBtn" type="button"> <i class="fa fa-plus"></i> Column </button>
                </th>
            </tr>
            </thead>
            <tbody id="tbody">
                
                @if(isset($question->fields) && count($question->fields)>0)
                    @php($options = ['text','Yes/No','file','UCN','PrintBleed','FormUpload','Pass/Fail','select','radio','checkbox','number','email','password','search','url','tel','date','time','range','color'])
                    @php($yesNoOptions = ['yes','no'])
                    @foreach($question->fields as $rowIdx => $field)
                        <tr id="R{{$rowIdx}}">
                            <td aria-colindex="1" role="cell" class="">
                                <input id="modal-name-input{{$rowIdx}}" data-rowid="{{$rowIdx}}" required name="fields[{{$rowIdx}}][input]" type="text"
                                    placeholder="Enter Input" class="mb-2 mr-sm-2 mb-sm-0 form-control fields-input"
                                    aria-describedby="modal-input-1-live-feedback" value="{{isset($field['input']) ? $field['input'] : ''}}">
                                <input data-rowid="{{$rowIdx}}" name="fields[{{$rowIdx}}][slug]" type="hidden" class="fields-input-slug"
                                    value="{{isset($field['slug']) ? $field['slug'] :  md5(microtime().rand())}}"/>                                
                            </td>
                            <td aria-colindex="2" role="cell" class="">
                                <select id="input-type{{$rowIdx}}" data-rowid="{{$rowIdx}}" name="fields[{{$rowIdx}}][type]"
                                    class="mb-2 mr-sm-2 mb-sm-0 form-control fields-type" aria-describedby="input-3-live-feedback" 
                                    @if(isset($field['type']) && $field['type'] == 'Yes/No') has-warning="1" @endif
                                    @if(isset($field['type']) && $field['type'] == 'FormUpload') has-formuploads="1" @endif
                                    >
                                    <option disabled="disabled" value="">Select Type</option>
                                    @foreach($options as $option)
                                        <option value="{{$option}}" {{ isset($field['type']) && $field['type'] == $option ? 'selected="selected"' : ''}}>{{ucwords($option)}}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td aria-colindex="3" role="cell" class="w40p">
                                <input id="fields-{{$rowIdx}}" data-rowid="{{$rowIdx}}" data-type="{{isset($field['type']) ? $field['type'] : ''}}" class="fields-options" name="fields[{{$rowIdx}}][options]" placeholder="add options" value="{{isset($field['options']) ? $field['options'] : '[]'}}">
                            </td>
                            <td>
                                <button class="btn btn-danger remove" type="button" {{$rowIdx==0 ? 'disabled="disabled"' : ''}}>Remove</button>
                            </td>
                        </tr>
                        @if(isset($field['type']) && $field['type'] == 'Yes/No')
                        <tr id="warning-mms-tr-{{$rowIdx}}">
                            <td></td>
                            <td>
                                <select id="input-warning_for{{$rowIdx}}" data-rowid="{{$rowIdx}}" name="fields[{{$rowIdx}}][warning_for]"
                                    class="mb-2 mr-sm-2 mb-sm-0 form-control form-control-sm fields-warning_for" aria-describedby="input-3-live-feedback">
                                    <option disabled="disabled" value="">Warning for?</option>
                                    @foreach(['Yes', 'No'] as $option)
                                        <option value="{{$option}}" {{ isset($field['warning_for']) && $field['warning_for'] == $option ? 'selected="selected"' : ''}}>{{ucwords($option)}}</option>
                                    @endforeach
                                </select>                           
                            </td>
                            <td colspan=2>
                                <input id="input-warning_message{{$rowIdx}}" data-rowid="{{$rowIdx}}" required name="fields[{{$rowIdx}}][warning_message]" type="text"
                                    placeholder="Here type warning message for Yes/No" class="mb-2 mr-sm-2 mb-sm-0 form-control form-control-sm fields-warning_message"
                                    aria-describedby="modal-input-1-live-feedback" value="{{isset($field['warning_message']) ? $field['warning_message'] : ''}}">                           
                            </td>
                        </tr>
                        @endif
                        @if(isset($field['type']) && $field['type'] == 'FormUpload')
                        <tr id="formuploads-mms-tr-{{$rowIdx}}">
                            <td></td>
                            <td>
                                <select id="input-form_id{{$rowIdx}}" data-rowid="{{$rowIdx}}" name="fields[{{$rowIdx}}][form_id]"
                                    class="mb-2 mr-sm-2 mb-sm-0 form-control form-control-sm fields-form_id" aria-describedby="input-3-live-feedback">
                                    <option disabled="disabled" value="">Select Form?</option>
                                    @foreach($forms as $key => $option)
                                        <option value="{{$key}}" {{ isset($field['form_id']) && $field['form_id'] == $key ? 'selected="selected"' : ''}}>{{ucwords($option)}}</option>
                                    @endforeach
                                </select>                           
                            </td>
                            <td colspan=2></td>
                        </tr>
                        @endif
                    @endforeach
                @endif
                
            </tbody>
        </table>        
    </div>
</div>
@push('js-scripts')

<script>
    $(document).ready(function () {

        const uid = function(){
            return Date.now().toString(36) + Math.random().toString(36).substr(2);
        }

        const inputTypeElechangeEvent = function(event) {
            const { target } = event;
            const {dataset: { rowid }} = target;
            
            var _input = document.querySelector(`input[id=fields-${rowid}]`);
            var _tagify = new Tagify( _input );

            _tagify.setDisabled( ['select','radio','checkbox'].indexOf(target.value) === -1 );

            _tagify.removeAllTags();
        }
  
      // Denotes total number of rows
      var rowIdx = {{ isset($question) && $question->fields ? count($question->fields) : 0}};
  
      // jQuery button click event to add a row
      $('#addBtn').on('click', function () {
  
        // Adding a row inside the tbody.
        $('#tbody').append(`<tr id="R${rowIdx}">
                                <td aria-colindex="1" role="cell" class="">
                                    <input id="modal-name-input${rowIdx}" data-rowid="${rowIdx}" required name="fields[${rowIdx}][input]" type="text"
                                        placeholder="Enter Input" class="mb-2 mr-sm-2 mb-sm-0 form-control fields-input"
                                        aria-describedby="modal-input-1-live-feedback">
                                    <input data-rowid="${rowIdx}" name="fields[${rowIdx}][slug]" type="hidden" class="fields-input-slug"
                                        value="${uid()}"/>
                                </td>
                                <td aria-colindex="2" role="cell" class="">
                                    <select id="input-type${rowIdx}" data-rowid="${rowIdx}" name="fields[${rowIdx}][type]"
                                        class="mb-2 mr-sm-2 mb-sm-0 form-control fields-type" aria-describedby="input-3-live-feedback">
                                        <option disabled="disabled" value="">Select Type</option>
                                        <option value="text">Text</option>
                                        <option value="Yes/No">Yes/No</option>
                                        <option value="file">file</option>
                                        <option value="UCN">UCN</option>
                                        <option value="PrintBleed">PrintBleed</option>
                                        <option value="FormUpload">FormUpload</option>
                                        <option value="Pass/Fail">Pass/Fail</option>
                                        <option value="select">Select</option>
                                        <option value="radio">Radio</option>
                                        <option value="checkbox">Checkbox</option>
                                        <option value="number">Number</option>
                                        <option value="email">Email</option>
                                        <option value="password">Password</option>
                                        <option value="search">Search</option>
                                        <option value="url">Url</option>
                                        <option value="tel">Tel</option>
                                        <option value="date">Date</option>
                                        <option value="time">Time</option>
                                        <option value="range">Range</option>
                                        <option value="color">Color</option>
                                    </select>
                                </td>
                                <td aria-colindex="3" role="cell" class="w40p">
                                    <input id="fields-${rowIdx}" data-rowid="${rowIdx}" class="fields-options" name="fields[${rowIdx}][options]" placeholder="add options" value="[]">
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-danger remove" type="button" ${rowIdx==0?'disabled="disabled"':''}>Remove</button>
                                </td>
                            </tr>`);

                            var input = document.querySelector(`input[id=fields-${rowIdx}]`);

                            var inputTypeEle = document.getElementById(`input-type${rowIdx}`);
                            
                            tagify =new Tagify( input );
                            tagify.setDisabled( ['select','radio','checkbox'].indexOf(inputTypeEle.value ) === -1 );
                            
                            
                            inputTypeEle.addEventListener('change', inputTypeElechangeEvent);

                            ++rowIdx;

      });


      $('.fields-options').each((elIndex,elInput) => {
        
        var tagifyInput = new Tagify( elInput );
        
        var rowid = elInput.dataset.rowid;
        var inputTypeEle = document.getElementById(`input-type${rowid}`);
                            
        tagifyInput.setDisabled( ['select','radio','checkbox'].indexOf( inputTypeEle.value ) === -1 );

        inputTypeEle.addEventListener('change', inputTypeElechangeEvent);
      })

      
                            
      // jQuery button click event to remove a row.
      $('#tbody').on('click', '.remove', function () {
  
        // Getting all the rows next to the row
        // containing the clicked button
        var child = $(this).closest('tr').nextAll();
  
        // Iterating across all the rows 
        // obtained to change the index
        child.each(function () {
  
          // Getting <tr> id.
          var id = $(this).attr('id');
  
          // Getting the <p> inside the .row-index class.
          var idx = $(this).children('.row-index').children('p');
  
          // Gets the row number from <tr> id.
          var dig = parseInt(id.substring(1));
  
          // Modifying row index.
          idx.html(`Row ${dig - 1}`);
  
          // Modifying row id.
          $(this).attr('id', `R${dig - 1}`);
        });
  
        // Removing the current row.
        $(this).closest('tr').remove();
  
        // Decreasing total number of rows by 1.
        rowIdx--;
      });

      var formfieldContainerDiv = document.getElementById('formfield-container');   

        function setFormContainer(eleIsChecked) {
            // $('#tbody').empty();
            if(eleIsChecked) {
                $(formfieldContainerDiv).show();
                if($('#tbody tr').length == 0) {
                    $('#addBtn').click();
                }
                $('#reply-type-container').show();
                $('#import-via-excel-container').show();
            } else {
                $(formfieldContainerDiv).hide();
                $('#reply-type-container').hide();
                $('#import-via-excel-container').hide();
            }
        }
        $('#enable_subform').change(function() {
            setFormContainer(this.checked);
        });
        setFormContainer(true);
        
        $('select[name=type]').on('change',function (event) {        
            if(event.target.value === 'Label') {
                $('#enable_subform').prop('checked', true);
                $('#enable_subform').prop('required', true);
                setFormContainer(true);
            } else {
                $('#enable_subform').prop('required', false);
            }
        });

        function addYesNoWarningSection(rowid, ele) {
            var hasWarningAttr =  $(ele).attr('has-warning')
            if(typeof hasWarningAttr !== 'undefined' && hasWarningAttr !== false) return;
            let parentTr = $(ele).parents('tr')
            $(ele).attr('has-warning', 1);
            
            $(parentTr).after(
                $(`<tr id="warning-mms-tr-${rowid}"></tr>`)
                .append('<td></td>')
                .append(
                    $('<td></td>')
                    .append(
                        $(`<select name="fields[${rowid}][warning_for]" class="form-control form-control-sm" placeholder="Select Answer"></select>`).append(`<option disabled="disabled" value="">Warning for?</option><option>Yes</option><option>No</option>`)
                    )
                )
                .append(
                    $('<td colspan=2></td>')
                    .append(
                        `<input name="fields[${rowid}][warning_message]" class="form-control form-control-sm" placeholder="Here type warning message for Yes/No" type="text" />`
                    )
                )
            )
        }
        function addFormUploadSection(rowid, ele) {
            var hasWarningAttr =  $(ele).attr('has-formuploads')
            if(typeof hasWarningAttr !== 'undefined' && hasWarningAttr !== false) return;
            let parentTr = $(ele).parents('tr')
            $(ele).attr('has-formuploads', 1);
            console.log('formsOptions', formsOptions);
            $(parentTr).after(
                $(`<tr id="formuploads-mms-tr-${rowid}"></tr>`)
                .append('<td></td>')
                .append(
                    $('<td></td>')
                    .append(
                        $(`<select name="fields[${rowid}][form_id]" class="form-control form-control-sm" placeholder="Select Form"></select>`)
                        .append(`<option disabled="disabled" value="">Select Form?</option>`)
                        .append(`${Object.keys(formsOptions).map(function(key){ return `<option value="${key}">${formsOptions[key]}</option>` })}`)
                    )
                )
                .append('<td colspan=2></td>')
                
            )
        }
        $(document).on('click', '.fields-type', function(){
            var _this = $(this);
            var value = $(this).val();
            var rowid = $(this).data('rowid')
            if(['FormUpload', 'Yes/No'].indexOf(value) == -1 ) {
                $(this).removeAttr('has-warning');
                $(this).removeAttr('has-formuploads');
                
                $(`#warning-mms-tr-${rowid}`).remove();
                $(`#formuploads-mms-tr-${rowid}`).remove();
            } else {
                if(value == 'Yes/No') {
                    addYesNoWarningSection(rowid, _this);
                }
                if(value == 'FormUpload') {
                    addFormUploadSection(rowid, _this);

                }
            }
            
        })
        
    });
</script>
@endpush
