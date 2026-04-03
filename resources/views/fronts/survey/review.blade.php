@extends('fronts.layouts.survey')
@section('front-title')
    {{ __('messages.web.survey') }}
@endsection
@section('front-content')
    @php
        $styleCss = 'style';
    @endphp
    <style>
        .radio-item {
  display: inline-block;
  position: relative;
  padding: 0 6px;
  margin: 10px 0 0;
}

.radio-item input[type='radio'] {
  display: none;
}

.radio-item label {
  color: #666;
  font-weight: normal;
}

.radio-item label:before {
  content: " ";
  display: inline-block;
  position: relative;
  top: 5px;
  margin: 0 5px 0 0;
  width: 20px;
  height: 20px;
  border-radius: 11px;
  border: 2px solid #0099FB;
  background-color: transparent;
}

.radio-item input[type=radio]:checked + label:after {
  border-radius: 11px;
  width: 12px;
  height: 12px;
  position: absolute;
  top: 9px;
  left: 10px;
  content: " ";
  display: block;
  background: #0099FB;
}
    </style>
    <div class="col-md-12 mb-3">
        <a href="{{route('queue.index')}}" class="btn btn-primary btn-md float-end">Back</a>
    </div>
    <div class="col-md-12">
        <div class="card-header text-center">
            <h2>{{$category->name }} Question Review</h2>
        </div>
        <div class="card-header text-justify">
            Donor Name  : {{$screening_visitor->donor->first_name.' '.$screening_visitor->donor->last_name  }}<br/>
            Date  : {{$screening_visitor->visit_datetime  }}
        </div>
        <div class="card-body">
            @if(session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif

            @if(session()->has('error'))
                <div class="alert alert-danger">
                    {{ session()->get('error') }}
                </div>
            @endif
        </div>
        @php $disabled = isset($status->status) && $status->status == 'review' ? 'yes' : 'no'; @endphp
            @csrf
            @if($data->isNotEmpty())
                @foreach($data as $question)
                    @if(!empty($question->field))
                        <div class="card mb-4">
                            <div class="card-header">{{ $question->question }}</div>
                            <input type="hidden" name="scope_id" value="1">
                            <div class="card-body">
                                <div class="row">
                                    @foreach($question->field as $index => $field)
                                        @php
                                            $inputValue = $field->submition->input ?? null;
                                            $options = json_decode($field->options ?? '[]', true);
                                            $disabled = 'disabled';
                                        @endphp

                                        <div class="col-sm-12 mb-3">
                                            <div class="form-group">
                                                <label for="question_{{ $field->id }}">
                                                    <b>Q - {{ $loop->iteration }}</b>. {{ $field->input }}
                                                </label>
                                                <button type="button" class="text-to-speech-btn" data-question="{{ $field->input }}">
                                                    <i class="fa fa-play-circle"></i>
                                                </button>

                                                @if(!in_array($field->type, ['Yes/No', 'select', 'radio', 'checkbox', 'FormUpload']))
                                                    <!-- Generic Input -->
                                                    <input type="{{ $field->type }}" name="questions[{{ $field->slug }}][input]"
                                                        class="form-control mb-2"
                                                        value="{{ $inputValue }}" {{ $disabled }} />
                                                    @if(!empty($field->form_id))
                                                        <?php $form_submission_get = App\Models\FormSubmission::where('form_id', $field->form_id)->where('visit_id', $screening_visitor->visitId)->first(); ?>
                                                        @if(isset($form_submission_get->id))
                                                            <iframe src="{{ route('forms.submissions.load', ['id' => $form_submission_get->id]) }}" frameborder="0" style="border: none; width: 100%; height: 500px;"></iframe>
                                                        @endif
                                                    @endif
                                                @endif
                                                <!-- Warning Message -->
                                                @if($field->correct_answer && $field->correct_answer !== $inputValue)
                                                    <div class="text-danger mt-2">
                                                        Deferral: {{ $field->deferral }}
                                                        <input type="hidden" name="form_id" id="form_id" value="{{$field->form_id}}">
                                                        <button class="btn btn-danger charly-button">Apply Deferral</button>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            @else
                <p>No questions available.</p>
            @endif

        <!-- Add a modal at the end of your Blade template -->
        <div class="modal fade" id="charlyModal" tabindex="-1" role="dialog" aria-labelledby="charlyModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="charlyModalLabel">Deferral Modal</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- Radio buttons for selection -->
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="deferType" id="permanent" value="1" checked>
                            <label class="form-check-label" for="permanent">
                                Permanent
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="deferType" id="temporary" value="2">
                            <label class="form-check-label" for="temporary">
                                Temporary
                            </label>
                        </div>
                        <!-- Input box for temporary selection -->
                        <div class="form-group" id="temporaryInput" style="display: none;">
                            <label for="deferralDays">Deferral Days:</label>
                            <input type="number" class="form-control" id="deferralDays" placeholder="Please enter deferral days">
                        </div>
                    </div>
                    <input type="hidden" id="donorID" name="donorID" value="{{$screening_visitor->donor->id}}">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="submitTemp">Submit</button>
                    </div>
                </div>
            </div>
        </div>


    </div>
@endsection
@push('js-scripts')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function() {
        // Handle click event for Charly button
        $('.charly-button').click(function(event) {
            // Prevent the default form submission behavior
            event.preventDefault();
            // Show the modal
            $('#charlyModal').modal('show');
        });

        $('.text-to-speech-btn').on('click', function () {
            var questionText = $(this).data('question');
            speak(questionText);
        });

        function speak(text) {
            var synth = window.speechSynthesis;
            var utterance = new SpeechSynthesisUtterance(text);
            synth.speak(utterance);
        }
    });
