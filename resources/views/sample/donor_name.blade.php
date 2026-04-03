<div class="d-flex align-items-center">
    <?php
        $data = getDonorDetails($row->visitId);
    ?>
    <a href="{{ (isset($data['id'])) ? route('donor.show', $data['id']) :'#'}}">
        <div class="image image-circle image-mini me-3">
            <img src="{{($data['image']) ? (asset('donor/'.$data['image'])): asset('web/media/avatars/male.png') }}" alt="user" class="user-img">
        </div>
    </a>
    <div class="d-flex flex-column">
        <a href="{{ (isset($data['id'])) ? route('donor.show', $data['id']) :'#'}}" class="mb-1 text-decoration-none fs-6">
            {{$data['name'] ?? null}}
        </a>
        <span class="fs-6">{{ $data['email'] ?? null}}</span>
    </div>
</div>
