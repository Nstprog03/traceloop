@extends('fronts.layouts.survey')
@section('front-title')
    {{ __('messages.web.survey') }}
@endsection
@section('front-content')
    @php
        $styleCss = 'style';
    @endphp
    <div class="col-md-12 mb-3">
        <a href="{{route('queue.index')}}" class="btn btn-primary btn-md float-end">Back</a>
    </div>
    <div class="col-md-12">
        <livewire:quiz-wizard
            slug="{{ $slug }}"
        />
    </div>
@endsection

@push('js-scripts')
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
                console.log(ele, question_id);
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
                console.log(ele, question_id);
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
    </script>
@endpush