</script>
<script>
    $(document).ready(function() {
        // Show/hide temporary input box based on radio button selection
        $('input[name="deferType"]').change(function() {
            if ($(this).val() === '2') {
                $('#temporaryInput').show();
            } else {
                $('#temporaryInput').hide();
            }
        });

        // Handle submission of temporary input
        $('#submitTemp').click(function() {
            var tempValue = $('#deferralDays').val();
            var deferType = $('input[name="deferType"]:checked').val();
            var form_id = $('#form_id').val();

            // Send AJAX request
            $.ajax({
                url: "{{ route('front.survey.surveydeferralsave') }}",
                method: "POST",
                data: {
                    tempValue: tempValue,
                    deferType: deferType,
                    form_id:form_id,
                    donorId: $('#donorID').val(),
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    // Handle success response
                    console.log(response);
                    // Optionally, close the modal or perform other actions
                    $('#charlyModal').modal('hide');
                },
                error: function(xhr, status, error) {
                    // Handle error response
                    console.error(xhr.responseText);
                }
            });
        });
        
        // Handle click event for Charly button
        $('.charly-button').click(function(event) {
            // Prevent the default form submission behavior
            event.preventDefault();
            // Show the modal
            $('#charlyModal').modal('show');
        });

        $('.text-to-speech-btn').on('click', function () {
            var questionText = $(this).data('question');
            speak(questionText);
        });

        function speak(text) {
            var synth = window.speechSynthesis;
            var utterance = new SpeechSynthesisUtterance(text);
            synth.speak(utterance);
        }
    });
</script>

<script>
    $(document).ready(function () {
        $('.text-to-speech-btn').on('click', function () {
            var questionText = $(this).data('question');
            speak(questionText);
        });

        function speak(text) {
            var synth = window.speechSynthesis;
            var utterance = new SpeechSynthesisUtterance(text);
            synth.speak(utterance);
        }
    });
