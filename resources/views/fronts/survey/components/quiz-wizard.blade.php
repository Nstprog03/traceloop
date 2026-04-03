<form wire:submit.prevent="save">
@if($isCompleted)
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-6 text-left">Submitted Quiz successfully</div>
                    @if($screening_visitor)
                        <div class="col-6 text-right">visitId: {{$screening_visitor->visitId}}</div>
                    @endif
                <div>
            </div>
            <div class="card-body">
                <div>{{ $slug }} completed successfully</div>
                <p>
                    Check your answers with
                    <a href="{{route('front.survey.review',['slug' => $slug, 'visitId' => $screening_visitor->visitId ])}}">this</a>
                    link
                </p>
            </div>
        </div>
@elseif($isQuizStart)


    @if(!empty($question) && count($question->fields) > 0)
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-6 text-left"> <b>Q - {{$index+1}}</b> {{ $question->question }}</div>
                    @if($screening_visitor)
                        <div class="col-6 text-right">visitId: {{$screening_visitor->visitId}}</div>
                    @endif
                <div>
            </div>
            <div class="card-body">
                <div class="row">
                    @php $fIndex = 1; @endphp
                    @foreach($question->fields as $qIndex => $field)
                        @php
                            $surveyInput = $field->survey ? $field->survey->input : null;
                            $surveyFormFields = $field->survey ? $field->survey->form_fields : null;
                            $surveyFileRows = $field->survey ? $field->survey->file_rows : null;
                            // $slug = $field->category ? $field->category->slug : null;
                        @endphp
                        <div class="col-sm-12 mb-2">
                            <div class="form-group">
                                <div class="main_question">
                                    <div class="row">
                                        <div class="col-sm-8 text-left">
                                            <label for="question_{{ $fIndex }}"><b>Q - {{ $fIndex }}</b>. {{ $field->input }}</label>
                                            <button type="button" class="text-to-speech-btn" data-question="{{ $field->input }}" tabindex="-1" aria-hidden="true">
                                                <i class="fa fa-play-circle"></i>
                                            </button>
                                        </div>
                                        <div class="col-sm-4 text-right">
                                            <input type="hidden" id="form-control" wire:model="answers.{{$qIndex}}.question_id" value="{{$field->id}}" />
                                            @if(!in_array($field->type, ['Yes/No', 'select', 'radio', 'checkbox', 'FormUpload']))
                                                <input type="{{$field->type}}" id="question_{{ $field->id }}" wire:model="answers.{{$qIndex}}.input" class='form-control mb-2 @error("answers.{$qIndex}.input") is-invalid @enderror' value="{{ $surveyInput }}" />
                                            @elseif($field->type === 'Yes/No')
                                                <input type="radio" id="question_{{ $field->id }}_yes" data-question_id="{{ $field->id }}" class='yesNoRadio quiz-wizard question_{{ $field->id }} @error("answers.{$qIndex}.input") is-invalid @enderror'  wire:model="answers.{{$qIndex}}.input" value="yes" <?php if(isset($disabled) && $disabled == 'yes') { echo "disabled"; } ?>  {{$surveyInput=='yes' ? 'checked=checked':''}} style="height: 13px!important;"> <label for="question_{{ $field->id }}_yes" style="cursor: pointer;">Yes</label>
                                                <input type="radio" id="question_{{ $field->id }}_no" data-question_id="{{ $field->id }}" class='yesNoRadio question_{{ $field->id }} @error("answers.{$qIndex}.input") is-invalid @enderror' wire:model="answers.{{$qIndex}}.input" value="no" <?php if(isset($disabled) && $disabled == 'yes') { echo "disabled"; } ?>  {{$surveyInput=='no' ? 'checked=checked':''}} style="height: 13px!important"> <label for="question_{{ $field->id }}_no" style="cursor: pointer;">No</label>
                                            @elseif($field->type === 'FormUpload')
                                                <!-- <input type="file" id="form-control" wire:model="answers.{{$qIndex}}.input" class='form-control mb-2 @error("answers.{$qIndex}.input") is-invalid @enderror' /> -->
                                                <input type="text" id="question_{{ $field->id }}" wire:model="answers.{{$qIndex}}.input" class='form-control answers_{{$qIndex}}_input mb-2 @error("answers.{$qIndex}.input") is-invalid @enderror' value="forms" />
                                            @else
                                                @php
                                                    $options = !empty($field['options']) ? json_decode($field['options']) : [];
                                                @endphp
                                                @if($field->type==='select')
                                                    <select id="question_{{ $field->id }}" class='form-control mb-2 @error("answers.{$qIndex}.input") is-invalid @enderror' wire:model="answers.{{$qIndex}}.input">
                                                        <option>Select</option>
                                                        @foreach($options as $option)
                                                            <option {{ isset($surveyInput) && $option->value === $surveyInput ? 'selected=selected' : '' }} >{{$option->value}}</option>
                                                        @endforeach
                                                    </select>
                                                @elseif($field->type === 'radio' || $field['type'] === 'checkbox')
                                                    @foreach($options as $oIndex =>$option)
                                                        <br/>
                                                        <input type="{{$field->type}}" id="question_{{ $field->id }}" class='question_{{ $field->id }}_{{ $qIndex }}_{{ $oIndex }} @error("answers.{$qIndex}.input") is-invalid @enderror' wire:model="answers.{{$qIndex}}.input" value="{{$option->value}}" style="height: 13px!important" {{ isset($surveyInput) && $option->value === $surveyInput ? 'checked=checked' : '' }} /> {{$option->value}}
                                                    @endforeach
                                                @endif
                                            @endif

                                            @if($field->type == 'Yes/No')
                                                <div class="invalid-feedback warning_message_{{ $field->id }}_for_{{strtolower($field->warning_for)}}" style="display:none;">{{$field->warning_message}}</div>
                                            @endif

                                            @error("answers.{$qIndex}.input")
                                                <div class="invalid-feedback"> input field is required. </div>
                                            @enderror
                                        </div>
                                    </div>

                                    @if($field->type === 'FormUpload')
                                        <div class="row formUpload-html-container" data-field_id="{{$field->id}}" data-qindex="{{$qIndex}}">{!! $field->form->form_data !!}</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @php $fIndex++; @endphp
                    @endforeach
                </div>
            </div>
        </div>
        <br>
    @endif

    <!-- <button type="submit" class="btn btn-primary">Next</button> -->
    <button class="btn btn-primary">@if($index == $question_count-1) Done @else Next @endif</button>


