<div class="row">
    <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('first_name', __('messages.staff.first_name').':', ['class' => 'form-label required']) }}
            {{ Form::text('first_name', isset($staff) ? $staff->first_name : null, ['class' => 'form-control', 'placeholder' => __('messages.user.first_name'), 'required']) }}
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('last_name', __('messages.staff.last_name').':', ['class' => 'form-label required']) }}
            {{ Form::text('last_name', isset($staff) ? $staff->last_name : null, ['class' => 'form-control', 'placeholder' => __('messages.user.last_name'), 'required']) }}
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('email', __('messages.staff.email').':', ['class' => 'form-label required']) }}
            {{ Form::email('email', isset($staff) ? $staff->email : null, ['class' => 'form-control', 'placeholder' => __('messages.user.email'), 'required']) }}
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('contact', __('messages.staff.contact_no').':', ['class' => 'form-label']) }}
            <br>
            {{ Form::tel('contact', isset($staff) && $staff->contact ? '+'.$staff->region_code.$staff->contact : null, ['class' => 'form-control', 'placeholder' => __('messages.user.contact_no'),'id'=>'phoneNumber']) }}
            {{ Form::hidden('region_code',isset($staff) ? $staff->region_code : null,['id'=>'prefix_code']) }}
            <span id="valid-msg" class="text-success d-none fw-400 fs-small mt-2">{{ __('messages.valid_number') }}</span>
            <span id="error-msg" class="text-danger d-none fw-400 fs-small mt-2">{{ __('messages.invalid_number') }}</span>
        </div>
    </div>

    <div class="col-md-6 mb-5">
        <div class="mb-1">
            {{ Form::label('password',__('messages.staff.password').':' ,['class' => 'form-label']) }}
            <span class="text-danger">{{isset($staff) ? null : '*' }}</span>
            <span data-bs-toggle="tooltip" title="{{ __('messages.flash.user_8_or') }}">
                <i class="fa fa-question-circle"></i></span>
            <div class="mb-3 position-relative">
                {{Form::password('password',['class' => 'form-control','placeholder' => __('messages.user.password'),'autocomplete' => 'off','aria-label'=>"Password",'data-toggle'=>"password"])}}
                <span class="position-absolute d-flex align-items-center top-0 bottom-0 end-0 me-4 input-icon input-password-hide cursor-pointer text-gray-600"> <i class="bi bi-eye-slash-fill"></i> </span>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-5">
        <div class="fv-row">
            <div class="mb-1">
                {{ Form::label('confirmPassword',__('messages.staff.confirm_password').':' ,['class' => 'form-label']) }}
                <span class="text-danger">{{isset($staff) ? null : '*' }}</span>
                <span data-bs-toggle="tooltip"
                      title="{{ __('messages.flash.user_8_or') }}">
                    <i class="fa fa-question-circle"></i></span>
                <div class="mb-3 position-relative">
                    {{Form::password('password_confirmation',['class' => 'form-control','placeholder' => __('messages.user.confirm_password'),'autocomplete' => 'off','aria-label'=>"Password",'data-toggle'=>"password"])}}
                    <span class="position-absolute d-flex align-items-center top-0 bottom-0 end-0 me-4 input-icon input-password-hide cursor-pointer text-gray-600"> <i class="bi bi-eye-slash-fill"></i> </span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('role', __('messages.staff.role').':', ['class' => 'form-label required']) }}
            {{ Form::select('role', $roles, isset($staff->roles) ? (count($staff->roles) === 0 ? null : $staff->roles->first()->id) : null, ['class' => 'form-select io-select2','required','data-control'=>'select2','placeholder' => __('messages.staff.select_role')]) }}
        </div>
    </div>      

    <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('gender', __('messages.staff.gender').':', ['class' => 'form-label required']) }}
            <span class="is-valid">
            <div class="mt-2">
                <input class="form-check-input" checked type="radio" name="gender" value="1"
                       {{ !empty($staff) && $staff->gender === 1 ? 'checked' : '' }} required>
                <label class="form-label mr-3">{{ __('messages.staff.male') }}</label>

                <input class="form-check-input ms-2" type="radio" name="gender" value="2"
                       {{ !empty($staff) && $staff->gender === 2 ? 'checked' : '' }} required>
                <label class="form-label mr-3">{{ __('messages.staff.female') }}</label>
            </div>
            </span>
        </div>
    </div>

    <div class="col-lg-6 mb-7">
        <div class="mb-3" io-image-input="true">
            <label for="exampleInputImage" class="form-label">{{__('messages.user.profile')}}:</label>
            <div class="d-block">
                <div class="image-picker">
                    <div class="image previewImage" id="exampleInputImage" style="background-image: url({{ !empty($staff->profile_image) ? $staff->profile_image : asset('web/media/avatars/male.png') }})">
                    </div>
                    <span class="picker-edit rounded-circle text-gray-500 fs-small" data-bs-toggle="tooltip"
                          data-placement="top" data-bs-original-title="{{ __('messages.user.edit_profile') }}">
                        <label> 
                            <i class="fa-solid fa-pen" id="profileImageIcon"></i> 
                            <input type="file" name="profile" class="image-upload d-none profile-validation" accept="image/*" onchange="previewImage(this)"/> 
                        </label> 
                    </span>
                </div>
            </div>
        </div>
    </div>
<div class="d-flex">
    {{ Form::submit(__('messages.common.save'),['class' => 'btn btn-primary me-2']) }}
        <a href="{{ route('staffs.index') }}" type="reset"
           class="btn btn-secondary">{{__('messages.common.discard')}}</a>
    </div>
</div>
<script>
    $('[data-toggle="password"]').each((function() {
        var e = $(this),
            t = $(this).parent().find(".input-icon");
        t.css("cursor", "pointer").addClass("input-password-hide"), t.on("click", (function() {
            t.hasClass("input-password-hide") ? (t.removeClass("input-password-hide").addClass("input-password-show"), t.find(".bi").removeClass("bi-eye-slash-fill").addClass("bi-eye-fill"), e.attr("type", "text")) : (t.removeClass("input-password-show").addClass("input-password-hide"), t.find(".bi").removeClass("bi-eye-fill").addClass("bi-eye-slash-fill"), e.attr("type", "password"))
        }))
    }));

    var manAvatar = '{{url('donor/male.png')}}';
    var womanAvatar = '{{url('donor/female.png')}}';
    listenChange("input[type=radio][name=gender]", (function() {
        var e = $("#profilePicture").val();
        isEmpty(e) && (1 == this.value ? $(".previewImage").attr("style", "background-image:url(" + manAvatar + ")") : 2 == this.value && $(".previewImage").attr("style", "background-image:url(" + womanAvatar + ")"))
    }));

    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const previewDiv = document.getElementById('exampleInputImage');
                previewDiv.style.backgroundImage = `url('${e.target.result}')`;
            };
            reader.readAsDataURL(input.files[0]); // Convert the file to a data URL
        }
    }
</script>