</script>
    <script>

        function setFileUploadImage(ele, response){
            $(ele).show();
            const {type, file_url} = response;
            if(type.match(/image/) !== null) {
                $(ele).attr({'src': file_url, alt: 'Responsive image'});
                imageSrc = file_url;
            } else if(type.match(/pdf/) !== null) {
                imageSrc = '/images/upload-file/pdf.png';
                $(ele).attr({'src': imageSrc, alt: 'PDF File'});
            } else if(type.match(/msword/) !== null) {
                imageSrc = '/images/upload-file/word.png';
                $(ele).attr({'src': imageSrc, alt: 'Word File'});
            } else if(type.match(/powerpoint/) !== null) {
                imageSrc = '/images/upload-file/ppt.png';
                $(ele).attr({'src': imageSrc, alt: 'Powerpoint File'});
            } else if(type.match(/spreadsheetml|excel/) !== null) {
                imageSrc = '/images/upload-file/excel.png';
                $(ele).attr({'src': imageSrc, alt: 'Spreadsheet File'});
            } else {
                imageSrc = '';
                $(ele).hide();
            }
            return imageSrc;
        }

        function uploadFile(formdata, {success, error, beforeSend, progressbar}) {
            $.ajax({
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                xhr: function() {
                    var xhr = new window.XMLHttpRequest();

                    xhr.upload.addEventListener("progress", function(evt) {
                        if (evt.lengthComputable) {
                            var percentComplete = evt.loaded / evt.total;
                            percentComplete = parseInt(percentComplete * 100);

                            progressbar(percentComplete);

                        }
                    }, false);

                    return xhr;
                },
                dataType: 'json',
                cache: false,
                beforeSend: beforeSend,
                url: '/uploads/file',
                data: formdata,
                processData: false,
                contentType: false,
                // enctype: 'multipart/form-data',
                success: success,
                error: error,
            });
        }


        function onChangeUploadEachState($event) {
            const { target } = $event;
            const fileList = target.files;

            if (!fileList.length) return;

            const question_id = $(this).data('question_id');
            const file_row_index = $(this).data('file_row_index');
            const filename = $(`#fileUpload-filename-input-${question_id}-${file_row_index}`).val();

            var formData = new FormData();
            const file = fileList[0];
            formData.append("file", file);
            formData.append("filename", filename);

            uploadFile(formData, {
                success: function(response) {

                    // this.form[name][category][index][each] = data; //data.file;
                    $(`#fileUpload-data-input-${question_id}-${file_row_index}`).val( JSON.stringify(response) );

                    const fileImageEle = $(`#fileImage-${question_id}-${file_row_index}`);
                    var imageSrc = setFileUploadImage(fileImageEle, response);
                    $(`#fileUpload-upload_document-input-${question_id}-${file_row_index}`).val(imageSrc);

                    $(`#fileUpload-link-${question_id}-${file_row_index} #download-label`).text(response.file);
                    $(`#fileUpload-link-${question_id}-${file_row_index}`).attr({
                        href: response.file_url,
                        download: response.file,
                    }).show();

                    $(target).removeAttr("disabled");
                },
                error: function(err) {
                    $(target).attr("disabled","disabled");
                },
                beforeSend: function() {
                    $(target).attr("disabled","disabled");
                    $(`#fileUpload-progress-bar-${question_id}`).css('width','0%');
                },
                progressbar: function(percentage) {
                    $(`#fileUpload-progress-bar-${question_id}`).css('width',percentage+'%');
                }
            });
        }
        function onChangeUploadFilename($event) {
            const question_id = $(this).data('question_id');
            const file_row_index = $(this).data('file_row_index');
            const inputFile = $(`#fileUpload-upload_document-fileinput-${question_id}-${file_row_index}`);
            if($(this).val() === '') {
                $(inputFile).attr("disabled","disabled");
            } else {
                $(inputFile).removeAttr("disabled");
            }
        }
        function onClickUploadEachState($event) {
            const question_id = $(this).data('question_id');
            const file_row_index = $(this).data('file_row_index');
            const filename = $(`#fileUpload-filename-input-${question_id}-${file_row_index}`).val();

            if (filename === '') {
                $event.preventDefault();
            }
        }
        $('body').on('change', '.fileUpload-inputfile',onChangeUploadEachState);
        $('body').on('click', '.fileUpload-inputfile', onClickUploadEachState);
        $('body').on('change', '.fileUpload-inputtextfilename',onChangeUploadFilename);

        const uid = function(){
            return Date.now().toString(36) + Math.random().toString(36).substr(2);
        }
        const templateClones = {};
        $(`.enable_subform-Addbtn, .enable_subform-Addbtn i`).on('click', function(event){
            const { target } = event;
            var question_id = null;
            if(target.tagName === 'I') {
                const ele = $(this).parent();

                question_id = $(ele).data('question_id');
            } else {
                const { dataset } = target;
                question_id = dataset.question_id
            }

            const templateForm = $(`template#template-form-container-${question_id}`).contents();
            const templateFormClone = templateForm.clone();
            templateClones[question_id] = uid();
            templateFormClone.html(function(i, oldHTML) {
                return oldHTML ? oldHTML.replace(/\!!index!!/g, templateClones[question_id]) : oldHTML;
            });

            $(`#question-form-container-${question_id} table tbody#tbody`).append(
                $(templateFormClone).find('tbody').html()
            );

            // Swal.fire('new box added successfully');
        });

        $('body').on('click', '.formBoxCloseBtn', function () {
            $(this).parent().parent().remove();
            // Swal.fire('box remove successfully');
        });
        $('body').on('click', '.formDuplicateBtn', function () {
            var parent = $(this).parent().parent();
            var parent_uid = parent.data('id');
            var question_id = parent.data('question_id');

            templateClones[question_id] = uid();
            const parentClone = $(parent).clone();
            parentClone.attr('id', 'row-id-'+templateClones[question_id]);
            parentClone.attr('data-id', templateClones[question_id]);
            parentClone.html(function(i, oldHTML) {
                return oldHTML ? oldHTML.replaceAll(`${parent_uid}`, templateClones[question_id]) : oldHTML;
            });

            $(parentClone).insertAfter( $( parent ) );

            var allInput = $(parent).find('input:not([type=hidden]), select');

            $(allInput).each(function(index, ele) {
                var name = $(ele).attr('name');
                var newname = name.replaceAll(`${parent_uid}`, templateClones[question_id]);
                var tagname = $(ele)[0].tagName;
                if ( tagname === 'INPUT' ) {
                    var type = $(ele).attr('type');
                    if(['radio', 'checkbox'].indexOf(type) != -1) {
                        var value = $(ele).val();

                        if( $(ele).is(':checked') ) {
                            $(`input[name="${newname}"]input[value="${value}"]`).attr('checked', 'checked');
                        } else {
                            $(`input[name="${newname}"]input[value="${value}"]`).removeAttr('checked');
                        }
                    } else {
                        // input
                        $(`input[name="${newname}"]`).val( $(ele).val() );
                    }
                } else if(tagname === 'SELECT') {
                    // select
                    $(`select[name="${newname}"]`).val( $(ele).val() );
                }

            });




        });

        const templatefileClones = {};
        $(`.file_rows-Addbtn, .file_rows-Addbtn i`).on('click', function(event){
            const { target } = event;
            var question_id = null;
            if(target.tagName === 'I') {
                const ele = $(this).parent();

                question_id = $(ele).data('question_id');
            } else {
                const { dataset } = target;
                question_id = dataset.question_id
            }

            const templateForm = $(`template#template-filerows-container-${question_id}`).contents();
            const templateFormClone = templateForm.clone();
            templatefileClones[question_id] = uid();
            templateFormClone.html(function(i, oldHTML) {
                return oldHTML ? oldHTML.replace(/\!!index!!/g, templatefileClones[question_id]) : oldHTML;
            });

            $(`#question-filerows-container-${question_id} table tbody#tbody`).append(
                $(templateFormClone).find('tbody').html()
            );

            // Swal.fire('new box added successfully');
        });

        $('body').on('click', '.filerowsBoxCloseBtn', function () {
            $(this).parent().parent().remove();
            // Swal.fire('box remove successfully');
        });
        $('body').on('click', '.filerowsDuplicateBtn', function () {
            var parent = $(this).parent().parent();
            var parent_uid = parent.data('id');
            var question_id = parent.data('question_id');

            templatefileClones[question_id] = uid();
            const parentClone = $(parent).clone();
            parentClone.attr('id', 'row-id-'+templatefileClones[question_id]);
            parentClone.attr('data-id', templatefileClones[question_id]);
            parentClone.html(function(i, oldHTML) {
                return oldHTML ? oldHTML.replaceAll(`${parent_uid}`, templatefileClones[question_id]) : oldHTML;
            });

            $(parentClone).insertAfter( $( parent ) );


        });

        $(document).on('change','.yesNoRadio', function(){
            let val = $(this).val();

            let question_id = $(this).data('question_id');
            $(`.warning_message_${question_id}_for_${val}`).show();
        });
    </script>
@endpush
