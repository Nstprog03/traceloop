<div class="d-flex align-items-center">
    <a href="{{$row->qr_code }}" target="_blank">
        <div class="image image-circle image-mini me-3">
            <img src="{{$row->qr_code }}" alt="user" class="user-img">
        </div>
    </a>
    <div class="d-flex flex-column">
        <a href="{{ route('front.forms',$row->form_id) }}" class="mb-1 text-decoration-none fs-6" target="_blank">
            {{$row->form_id}}
        </a>
        <!-- <span class="fs-6">{{$row->form_name}}</span> -->
    </div>
</div>