@else
<div>
    <div class="card">
        <div class="card-header">Let's Start</div>
        <div class="card-body">
            <div class="row">
                @if($donor)
                    <div>
                        <h3 class="text-lg text-gray-900 text-bold">{{$donor->first_name}}</h3>
                        <p class="text-gray-500 text-sm">{{$donor->email}}</p>
                    </div>
                    @if($donor->screening_visitor)
                        Today's visitId: {{$donor->screening_visitor->visitId}}
                        @if($donor->screening_visitor->status == 3)
                        <p>
                            Check your submiited answers with
                            <a href="{{route('front.survey.review',['slug' => $slug, 'visitId' => $donor->screening_visitor->visitId ])}}">this</a>
                            link
                        </p>
                        @elseif($donor->screening_visitor->status == 2)
                            <p>Inprogress</p>
                        @endif
                    @endif
                @else
                    <livewire:donor-search-bar />
                @endif

            </div>
        </div>
        <div class="card-footer">
            @if($donor && (!$donor->screening_visitor || ($donor->screening_visitor && $donor->screening_visitor->status != 3)))

                <button type="button" wire:click="startQuiz" class="btn btn-primary">
                    @if($donor->screening_visitor && $donor->screening_visitor->status == 2)
                        Continue Quiz
                    @else
                        Start Quiz
                    @endif
                </button>
            @endif
        </div>
    </div>
</div>
@endif
</form>

@push('js-scripts')
<script>
    $(document).ready(function () {
        $('.text-to-speech-btn').on('click', function () {
            var questionText = $(this).data('question');
            console.log("Text to be spoken:", questionText); // Debugging statement
            speak(questionText);
        });

        function speak(text) {
            var synth = window.speechSynthesis;
            var utterance = new SpeechSynthesisUtterance(text);
            console.log("Utterance object:", utterance); // Debugging statement
            synth.speak(utterance);
        }
    });
	
	function setYes(){
		$('input[type="radio"][value="yes"]').each(function() {
			$(this).click();
		});
	}
</script>
<script>
    async function onNextClick() {
        var formUploadEle = document.querySelectorAll('.formUpload-html-container');
        for (let i = 0; i < formUploadEle.length; i++) {
            var field_id = formUploadEle[i].dataset.field_id;
            var qindex = formUploadEle[i].dataset.qindex;
            var html_content = formUploadEle[i].innerHTML;
            await Livewire.emit('updateAnswer', qindex, html_content);
            document.querySelector(`.answers_${qindex}_input`).value = '-';
        }

        await Livewire.emit('save');
        return true;
    }

</script>
@endpush
